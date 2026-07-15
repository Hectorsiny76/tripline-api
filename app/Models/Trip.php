<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    /** @use HasFactory<\Database\Factories\TripFactory> */
    use HasFactory;

    protected $table = 'trips';

    protected $fillable = ['date', 'total_price', 'reference', 'status', 'token', 'destination_id', 'package_id'];

    public function destination()
    {
        return $this->hasOne(Destination::class);
    }

    public function package()
    {
        return $this->hasOne(Package::class);
    }

    public function customers()
    {
        return $this->belongsToMany(User::class, 'user_trip', 'trip_id', 'user_id');
    }
}
