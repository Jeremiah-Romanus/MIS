<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'generic_name',
        'category',
        'dosage_form',
        'strength',
        'unit',
        'batch_number',
        'quantity',
        'reorder_level',
        'expiry_date',
        'supplier',
        'storage_location',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'quantity' => 'integer',
            'reorder_level' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(InventoryRequest::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<=', 'reorder_level');
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereDate('expiry_date', '<', now()->toDateString());
    }

    public function scopeNearExpiry(Builder $query, int $days = 90): Builder
    {
        return $query
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays($days)->toDateString());
    }

    public function availabilityStatus(): string
    {
        if ($this->expiry_date && $this->expiry_date->lt(now()->startOfDay())) {
            return 'Expired';
        }

        if ($this->expiry_date && $this->expiry_date->between(now()->startOfDay(), now()->addDays(90)->endOfDay())) {
            return 'Near expiry';
        }

        if ($this->status === 'inactive') {
            return 'Inactive';
        }

        if ($this->quantity < 1) {
            return 'Out of stock';
        }

        if ($this->quantity <= $this->reorder_level) {
            return 'Low stock';
        }

        return 'Available';
    }
}
