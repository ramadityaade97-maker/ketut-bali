<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'whatsapp',
        'country',
        'guests',
        'vehicle',
        'tour_date',
        'duration',
        'tour_type',
        'tour_plan',
        'special_request',
        'status',
    ];

    protected $casts = [
        'tour_date' => 'date',
    ];
}
