<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    // Indispensable pour autoriser l'écriture
    protected $fillable = [
        'event_id',
        'member_id',
        'date',
    ];
}
