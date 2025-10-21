<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'reading_date',
        'previous_reading',
        'current_reading',
        'consumption',
        'unit',
        'notes',
        'reading_type'
    ];

    protected $casts = [
        'reading_date' => 'date',
        'previous_reading' => 'decimal:2',
        'current_reading' => 'decimal:2',
        'consumption' => 'decimal:2'
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Automatically calculate consumption
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($reading) {
            if ($reading->current_reading && $reading->previous_reading) {
                $reading->consumption = $reading->current_reading - $reading->previous_reading;
            }
        });
    }
}
