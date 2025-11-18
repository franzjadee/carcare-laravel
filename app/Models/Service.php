<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'car_id',
        'performed_by',
        'materials',
        'labor',
        'other_cost',
        'cost',
        'status',
    ];


    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
