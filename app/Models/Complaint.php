<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    /**
     * Les attributs qui peuvent être assignés en masse.
     * (Nécessaire pour le Complaint::create($data))
     */
    protected $fillable = [
    'title',
    'description',
    'priority',
    'status',
    'location',       // Ajouté
    'incident_date',   // Ajouté
    'plaintiff_name',  // Ajouté
    'folder_id',
];
    /**
     * Obtenir le dossier qui possède cette plainte.
     * (Relation inverse : Une plainte appartient à un dossier)
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }
}