<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ComplaintPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut modifier le contenu d'une plainte.
     * Autorisé pour : Agent, Commissaire, Administrateur.
     */
    public function update(User $user, Complaint $complaint): bool 
    {
        return in_array($user->role, ['Agent', 'Commissaire', 'Administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut supprimer une plainte.
     * Autorisé pour : Commissaire, Administrateur (L'Agent est exclu).
     */
    public function delete(User $user, Complaint $complaint): bool 
    {
        return in_array($user->role, ['Commissaire', 'Administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut changer le statut (ex: en cours -> résolue).
     * Autorisé pour : Commissaire, Administrateur uniquement.
     */
    public function changeStatus(User $user, Complaint $complaint): bool 
    {
        return in_array($user->role, ['Commissaire', 'Administrateur']);
    }

    /**
     * Détermine si l'utilisateur peut voir les détails.
     * Généralement autorisé pour tout le monde authentifié.
     */
    public function view(User $user, Complaint $complaint): bool
    {
        return true; 
    }
}