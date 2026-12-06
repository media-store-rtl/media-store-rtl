<?php

namespace Tests\\Unit;

use App\\Models\\SocialSetting;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Illuminate\\Support\\Facades\\DB;
use Tests\\TestCase;

class SocialSettingTest extends TestCase
{
    use RefreshDatabase;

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
