<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiceBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_code',
        'product_name',
        'initial_quantity_kg',
        'remaining_quantity_kg',
        'received_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'initial_quantity_kg' => 'decimal:2',
        'remaining_quantity_kg' => 'decimal:2',
        'received_date' => 'date',
    ];

    /**
     * Distributions that drew stock from this batch.
     */
    public function distributions()
    {
        return $this->hasMany(Distribution::class, 'rice_batch_id');
    }

    /**
     * Check if batch has sufficient stock.
     */
    public function hasStock(float $quantity): bool
    {
        return (float) $this->remaining_quantity_kg >= $quantity;
    }

    /**
     * Reduce stock when a distribution is recorded.
     */
    public function reduceStock(float $quantity): bool
    {
        if (!$this->hasStock($quantity)) {
            return false;
        }

        $this->remaining_quantity_kg -= $quantity;
        if ($this->remaining_quantity_kg <= 0) {
            $this->remaining_quantity_kg = 0;
            $this->status = 'depleted';
        }
        return $this->save();
    }

    /**
     * Restore stock if a distribution is cancelled.
     */
    public function restoreStock(float $quantity): bool
    {
        $this->remaining_quantity_kg += $quantity;
        if ($this->remaining_quantity_kg > 0 && $this->status === 'depleted') {
            $this->status = 'available';
        }
        return $this->save();
    }
}

