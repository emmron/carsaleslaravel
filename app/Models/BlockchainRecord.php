<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockchainRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group_snapshot_id',
        'transaction_hash',
        'block_number',
        'blockchain_network',
        'data_hash',
        'merkle_root',
        'status',
        'confirmations',
        'verified_at',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'verified_at' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the group snapshot that owns this blockchain record.
     */
    public function groupSnapshot(): BelongsTo
    {
        return $this->belongsTo(GroupSnapshot::class);
    }

    /**
     * Scope a query to only include confirmed records.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include pending records.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Check if the record is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed' && $this->confirmations >= 12;
    }

    /**
     * Mark as confirmed.
     */
    public function markAsConfirmed(): void
    {
        $this->update([
            'status' => 'confirmed',
            'verified_at' => now(),
        ]);
    }
}
