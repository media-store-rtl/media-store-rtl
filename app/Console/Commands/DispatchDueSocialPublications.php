<?php

namespace App\Console\Commands;

use App\Jobs\PublishSocialPublication;
use App\Models\SocialPublication;
use Illuminate\Console\Command;

class DispatchDueSocialPublications extends Command
{
    protected $signature = 'social-publications:dispatch-due';

    protected $description = 'Queue pending and scheduled social publications that are due';

    public function handle(): int
    {
        SocialPublication::query()
            ->whereIn('status', ['pending', 'scheduled'])
            ->where(function ($query) {
                $query->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            })
            ->select('id')
            ->chunkById(100, function ($publications): void {
                foreach ($publications as $publication) {
                    PublishSocialPublication::dispatch($publication->id);
                }
            });

        return self::SUCCESS;
    }
}
