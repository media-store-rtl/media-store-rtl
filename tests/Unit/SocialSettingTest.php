<?php

namespace Tests\\Unit;

use App\\Http\\Controllers\\SocialPublishController;
use App\\Models\\Link;
use Illuminate\\Support\\Facades\\URL;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use Tests\\TestCase;
use ReflectionMethod;

class SocialSettingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('links', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('link')->default('');
            $table->string('linkable_type');
            $table->unsignedBigInteger('linkable_id');
            $table->boolean('status')->default(1);
            $table->string('social_id')->nullable();
            $table->text('social_token')->nullable();
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
        });

        Schema::create('socials', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('title');
            $table->string('tag')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('socials');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('links');

        parent::tearDown();
    }

    public function test_social_token_is_encrypted_in_database_and_decrypted_by_the_model(): void
    {
        $link = new Link();
        $link->user_id = 1;
        $link->link = '';
        $link->linkable_type = 'App\\Models\\Social';
        $link->linkable_id = 1;
        $link->social_id = '@test-channel';
        $link->social_token = 'telegram-secret-token';
        $link->status = 1;
        $link->save();

        $stored = DB::table('links')->where('id', $link->id)->first();

        $this->assertNotSame('telegram-secret-token', $stored->social_token);
        $this->assertSame('telegram-secret-token', $link->fresh()->social_token);
        $this->assertArrayNotHasKey('social_token', $link->fresh()->toArray());
    }

    public function test_telegram_photo_caption_over_limit_is_rejected_without_truncation(): void
    {
        config([
            'services.telegram.bot_token' => 'test-token',
            'services.telegram.chat_id' => '@test-channel',
        ]);

        $content = (object) ['image' => (object) ['url' => 'images/test.jpg']];
        $method = new ReflectionMethod(SocialPublishController::class, 'publishTelegram');
        $result = $method->invoke(new SocialPublishController(), $content, str_repeat('x', 1025));

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('۱۰۲۴', $result['message']);
    }

    public function test_instagram_rejects_non_https_image_urls(): void
    {
        config([
            'services.instagram.user_id' => '123456',
            'services.instagram.access_token' => 'test-token',
            'services.instagram.graph_version' => 'v27.0',
        ]);
        URL::forceScheme('http');

        $content = (object) ['image' => (object) ['url' => 'images/test.jpg']];
        $method = new ReflectionMethod(SocialPublishController::class, 'publishInstagram');
        $result = $method->invoke(new SocialPublishController(), $content, 'Test caption');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('HTTPS', $result['message']);
    }
}
