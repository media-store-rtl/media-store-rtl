<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->text('telegram_bot_token')->nullable();
            $table->string('telegram_chat_id')->nullable();
            $table->string('instagram_user_id')->nullable();
            $table->text('instagram_access_token')->nullable();
            $table->string('instagram_graph_version', 20)->default('v22.0');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_settings');
    }
};
