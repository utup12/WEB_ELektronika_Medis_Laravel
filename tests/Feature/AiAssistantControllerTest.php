<?php

test('asisten AI page renders the chat interface', function () {
    $response = $this->get(route('asisten-ai'));

    $response->assertOk();
    $response->assertSee('Tanya Praktik Elektronika Medis');
    $response->assertSee('chat-message', false);
});

test('asisten AI returns an answer with a website source for a practice question', function () {
    $response = $this->postJson(route('asisten-ai.chat'), [
        'message' => 'Apa langkah pertama sebelum menggunakan peralatan praktikum?',
    ]);

    $response->assertOk();
    $response->assertJsonPath('sources.0.title', 'Evaluasi Praktikum');
    $response->assertJsonPath('sources.0.url', route('evaluasi'));

    expect($response->json('answer'))->toContain('Memeriksa prosedur keselamatan dan kondisi alat.');
});

test('asisten AI answers a greeting without a website source', function () {
    $response = $this->postJson(route('asisten-ai.chat'), [
        'message' => 'Selamat siang!',
    ]);

    $response->assertOk();
    $response->assertJsonPath('answer', 'Selamat siang! Saya Asisten Praktik Elektronika Medis. Ada yang bisa saya bantu terkait praktikum?');
    $response->assertJsonPath('sources', []);
});

test('asisten AI answers halo without a website source', function () {
    $response = $this->postJson(route('asisten-ai.chat'), [
        'message' => 'Halo',
    ]);

    $response->assertOk();
    $response->assertJsonPath('answer', 'Halo! Saya Asisten Praktik Elektronika Medis. Ada yang bisa saya bantu terkait praktikum?');
    $response->assertJsonPath('sources', []);
});

test('asisten AI rejects an empty question with a validation error', function () {
    $response = $this->postJson(route('asisten-ai.chat'), []);

    $response->assertUnprocessable();
    $response->assertJsonValidationErrors([
        'message' => 'Tulis pertanyaan terlebih dahulu.',
    ]);
});

test('asisten AI does not answer questions outside the website sources', function () {
    $response = $this->postJson(route('asisten-ai.chat'), [
        'message' => 'Siapa presiden Indonesia saat ini?',
    ]);

    $response->assertOk();
    $response->assertJsonPath('sources', []);

    expect($response->json('answer'))->toStartWith('Saya belum menemukan jawaban');
});

test('assistant form uses same-origin relative endpoint on Vercel preview domains', function () {
    config()->set('app.url', 'https://production.example.test');

    $this->withServerVariables([
        'HTTP_HOST' => 'preview.example.test',
        'HTTPS' => 'on',
    ])
        ->get('/asisten-ai')
        ->assertOk()
        ->assertSee('action="/asisten-ai/chat"', false)
        ->assertDontSee('action="https://production.example.test/asisten-ai/chat"', false);
});

test('AI preview page uses same-origin asset URLs and navigation', function () {
    config()->set('app.url', 'https://unrelated-production.example.test');

    $this->withServerVariables([
        'HTTP_HOST' => 'preview.example.test',
        'HTTPS' => 'on',
    ])->get('/asisten-ai')
        ->assertOk()
        ->assertSee('href="/css/styles.css"', false)
        ->assertSee('href="/css/ai.css"', false)
        ->assertSee('src="/js/script.js"', false)
        ->assertSee('src="/assets/logo-uny-reference.png"', false)
        ->assertSee('action="/asisten-ai/chat"', false)
        ->assertDontSee('href="https://unrelated-production.example.test', false);
});

test('asisten AI includes KaTeX and Markdown table rendering support and valid SpO2 formula', function () {
    $this->get('/asisten-ai')
        ->assertOk()
        ->assertSee('katex.min.css', false)
        ->assertSee('renderMarkdownTable', false);

    $response = $this->postJson(route('asisten-ai.chat'), [
        'message' => 'Jelaskan prinsip kerja sensor optik PPG dan saturasi oksigen SpO2',
    ]);

    $response->assertOk();
    expect($response->json('answer'))
        ->toContain('\frac{(\text{AC}/\text{DC})_{\text{Red}}}{(\text{AC}/\text{DC})_{\text{IR}}}');
});
