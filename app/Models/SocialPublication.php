<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SocialPublication extends Model
{
    protected $fillable = [
        'blog_id',
        'platform',
        'status',
        'content_payload',
        'scheduled_at',
        'attempts',
        'last_attempt_at',
        'published_at',
        'provider_post_id',
        'provider_post_url',
        'error_message',
        'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'content_payload' => 'array',
            'scheduled_at' => 'datetime',
            'last_attempt_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $publication): void {
            $publication->idempotency_key ??= (string) Str::uuid();
        });
    }

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
