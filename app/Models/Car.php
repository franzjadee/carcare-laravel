<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    // Add fillable fields (only the fields you want to allow mass assignment)
    protected $fillable = ['user_id', 'plate_number', 'model', 'mileage'];


    public function user()
{
    return $this->belongsTo(User::class);
}

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
