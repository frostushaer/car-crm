<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class CustomerDocument extends Model
{
    use HasFactory, SoftDeletes;

    // Verification Statuses
    public const STATUS_PENDING = 'Pending';
    public const STATUS_VERIFIED = 'Verified';
    public const STATUS_REJECTED = 'Rejected';

    // Document Types
    public const TYPE_AUS_LICENSE = 'Australian Driving Licence';
    public const TYPE_OS_LICENSE = 'Overseas Licence';
    public const TYPE_ID_PROOF = 'ID Proof';
    public const TYPE_CUSTOMER_PHOTO = 'Customer Photo';
    public const TYPE_OTHER = 'Other';

    protected $fillable = [
        'branch_id',
        'customer_id',
        'booking_id',
        'document_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'uploaded_by',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'file_size' => 'integer',
    ];

    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_VERIFIED,
            self::STATUS_REJECTED,
        ];
    }

    public static function getDocumentTypes(): array
    {
        return [
            self::TYPE_AUS_LICENSE,
            self::TYPE_OS_LICENSE,
            self::TYPE_ID_PROOF,
            self::TYPE_CUSTOMER_PHOTO,
            self::TYPE_OTHER,
        ];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeForUserBranch(Builder $query, User $user)
    {
        if (!$user->isAdmin() && $user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }
        
        return $query;
    }

    public function scopeVerified(Builder $query)
    {
        return $query->where('status', self::STATUS_VERIFIED);
    }

    public function scopePending(Builder $query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeByType(Builder $query, string $type)
    {
        return $query->where('document_type', $type);
    }
}
