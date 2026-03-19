<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Import du modèle Member pour la relation
use App\Models\Member;

class Role extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relation : Un rôle peut être attribué à plusieurs membres.
     * Cette relation utilise la table pivot 'member_role'.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class);
    }
}
