<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'title',
        'description',
        'price',
        'image'
    ];

    public function getNameAttribute($value)
    {
        return $value ?? $this->attributes['title'] ?? null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['title'] = $value;
    }
}
