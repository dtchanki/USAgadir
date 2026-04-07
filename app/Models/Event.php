<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'starts_at',
        'ends_at',
        'location',
        'user_id',
        'series_id',
        'series_start_date',
        'series_end_date',
        'event_mode',
        'service_order',
        'attendance_done',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'series_start_date' => 'date',
        'series_end_date' => 'date',
        'service_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Event $event): void {
            if (blank($event->user_id) && Auth::check()) {
                $event->user_id = Auth::id();
            }
        });
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getModeLabelAttribute(): string
    {
        return match ($this->event_mode) {
            'single' => 'Single Event',
            'multi_day' => 'Multi-Day Event',
            'sunday_service' => 'Sunday Service',
            'recurring' => 'Recurring Event',
            default => 'Unknown',
        };
    }

    public function getServiceLabelAttribute(): ?string
    {
        if ($this->event_mode !== 'sunday_service' || blank($this->service_order)) {
            return null;
        }

        return match ((int) $this->service_order) {
            1 => 'First Service',
            2 => 'Second Service',
            3 => 'Third Service',
            default => 'Service ' . $this->service_order,
        };
    }

    public function getAttendanceCountAttribute(): int
    {
        return $this->attendances()
            ->distinct('member_id')
            ->count('member_id');
    }

    public function getParticipationRateAttribute(): float
    {
        $members = Member::count();

        if ($members === 0) {
            return 0;
        }

        return round(($this->attendance_count / $members) * 100, 2);
    }
}
