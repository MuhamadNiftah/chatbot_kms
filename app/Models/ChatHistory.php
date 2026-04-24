<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    protected $connection = 'ai_chat';
    protected $table = 'chat_history';
    protected $primaryKey = 'history_id';
    public $timestamps = false;

    protected $fillable = [
        'conversation_id',
        'question',
        'answer',
        'timestamp',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];
}
