<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'tag',
        'link',
        'linkable_type',
        'linkable_id',
        'status',
        'social_id',
        'social_token',
    ];

    protected $hidden = ['social_token'];

    protected $casts = [
        'social_token' => 'encrypted',
    ];

    public function linkable()
    {
        return $this->morphTo();
    }
}
