<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceBill extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'service_id',
        'bill_number',
        'bill_date',
        'due_date',
        'amount',
        'consumption',
        'consumption_cost',
        'fixed_charges',
        'taxes',
        'late_fees',
        'previous_balance',
        'total_amount',
        'status',
        'payment_date',
        'payment_method',
        'payment_reference',
        'notes'
    ];

    protected $casts = [
        'bill_date' => 'date',
        'due_date' => 'date',
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'consumption' => 'decimal:2',
        'consumption_cost' => 'decimal:2',
        'fixed_charges' => 'decimal:2',
        'taxes' => 'decimal:2',
        'late_fees' => 'decimal:2',
        'previous_balance' => 'decimal:2',
        'total_amount' => 'decimal:2'
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        if ($this->status === 'paid') {
            return false;
        }

        return $this->due_date && now()->isAfter($this->due_date);
    }

    public function getDaysOverdueAttribute()
    {
        if (!$this->is_overdue) {
            return 0;
        }

        return now()->diffInDays($this->due_date);
    }

    // Scopes
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'unpaid')
                    ->where('due_date', '<', now());
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}
