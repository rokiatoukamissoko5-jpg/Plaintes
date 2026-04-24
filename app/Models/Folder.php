<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Folder extends Model
{
    protected $fillable = ['reference', 'status'];

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}