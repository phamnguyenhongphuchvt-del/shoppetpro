<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SupportConversation;
use App\Models\User;

class SupportMessage extends Model
{
    protected $fillable = [
        'conversation_id',
        'user_id',
        'sender',
        'message',
    ];

    public function conversation()
    {
        return $this->belongsTo(SupportConversation::class, 'conversation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
