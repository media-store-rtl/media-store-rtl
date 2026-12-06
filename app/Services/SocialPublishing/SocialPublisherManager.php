<?php

namespace App\Services\SocialPublishing;

use InvalidArgumentException;

class SocialPublisherManager
{
    public function driver(string $platform): SocialPublisher
    {
        $driver = config("social-publishing.drivers.{$platform}");

        if (! is_string($driver) || ! class_exists($driver)) {
            throw new InvalidArgumentException("The [{$platform}] social publishing driver is not configured.");
        }

        $publisher = app($driver);

        if (! $publisher instanceof SocialPublisher) {
            throw new InvalidArgumentException("The [{$platform}] driver must implement SocialPublisher.");
        }

        return $publisher;
    }
}
