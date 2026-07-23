<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    /** @use HasFactory<\Database\Factories\DestinationFactory> */
    use HasFactory;

    protected $table = 'destinations';

    protected $hidden = ['created_at', 'updated_at', 'id'];

    protected $fillable = ['name', 'slug', 'duration', 'difficulty', 'base_price', 'capacity', 'operator_id', 'activities', 'dates'];

    protected function casts(): array
    {
        return [
            'activities' => 'array',
            'dates' => 'array',
        ];
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }

    public function trips()
    {
        return $this->belongsToMany(Trip::class);
    }

}
