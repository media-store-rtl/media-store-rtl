<?php

namespace Tests\\Unit;

use App\\Models\\SocialSetting;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use Tests\\TestCase;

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
            $table->string('instagram_graph_version', 20)->default('v22.0');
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
}
