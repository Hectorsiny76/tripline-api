<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    /** @use HasFactory<\Database\Factories\PackageFactory> */
    use HasFactory;

    protected $table = 'packages';

    protected $hidden = ['created_at', 'updated_at', 'id'];

    protected $fillable = ['name', 'slug', 'multiplier', 'description'];

    public function trips()
    {
        return $this->belongsToMany(Trip::class);
    }
}
