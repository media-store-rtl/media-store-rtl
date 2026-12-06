<?php

namespace Tests\Unit;

use App\Http\Controllers\SocialPublishController;
use App\Models\SocialSetting;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use ReflectionMethod;

class SocialSettingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('social_settings', function (Blueprint $table): void {
            $table->unsignedBigInteger('id')->primary();
            $table->text('telegram_bot_token')->nullable();
            $table->string('telegram_chat_id')->nullable();
            $table->string('instagram_user_id')->nullable();
            $table->text('instagram_access_token')->nullable();
            $table->string('instagram_graph_version', 20)->default('v27.0');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('social_settings');

        parent::tearDown();
    }

    public function test_credentials_are_encrypted_in_database_and_decrypted_by_the_model(): void
    {
        $setting = new SocialSetting();
        $setting->id = 1;
        $setting->telegram_bot_token = 'telegram-secret-token';
        $setting->instagram_access_token = 'instagram-secret-token';
        $setting->instagram_graph_version = 'v22.0';
        $setting->save();

        $stored = DB::table('social_settings')->where('id', 1)->first();

        $this->assertNotSame('telegram-secret-token', $stored->telegram_bot_token);
        $this->assertNotSame('instagram-secret-token', $stored->instagram_access_token);
        $this->assertSame('telegram-secret-token', $setting->fresh()->telegram_bot_token);
        $this->assertSame('instagram-secret-token', $setting->fresh()->instagram_access_token);
    }

    public function test_credentials_are_hidden_from_model_serialization(): void
    {
        $setting = new SocialSetting();
        $setting->id = 1;
        $setting->telegram_bot_token = 'telegram-secret-token';
        $setting->instagram_access_token = 'instagram-secret-token';
        $setting->instagram_graph_version = 'v22.0';
        $setting->save();

        $serialized = $setting->fresh()->toArray();

        $this->assertArrayNotHasKey('telegram_bot_token', $serialized);
        $this->assertArrayNotHasKey('instagram_access_token', $serialized);
        $this->assertArrayHasKey('instagram_graph_version', $serialized);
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
