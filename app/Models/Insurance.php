<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Insurance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'propiedad_id',
        'policy_number',
        'insurance_company',
        'policy_type',
        'coverage_amount',
        'premium_amount',
        'payment_frequency',
        'start_date',
        'expiry_date',
        'renewal_date',
        'status',
        'deductible',
        'coverage_details',
        'agent_name',
        'agent_contact',
        'notes',
        'auto_renew',
        'notification_days'
    ];

    protected $casts = [
        'start_date' => 'date',
        'expiry_date' => 'date',
        'renewal_date' => 'date',
        'coverage_amount' => 'decimal:2',
        'premium_amount' => 'decimal:2',
        'deductible' => 'decimal:2',
        'auto_renew' => 'boolean',
        'notification_days' => 'integer'
    ];

    // Relationships
    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function claims()
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    // Accessors
    public function getIsExpiringAttribute()
    {
        if (!$this->expiry_date) {
            return false;
        }

        $daysUntilExpiry = Carbon::now()->diffInDays($this->expiry_date, false);
        $notificationDays = $this->notification_days ?? 30;

        return $daysUntilExpiry <= $notificationDays && $daysUntilExpiry > 0;
    }

    public function getIsExpiredAttribute()
    {
        if (!$this->expiry_date) {
            return false;
        }

        return Carbon::now()->isAfter($this->expiry_date);
    }

    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }

        return Carbon::now()->diffInDays($this->expiry_date, false);
    }

    public function getTotalClaimsAmountAttribute()
    {
        return $this->claims()->sum('claim_amount');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpiring($query, $days = 30)
    {
        return $query->where('expiry_date', '>=', Carbon::now())
                    ->where('expiry_date', '<=', Carbon::now()->addDays($days))
                    ->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', Carbon::now())
                    ->where('status', 'active');
    }
}
