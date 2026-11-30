<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Services\QrCodeGenerator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'school_request_id',
        'discount_id',
        'booking_code',
        'type',
        'visit_date',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'expires_at',
        'paid_at',
        'used_at',
        'used_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'visit_date' => 'date',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<SchoolRequest, $this>
     */
    public function schoolRequest(): BelongsTo
    {
        return $this->belongsTo(SchoolRequest::class);
    }

    /**
     * @return BelongsTo<Discount, $this>
     */
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return HasOne<Payment, $this>
     */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function isPendingPayment(): bool
    {
        return $this->status === OrderStatus::PendingPayment;
    }

    public function isPaid(): bool
    {
        return $this->status === OrderStatus::Paid;
    }

    public function isExpired(): bool
    {
        return $this->status === OrderStatus::Expired;
    }

    public function isCancelled(): bool
    {
        return $this->status === OrderStatus::Cancelled;
    }

    public function isUsed(): bool
    {
        return $this->used_at !== null;
    }

    public function isGeneral(): bool
    {
        return $this->type === 'general';
    }

    public function isSchool(): bool
    {
        return $this->type === 'school';
    }

    public function totalVisitors(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by');
    }

    /**
     * @return HasMany<GateScan, $this>
     */
    public function gateScans(): HasMany
    {
        return $this->hasMany(GateScan::class);
    }

    public function getVisitorCountAttribute(): int
    {
        return $this->type === 'school'
            ? (int) ($this->schoolRequest?->participant_count ?? 0)
            : (int) $this->items->sum('quantity');
    }

    public function getQrDataUriAttribute(): string
    {
        return app(QrCodeGenerator::class)->dataUri($this->booking_code);
    }
}
