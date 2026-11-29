<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'client_id', 'title', 'description', 'category',
        'budget_min', 'budget_max', 'bidding_deadline', 'status', 'winner_bid_id',
    ];

    protected function casts(): array
    {
        return ['bidding_deadline' => 'date'];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function winningBid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'winner_bid_id');
    }

    // Sama dengan project_is_open() di kode lama
    public function isOpen(): bool
    {
        return $this->status === 'open' && $this->bidding_deadline->gte(today());
    }
}