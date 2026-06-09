<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class VehicleAssignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'booking_id',
        'vehicle_id',
        'assigned_by',
        'assigned_at',
        'unassigned_at',
        'notes',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'unassigned_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Scopes
    public function scopeForUserBranch(Builder $query, User $user)
    {
        if (!$user->isAdmin() && $user->branch_id) {
            return $query->where('branch_id', $user->branch_id);
        }
        
        return $query;
    }

    public function scopeActive(Builder $query)
    {
        return $query->whereNull('unassigned_at');
    }

    public function scopeHistorical(Builder $query)
    {
        return $query->whereNotNull('unassigned_at');
    }
}
