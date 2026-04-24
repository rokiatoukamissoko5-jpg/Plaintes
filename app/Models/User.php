<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     * J'ai fusionné vos deux déclarations ici.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Ajouté ici
    ];

    /**
     * Les attributs cachés pour la sérialisation (ex: API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast des attributs.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Vérifie si l'utilisateur est un Administrateur.
     * Note: Attention à la casse de 'role' (minuscule est standard).
     */
    public function isAdmin(): bool
    {
        return $this->role === 'Administrateur'; 
    }

    /**
     * Vérifie si l'utilisateur est un Agent.
     */
    public function isAgent(): bool
    {
        return $this->role === 'Agent';
    }

    /**
     * Relation : Un utilisateur peut avoir déposé plusieurs plaintes.
     * (Si vous avez nommé votre modèle 'Complaint')
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}