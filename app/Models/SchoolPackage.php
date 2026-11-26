<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolPackage extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price_per_person',
        'min_participants',
        'inclusions',
        'image',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_person' => 'decimal:2',
            'min_participants' => 'integer',
            'inclusions' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<SchoolPackage>  $query
     * @return Builder<SchoolPackage>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return HasMany<SchoolRequest, $this>
     */
    public function schoolRequests(): HasMany
    {
        return $this->hasMany(SchoolRequest::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
