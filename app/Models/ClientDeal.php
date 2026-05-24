<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ClientDeal extends Model
{
    protected $fillable = [
        'lead_id',
        'pembelian_barang',
        'nominal_omzet',
        'metode_pembayaran',
        'tanggal_transaksi',
        'sales_id',
        'division_id',
    ];

    protected function casts(): array
    {
        return [
            'nominal_omzet' => 'decimal:2',
            'tanggal_transaksi' => 'date',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function sales(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_id');
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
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
     * Format nominal omzet as Rupiah
     */
    public function getFormattedOmzetAttribute(): string
    {
        return 'Rp ' . number_format($this->nominal_omzet, 0, ',', '.');
    }

    /**
     * Get payment method label
     */
    public function getMetodeLabelAttribute(): string
    {
        return $this->metode_pembayaran === 'full_payment' ? 'Full Payment' : 'Termin';
    }
}
