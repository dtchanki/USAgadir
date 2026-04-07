<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Gdm;
use App\Models\Department;
use App\Models\Role;
use App\Models\Finance;
use App\Models\Attendance;
use League\ISO3166\ISO3166;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'nationality',
        'gdm_id',
        'department_id',
        'is_active',
    ];

    public function getNationalityNameAttribute()
    {
        $iso = new ISO3166();

        try {
            return $iso->alpha2(strtoupper($this->nationality))['name'];
        } catch (\Exception $e) {
            return $this->nationality;
        }
    }

    public function gdm(): BelongsTo
    {
        return $this->belongsTo(Gdm::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function finances(): HasMany
    {
        return $this->hasMany(Finance::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAttendanceCountAttribute(): int
    {
        return $this->attendances()->count();
    }
}
