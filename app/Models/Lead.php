<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'whatsapp',
        'email',
        'instansi',
        'domisili',
        'kebutuhan',
        'status',
        'sumber',
        'division_id',
        'created_by',
    ];

    /**
     * Status labels with colors for UI badges
     */
    public const STATUS_LABELS = [
        'new' => ['label' => 'New', 'color' => 'primary'],
        'contacted' => ['label' => 'Contacted', 'color' => 'info'],
        'cold' => ['label' => 'Cold', 'color' => 'secondary'],
        'potential' => ['label' => 'Potential', 'color' => 'warning'],
        'hot' => ['label' => 'Hot', 'color' => 'danger'],
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function clientDeal(): HasOne
    {
        return $this->hasOne(ClientDeal::class);
    }

    /**
     * Scope: filter by division based on user role
     */
    public function scopeForUser(Builder $query, User $user): Builder
    {
        if ($user->isSuperadmin()) {
            return $query;
        }

        return $query->where('division_id', $user->division_id);
    }

    /**
     * Scope: filter by status
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return self::STATUS_LABELS[$this->status]['color'] ?? 'secondary';
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status]['label'] ?? ucfirst($this->status);
    }
}
