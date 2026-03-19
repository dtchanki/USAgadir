<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

// Import des modèles pour les relations
use App\Models\User;
use App\Models\Attendance;
use App\Models\Finance;

class Event extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'title',
        'starts_at',
        'ends_at',
        'location',
        'description',
        'user_id',
    ];

    /**
     * Relation : L'administrateur qui a créé l'événement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation : Un événement possède plusieurs enregistrements de présence.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relation : Un événement peut générer plusieurs flux financiers (ex: Offrandes).
     */
    public function finances(): HasMany
    {
        return $this->hasMany(Finance::class);
    }

    /**
     * Automatisation : Associer l'ID de l'admin connecté à la création.
     */
    protected static function booted(): void
    {
        static::creating(function ($event) {
            if (Auth::check()) {
                $event->user_id = Auth::id();
            }
        });
    }
    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];
}
