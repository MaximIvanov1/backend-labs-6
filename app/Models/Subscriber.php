<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    /**
     * Fillable attributes for mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    /**
     * Hidden attributes when converting to array/JSON
     */
    protected $hidden = [
        'updated_at',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}