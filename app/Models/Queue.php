<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_number',
        'transaction_id',
        'window_id',
        'served_by',
        'status',
        'called_at',
        'completed_at',
        'queue_date',
    ];

    protected $appends = ['is_transferred'];

    public function getIsTransferredAttribute(): bool
    {
        return $this->status === 'waiting' && $this->window_id !== null;
    }

    protected function casts(): array
    {
        return [
            'called_at' => 'datetime',
            'completed_at' => 'datetime',
            'queue_date' => 'date',
        ];
    }

    // ── Relationships ──────────────────────────────

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function window(): BelongsTo
    {
        return $this->belongsTo(Window::class);
    }

    public function servedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'served_by');
    }

    // ── Scopes ─────────────────────────────────────

    public function scopeToday($query)
    {
        return $query->where('queue_date', now()->toDateString());
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeServing($query)
    {
        return $query->where('status', 'serving');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeForTransaction($query, $transactionId)
    {
        return $query->where('transaction_id', $transactionId);
    }

    // ── Accessors ──────────────────────────────────

    public function getFormattedNumberAttribute(): string
    {
        return $this->queue_number;
    }
}
