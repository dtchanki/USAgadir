<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Import du modèle Member pour la relation
use App\Models\Member;

class Gdm extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'name',
        'neighborhood',
        'leader_id', // ID du membre qui dirige ce GDM
    ];

    /**
     * Relation : Un GDM possède plusieurs membres.
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Relation : Un GDM a un responsable (Leader).
     * On lie le leader_id à la table members.
     */
    public function leader(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'leader_id');
    }
}
