<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsuranceClaim extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'insurance_id',
        'claim_number',
        'claim_date',
        'incident_date',
        'claim_type',
        'claim_amount',
        'approved_amount',
        'status',
        'description',
        'resolution_date',
        'notes'
    ];

    protected $casts = [
        'claim_date' => 'date',
        'incident_date' => 'date',
        'resolution_date' => 'date',
        'claim_amount' => 'decimal:2',
        'approved_amount' => 'decimal:2'
    ];

    // Relationships
    public function insurance()
    {
        return $this->belongsTo(Insurance::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
