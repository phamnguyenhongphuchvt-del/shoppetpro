<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\SupportMessage;

class SupportConversation extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'status',
        'last_message',
        'last_sender',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'conversation_id')->orderBy('created_at', 'asc');
    }
}
