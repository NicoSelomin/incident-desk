<?php

namespace App\Policies;

use App\Models\Incident;
use App\Models\User;

class IncidentPolicy
{
    public function view(User $user, Incident $incident): bool
    {
        return $incident->user_id === $user->id;
    }

    public function update(User $user, Incident $incident): bool
    {
        return $incident->user_id === $user->id;
    }

    public function delete(User $user, Incident $incident): bool
    {
        return $incident->user_id === $user->id;
    }
}
