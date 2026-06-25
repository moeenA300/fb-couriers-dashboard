<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;

    protected $fillable = [
        'special_rate',
        'monday_rate',
        'tuesday_rate',
        'wednesday_rate',
        'thursday_rate',
        'friday_rate',
        'saturday_rate',
        'sunday_rate',
    ];

    public function normalRateForDay(string $day): float
    {
        $key = strtolower($day) . '_rate';
        return (float) ($this->{$key} ?? 0.80);
    }

    public function specialRate(): float
    {
        return (float) ($this->special_rate ?? 1.20);
    }
}
