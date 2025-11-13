<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'barber_id',
        'service_id',
        'start_time',
        'status',
        'price',
        'notes'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'price' => 'decimal:2'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barber(): BelongsTo {
        return $this->belongsTo(User::class, 'barber_id');
    }

    public function service(): BelongsTo {
        return $this->belongsTo(Service::class);
    }
}
