<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupSnapshot extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'telegram_group_id',
        'snapshot_hash',
        'member_count',
        'members_sample',
        'group_data',
        'title',
        'description',
        'snapshot_date',
        'is_blockchain_verified',
        'blockchain_tx_hash',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'members_sample' => 'array',
        'group_data' => 'array',
        'snapshot_date' => 'datetime',
        'is_blockchain_verified' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the telegram group that owns this snapshot.
     */
    public function telegramGroup(): BelongsTo
    {
        return $this->belongsTo(TelegramGroup::class);
    }

    /**
     * Get all blockchain records for this snapshot.
     */
    public function blockchainRecords(): HasMany
    {
        return $this->hasMany(BlockchainRecord::class);
    }

    /**
     * Get the confirmed blockchain record.
     */
    public function confirmedBlockchainRecord()
    {
        return $this->hasOne(BlockchainRecord::class)
            ->where('status', 'confirmed')
            ->latest();
    }

    /**
     * Scope a query to only include verified snapshots.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_blockchain_verified', true);
    }

    /**
     * Generate snapshot hash from data.
     */
    public function generateHash(): string
    {
        $data = json_encode([
            'telegram_group_id' => $this->telegram_group_id,
            'title' => $this->title,
            'member_count' => $this->member_count,
            'snapshot_date' => $this->snapshot_date->toIso8601String(),
            'group_data' => $this->group_data,
        ]);

        return hash('sha256', $data);
    }
}
