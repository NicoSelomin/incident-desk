<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un visiteur peut s inscrire et est authentifie avec le role member', function () {
    $response = $this->post('/register', [
        'name' => 'Test Utilisateur',
        'email' => 'test@example.com',
        'password' => 'MotDePasseSecurise123!',
        'password_confirmation' => 'MotDePasseSecurise123!',
    ]);

    $response->assertRedirect('/incidents');
    $this->assertAuthenticated();

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role' => 'member',
    ]);
});

test('un utilisateur existant peut se connecter et se deconnecter', function () {
    $user = User::factory()->create([
        'email' => 'agent@example.com',
        'password' => 'MotDePasseSecurise123!',
    ]);

    $loginResponse = $this->post('/login', [
        'email' => 'agent@example.com',
        'password' => 'MotDePasseSecurise123!',
    ]);

    $loginResponse->assertRedirect('/incidents');
    $this->assertAuthenticatedAs($user);

    $logoutResponse = $this->post('/logout');

    $logoutResponse->assertRedirect('/login');
    $this->assertGuest();
});

test('l inscription rejette une adresse incomplete ou un mot de passe faible', function () {
    $response = $this->post('/register', [
        'name' => 'Test Invalide',
        'email' => 'utilisateur@gmail',
        'password' => 'faible',
        'password_confirmation' => 'faible',
    ]);

    $response->assertSessionHasErrors(['email', 'password']);
    $this->assertGuest();
});
