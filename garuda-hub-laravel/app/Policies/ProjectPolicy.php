<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    // Hanya klien yang boleh memasang proyek
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    // Hanya pemilik, dan hanya selama lelang masih terbuka
    public function update(User $user, Project $project): bool
    {
        return $user->isClient() && $user->id === $project->client_id && $project->status === 'open';
    }

    // Pemilik atau admin
    public function delete(User $user, Project $project): bool
    {
        return $user->isAdmin() || ($user->isClient() && $user->id === $project->client_id);
    }

    // Developer, hanya jika lelang masih terbuka dan belum lewat batas
    public function bid(User $user, Project $project): bool
    {
        return $user->isDeveloper() && $project->isOpen();
    }

    // Hanya pemilik proyek, selama belum ada pemenang
    public function pickWinner(User $user, Project $project): bool
    {
        return $user->isClient() && $user->id === $project->client_id && $project->status === 'open';
    }
}