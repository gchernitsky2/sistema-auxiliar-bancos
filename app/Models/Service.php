<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'propiedad_id',
        'service_type',
        'provider_name',
        'account_number',
        'contract_number',
        'monthly_base_cost',
        'billing_cycle',
        'payment_method',
        'auto_pay',
        'service_address',
        'contact_phone',
        'contact_email',
        'contract_start_date',
        'contract_end_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'monthly_base_cost' => 'decimal:2',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'auto_pay' => 'boolean'
    ];

    // Relationships
    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function readings()
    {
        return $this->hasMany(ServiceReading::class);
    }

    public function bills()
    {
        return $this->hasMany(ServiceBill::class);
    }

    // Accessors
    public function getLastReadingAttribute()
    {
        return $this->readings()->latest('reading_date')->first();
    }

    public function getLastBillAttribute()
    {
        return $this->bills()->latest('bill_date')->first();
    }

    public function getTotalUnpaidBillsAttribute()
    {
        return $this->bills()->where('status', 'unpaid')->sum('amount');
    }

    public function getAverageMonthlyConsumptionAttribute()
    {
        return $this->readings()
                    ->selectRaw('AVG(consumption) as avg_consumption')
                    ->value('avg_consumption');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('service_type', $type);
    }

    public function scopeWithUnpaidBills($query)
    {
        return $query->whereHas('bills', function($q) {
            $q->where('status', 'unpaid');
        });
    }
}
