<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetRating extends Model
{
    protected $fillable = [
        'pet_id',
        'rating',
        'comment',
        'user_id',
    ];

    public function pet()
    {
        return $this->belongsTo(\App\Models\Pet::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
