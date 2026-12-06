<?php

namespace App\Services\SocialPublishing;

use App\Models\SocialAccount;
use App\Models\SocialPublication;

interface SocialPublisher
{
    /**
     * Publish one prepared publication and return provider identifiers.
     *
     * @return array{id?: string|null, url?: string|null}
     */
    public function publish(SocialPublication $publication, SocialAccount $account): array;
}
