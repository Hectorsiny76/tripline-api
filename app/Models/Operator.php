<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    /** @use HasFactory<\Database\Factories\OperatorFactory> */
    use HasFactory;

    protected $table = 'operators';

    protected $hidden = ['created_at', 'updated_at', 'id'];

    protected $fillable = ['name', 'email'];

    public function destinations()
    {
        return $this->belongsToMany(Destination::class);
    }
}
