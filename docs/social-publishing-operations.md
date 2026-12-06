# Social publishing infrastructure

This project uses Laravel's database queue. The social publishing queue is named
`social-publishing`; it is separate from the default queue so it can be operated
independently.

## Current scope

- Social account credentials are stored in `social_accounts`. Access and refresh
  tokens use Laravel's encrypted Eloquent casts and are encrypted with `APP_KEY`.
- Per-platform publication state is stored in `social_publications`.
- Every publication receives a unique idempotency key.
- Provider adapters implement
  `App\Services\SocialPublishing\SocialPublisher` and are registered in
  `config/social-publishing.php`.
- Telegram and Instagram adapters are not configured yet. WhatsApp Channel
  publishing remains unavailable through the currently planned official API path.
- No social network API request is made by this infrastructure alone.

## Deployment and database

After deploying the code, run the migration from the application root:

```bash
php artisan migrate --force
```

Do not put API tokens in source control. Configure credentials only after the
provider OAuth/token flow has been implemented. Changing `APP_KEY` after
encrypted tokens have been stored will make those tokens unreadable.

## cPanel cron

The Laravel scheduler must be invoked once per minute:

```cron
* * * * * cd /home/mediast1 && php artisan schedule:run >> /dev/null 2>&1
```

A shared-hosting-friendly queue worker can be invoked every minute and exit after
draining the queue:

```cron
* * * * * cd /home/mediast1 && php artisan queue:work database --queue=social-publishing,default --stop-when-empty --tries=3 --timeout=120 >> /dev/null 2>&1
```

Ensure the PHP binary and application path match the cPanel account. The queue
worker's timeout must remain shorter than the queue connection's
`retry_after` value.
