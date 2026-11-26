<?php

namespace App\Models;

use App\Enums\SchoolRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SchoolRequest extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'school_package_id',
        'school_name',
        'pic_name',
        'pic_phone',
        'visit_date',
        'participants',
        'participant_count',
        'letter_file',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SchoolRequestStatus::class,
            'participants' => 'array',
            'participant_count' => 'integer',
            'visit_date' => 'date',
            'reviewed_at' => 'datetime',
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
     * @return BelongsTo<SchoolPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class, 'school_package_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @return HasOne<Order, $this>
     */
    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function isPending(): bool
    {
        return $this->status === SchoolRequestStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === SchoolRequestStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->status === SchoolRequestStatus::Rejected;
    }
}
