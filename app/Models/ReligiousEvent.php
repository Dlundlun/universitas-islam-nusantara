<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReligiousEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'speaker',
        'location',
        'starts_at',
        'ends_at',
        'description',
        'image',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now()->startOfDay());
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('starts_at', '<', now()->startOfDay());
    }

    public function scopeOrderedByStart(Builder $query): Builder
    {
        return $query->orderBy('starts_at')->orderBy('id');
    }

    public function getIsPastAttribute(): bool
    {
        return $this->starts_at->lt(now()->startOfDay());
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->starts_at->format('H.i')
            .' – '.$this->ends_at->format('H.i').' WIB';
    }
}
