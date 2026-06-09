<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'branch_id',
        'auditable_type',
        'auditable_id',
        'action',
        'entity_label',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function auditable()
    {
        return $this->morphTo();
    }

    public function scopeForUser(Builder $query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForBranch(Builder $query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeForAction(Builder $query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeRecent(Builder $query, $limit = 50)
    {
        return $query->latest()->limit($limit);
    }
}
