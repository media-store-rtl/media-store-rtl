<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialSetting extends Model
{
    public $incrementing = false;
    protected $fillable = [
        'telegram_bot_token',
        'telegram_chat_id',
        'instagram_user_id',
        'instagram_access_token',
        'instagram_graph_version',
    ];

    protected $hidden = [
        'telegram_bot_token',
        'instagram_access_token',
    ];

    protected $casts = [
        'telegram_bot_token' => 'encrypted',
        'instagram_access_token' => 'encrypted',
    ];
}
