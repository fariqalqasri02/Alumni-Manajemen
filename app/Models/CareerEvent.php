<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class CareerEvent extends Model
{
    protected $fillable = [
        'title',
        'event_type',
        'location',
        'start_at',
        'end_at',
        'quota',
        'is_published',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('end_at', '>=', now());
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('end_at', '<', now());
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('start_at', '>', now());
    }

    public function isUpcoming(): bool
    {
        return $this->start_at ? now()->lt($this->start_at) : false;
    }

    public function isOngoing(): bool
    {
        if (! $this->start_at || ! $this->end_at) {
            return false;
        }

        return now()->between($this->start_at, $this->end_at);
    }

    public function isExpired(): bool
    {
        return $this->end_at ? now()->gt($this->end_at) : false;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->isExpired()) {
            return 'Selesai';
        }

        if ($this->isOngoing()) {
            return 'Sedang Berlangsung';
        }

        return 'Akan Dilaksanakan';
    }

    public function getScheduleNoticeAttribute(): string
    {
        if ($this->isExpired()) {
            return 'Kegiatan ini telah selesai dilaksanakan pada ' . $this->end_at?->translatedFormat('d F Y') . ' pukul ' . $this->end_at?->format('H:i') . ' WIB.';
        }

        if ($this->isOngoing()) {
            return 'Kegiatan sedang berlangsung hari ini sampai pukul ' . $this->end_at?->format('H:i') . ' WIB.';
        }

        return 'Kegiatan ini akan dilakukan pada tanggal ' . $this->start_at?->translatedFormat('d F Y') . ' pukul ' . $this->start_at?->format('H:i') . ' WIB.';
    }
}
