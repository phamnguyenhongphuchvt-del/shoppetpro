<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'name',
        'type',
        'breed',
        'price',
        'description',
        'image',
        'status',
        'user_id',
        'rating'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
    public function ratings()
    {
        return $this->hasMany(\App\Models\PetRating::class);
    }

    public function images()
    {
        return $this->hasMany(\App\Models\PetImage::class)->orderBy('order');
    }

    public function mainImage()
    {
        return $this->hasOne(\App\Models\PetImage::class)->orderBy('order');
    }

    public function getAverageRatingAttribute()
    {
        if ($this->relationLoaded('ratings')) {
            return round($this->ratings->avg('rating') ?? 0, 1);
        }
        return round($this->ratings()->avg('rating') ?? 0, 1);
    }

    public function getRatingCountAttribute()
    {
        if ($this->relationLoaded('ratings')) {
            return $this->ratings->count();
        }
        return $this->ratings()->count();
    }
}
