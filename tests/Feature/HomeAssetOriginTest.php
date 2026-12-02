<?php

test('home page static files and navigation use current origin on preview', function () {
    config()->set('app.url', 'https://production.example.test');

    $this->withServerVariables([
        'HTTP_HOST' => 'preview.example.test',
        'HTTPS' => 'on',
    ])->get('/')
        ->assertOk()
        ->assertSee('href="/css/identity.css"', false)
        ->assertSee('href="/css/hallmark-cobalt.css"', false)
        ->assertSee('href="/css/a11y.css"', false)
        ->assertSee('src="/assets/logo-uny.png"', false)
        ->assertSee('src="/js/navigation.js"', false)
        ->assertSee('src="/js/script.js"', false)
        ->assertSee('href="/asisten-ai"', false)
        ->assertDontSee('src="https://production.example.test', false)
        ->assertDontSee('href="https://production.example.test/css/', false);
});

test('platform subpages use root-relative assets even when ASSET_URL points elsewhere', function () {
    config()->set('app.url', 'https://production.example.test');
    config()->set('app.asset_url', 'https://stale-assets.example.test');

    foreach (['/materi', '/praktikum', '/evaluasi', '/monitor-trainer', '/pilot/heart-rate', '/profil-dosen'] as $path) {
        $this->withServerVariables([
            'HTTP_HOST' => 'preview.example.test',
            'HTTPS' => 'on',
        ])->get($path)
            ->assertOk()
            ->assertSee('href="/css/styles.css"', false)
            ->assertSee('src="/js/script.js"', false)
            ->assertDontSee('https://stale-assets.example.test', false);
    }
});
