<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'ticket_id',
        'school_package_id',
        'item_name',
        'unit_price',
        'quantity',
        'fast_lane_qty',
        'fast_lane_price',
        'is_bonus',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'quantity' => 'integer',
            'fast_lane_qty' => 'integer',
            'fast_lane_price' => 'decimal:2',
            'is_bonus' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * @return BelongsTo<SchoolPackage, $this>
     */
    public function schoolPackage(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class);
    }

    public function lineSubtotal(): float
    {
        return ((float) $this->unit_price * $this->quantity) + ((float) $this->fast_lane_price * $this->fast_lane_qty);
    }
}
