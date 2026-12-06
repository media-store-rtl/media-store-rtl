<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'social_token'
    ];
    public function linkable()
    {
        return $this->morphTo();
    }
}
