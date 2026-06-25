<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id', 'date', 'day',
        'normal_orders', 'normal_rate', 'normal_total',
        'special_orders', 'special_rate', 'special_total',
        'gross_total', 'image_path'
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}

