<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('registration stores ephemeral_user in encrypted session and middleware restores missing sqlite user', function () {
    $this->post(route('daftar.store'), [
        'name' => 'Mahasiswa Baru',
        'password' => 'Rahasia123!',
        'password_confirmation' => 'Rahasia123!',
    ])->assertRedirect(route('home'))
        ->assertSessionHas('ephemeral_user', function (array $ephemeral): bool {
            return $ephemeral['name'] === 'Mahasiswa Baru'
                && $ephemeral['role'] === 'student'
                && ! empty($ephemeral['email'])
                && ! empty($ephemeral['password']);
        });

    // Simulate landing on another container whose SQLite lacks the newly registered user.
    User::query()->where('name', 'Mahasiswa Baru')->delete();

    $this->withSession([
        'ephemeral_user' => [
            'name' => 'Mahasiswa Container B',
            'email' => 'mahasiswa.b@local.invalid',
            'password' => Hash::make('Rahasia123!'),
            'role' => 'student',
        ],
    ])->get(route('student.progress'))
        ->assertOk()
        ->assertSee('Progres Saya');

    expect(User::query()->where('email', 'mahasiswa.b@local.invalid')->exists())->toBeTrue();
});
