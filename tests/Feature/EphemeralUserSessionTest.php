<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

test('registered user is restored across ephemeral sqlite containers via encrypted session', function () {
    $this->post(route('daftar.store'), [
        'name' => 'Mahasiswa Baru',
        'password' => 'Rahasia123!',
        'password_confirmation' => 'Rahasia123!',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticated();

    // Simulate landing on another container whose SQLite lacks the new user row.
    User::query()->where('name', 'Mahasiswa Baru')->delete();
    Auth::forgetGuards();

    $this->get(route('student.progress'))
        ->assertOk()
        ->assertSee('Progres Saya');

    expect(User::query()->where('name', 'Mahasiswa Baru')->exists())->toBeTrue();
});
