<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_AVAILABLE = 'Available';
    public const STATUS_RESERVED = 'Reserved';
    public const STATUS_RENTED = 'Rented';
    public const STATUS_MAINTENANCE = 'Maintenance';
    public const STATUS_INACTIVE = 'Inactive';

    public const CATEGORY_SEDAN = 'Sedan';
    public const CATEGORY_PREMIUM_SEDAN = 'Premium Sedan';
    public const CATEGORY_SUV = 'SUV';
    public const CATEGORY_EV = 'EV';
    public const CATEGORY_PREMIUM_SUV = 'Premium SUV';
    public const CATEGORY_VAN = 'Van';
    public const CATEGORY_HATCH = 'Hatch';

    protected $fillable = [
        'branch_id',
        'registration_number',
        'make',
        'model',
        'year',
        'category',
        'transmission',
        'fuel_type',
        'seats',
        'color',
        'status',
        'notes',
    ];

    /**
     * Get all available vehicle statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_AVAILABLE,
            self::STATUS_RESERVED,
            self::STATUS_RENTED,
            self::STATUS_MAINTENANCE,
            self::STATUS_INACTIVE,
        ];
    }

    /**
     * Get all available vehicle categories.
     */
    public static function getCategories(): array
    {
        return [
            self::CATEGORY_SEDAN,
            self::CATEGORY_PREMIUM_SEDAN,
            self::CATEGORY_SUV,
            self::CATEGORY_EV,
            self::CATEGORY_PREMIUM_SUV,
            self::CATEGORY_VAN,
            self::CATEGORY_HATCH,
        ];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicleAssignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    /**
     * Scope a query to only include vehicles visible to the current user's branch.
     */
    public function scopeForUserBranch(Builder $query, User $user)
    {
        if (!$user->isAdmin() && $user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }
        
        return $query;
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
