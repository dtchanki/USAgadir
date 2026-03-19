<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

// Imports des modèles liés pour la clarté
use App\Models\Member;
use App\Models\Event;
use App\Models\User;

class Finance extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'description',
        'amount',
        'type',
        'category',
        'member_id',
        'event_id',
        'user_id',
        'transaction_date',
    ];

    /**
     * Relation : Une transaction peut être liée à un membre (ex: Dîme).
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Relation : Une transaction peut être liée à un événement (ex: Offrande de culte).
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Relation : L'administrateur/comptable qui a enregistré la transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Automatisation : Associer l'utilisateur connecté lors de la création de la fiche.
     */
    protected static function booted(): void
    {
        static::creating(function ($finance) {
            if (Auth::check()) {
                $finance->user_id = Auth::id();
            }
        });
    }
}
