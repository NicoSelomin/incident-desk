<?php

use App\Models\Incident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un visiteur non authentifie est redirige vers la connexion', function () {
    $this->get('/incidents')->assertRedirect('/login');
    $this->post('/incidents', [])->assertRedirect('/login');
});

test('un utilisateur authentifie peut creer et consulter son incident', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/incidents', [
        'titre' => 'Panne du routeur d acces',
        'description' => 'Perte de paquets sur la liaison montante.',
        'priorite' => 'critical',
    ]);

    $response->assertRedirect('/incidents');

    $this->assertDatabaseHas('incidents', [
        'titre' => 'Panne du routeur d acces',
        'user_id' => $user->id,
        'statut' => 'open',
    ]);
});

test('un utilisateur ne peut pas consulter, modifier ou supprimer l incident d un autre utilisateur (IDOR)', function () {
    $proprietaire = User::factory()->create();
    $autreUtilisateur = User::factory()->create();

    $incident = Incident::factory()->create([
        'user_id' => $proprietaire->id,
        'titre' => 'Incident prive',
    ]);

    $this->actingAs($autreUtilisateur)
        ->get("/incidents/{$incident->id}")
        ->assertForbidden();

    $this->actingAs($autreUtilisateur)
        ->get("/incidents/{$incident->id}/edit")
        ->assertForbidden();

    $this->actingAs($autreUtilisateur)
        ->put("/incidents/{$incident->id}", [
            'titre' => 'Tentative modification',
            'description' => 'Non autorise',
            'priorite' => 'low',
            'statut' => 'closed',
        ])
        ->assertForbidden();

    $this->actingAs($autreUtilisateur)
        ->delete("/incidents/{$incident->id}")
        ->assertForbidden();

    $this->assertDatabaseHas('incidents', [
        'id' => $incident->id,
        'titre' => 'Incident prive',
    ]);
});
