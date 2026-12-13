<?php

use App\Models\Incident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('un utilisateur peut creer et posseder des incidents', function () {
    $user = User::factory()->create();

    $incident = $user->incidents()->create([
        'titre' => 'Perte de connectivite sur la passerelle',
        'description' => 'Le lien principal est instable depuis 14h.',
        'priorite' => 'high',
    ]);

    expect($incident->user->is($user))->toBeTrue()
        ->and($incident->statut)->toBe('open')
        ->and($user->incidents)->toHaveCount(1);
});

test('user_id et assigned_to sont proteges contre l assignation de masse', function () {
    $auteur = User::factory()->create();
    $tiers = User::factory()->create();

    $incident = $auteur->incidents()->create([
        'titre' => 'Verification certificat TLS',
        'description' => 'Controle de validite sur le domaine interne.',
    ]);

    $incident->update([
        'user_id' => $tiers->id,
        'assigned_to' => $tiers->id,
        'statut' => 'in_progress',
    ]);

    $incident->refresh();

    expect($incident->user_id)->toBe($auteur->id)
        ->and($incident->assigned_to)->toBeNull()
        ->and($incident->statut)->toBe('in_progress');
});
