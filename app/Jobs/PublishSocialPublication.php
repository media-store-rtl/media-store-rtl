<?php

namespace App\Jobs;

use App\Models\SocialAccount;
use App\Models\SocialPublication;
use App\Services\SocialPublishing\SocialPublisherManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class PublishSocialPublication implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries;
    public array $backoff;

    public function __construct(public int $publicationId)
    {
        $this->onQueue(config('social-publishing.queue', 'social-publishing'));
        $this->tries = max(1, (int) config('social-publishing.tries', 3));
        $this->backoff = config('social-publishing.backoff', [60, 300, 900]);
    }

    public function uniqueId(): string
    {
        return 'social-publication:' . $this->publicationId;
    }

    public function uniqueFor(): int
    {
        return 3600;
    }

    public function handle(SocialPublisherManager $publishers): void
    {
        $publication = SocialPublication::query()->findOrFail($this->publicationId);

        if ($publication->status === 'published') {
            return;
        }

        if ($publication->scheduled_at && $publication->scheduled_at->isFuture()) {
            return;
        }

        $account = SocialAccount::query()
            ->where('platform', $publication->platform)
            ->where('is_active', true)
            ->firstOrFail();

        $publication->forceFill([
            'status' => 'publishing',
            'attempts' => $publication->attempts + 1,
            'last_attempt_at' => now(),
            'error_message' => null,
        ])->save();

        try {
            $result = $publishers->driver($publication->platform)->publish($publication, $account);

            $publication->forceFill([
                'status' => 'published',
                'provider_post_id' => $result['id'] ?? null,
                'provider_post_url' => $result['url'] ?? null,
                'published_at' => now(),
                'error_message' => null,
            ])->save();
        } catch (Throwable $exception) {
            $publication->forceFill([
                'status' => 'failed',
                'error_message' => mb_substr($exception->getMessage(), 0, 5000),
            ])->save();

            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        SocialPublication::query()
            ->whereKey($this->publicationId)
            ->where('status', '!=', 'published')
            ->update([
                'status' => 'failed',
                'error_message' => mb_substr($exception?->getMessage() ?? 'Unknown publishing error', 0, 5000),
                'updated_at' => now(),
            ]);
    }
}
