<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'membership_plan_id',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class);
    }

    public function getStatusAttribute()
    {
        $today = today();

        if ($this->start_date->gt($today)) {
            return 'Upcoming';
        }

        if ($this->end_date->lt($today)) {
            return 'Expired';
        }

        if ($this->end_date->lte($today->copy()->addDays(7))) {
            return 'Expiring Soon';
        }

        return 'Active';
    }

    public function getStatusClassAttribute()
    {
        return match ($this->status) {
            'Upcoming' => 'status-upcoming',
            'Expired' => 'status-expired',
            'Expiring Soon' => 'status-expiring',
            'Active' => 'status-active',
        };
    }
}