<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 32);
            $table->string('external_account_id')->nullable();
            $table->string('display_name')->nullable();
            $table->string('username')->nullable();
            $table->text('access_token')->nullable();
            $table->text('refresh_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->json('scopes')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['platform', 'external_account_id'], 'social_accounts_platform_external_unique');
            $table->index(['platform', 'is_active']);
        });

        Schema::create('social_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('platform', 32);
            $table->string('status', 24)->default('draft');
            $table->json('content_payload')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('provider_post_id')->nullable();
            $table->text('provider_post_url')->nullable();
            $table->text('error_message')->nullable();
            $table->uuid('idempotency_key')->unique();
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
            $table->index(['platform', 'status']);
            $table->unique(['blog_id', 'platform'], 'social_publications_blog_platform_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_publications');
        Schema::dropIfExists('social_accounts');
    }
};
