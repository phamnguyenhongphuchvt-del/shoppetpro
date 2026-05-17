<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'note',
        'items',
        'total',
        'status',
        'user_id',
        'order_number',
        'payment_code',
        'payment_status',
        'payment_date'
    ];

    protected $casts = [
        'items' => 'array',
    ];

    /**
     * Ensure items is always returned as an array even if stored as a JSON string.
     */
    public function getItemsAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_null($value) || $value === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        if (is_string($decoded)) {
            $decoded = json_decode($decoded, true);
        }

        return is_array($decoded) ? $decoded : [];
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
