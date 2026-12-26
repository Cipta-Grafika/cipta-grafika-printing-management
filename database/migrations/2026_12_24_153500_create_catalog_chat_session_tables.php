<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('catalog_chat_sessions')) {
            Schema::create('catalog_chat_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('visitor_uuid', 64)->index();
                $table->string('session_token', 80)->unique();
                $table->string('ip_address', 45)->nullable();
                $table->string('region_city', 120)->nullable();
                $table->string('device_type', 30)->nullable();
                $table->string('os_name', 50)->nullable();
                $table->string('browser_name', 50)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('entry_page_url')->nullable();
                $table->text('current_page_url')->nullable();
                $table->string('last_topic_key', 100)->nullable();
                $table->unsignedInteger('message_count')->default(0);
                $table->boolean('has_unmatched')->default(false);
                $table->timestamp('last_activity_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('catalog_chat_messages')) {
            Schema::create('catalog_chat_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('session_id')->index();
                $table->foreign('session_id')
                    ->references('id')
                    ->on('catalog_chat_sessions')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
                $table->string('role', 20);
                $table->text('message_text');
                $table->string('matched_topic_key', 100)->nullable()->index();
                $table->decimal('confidence_score', 5, 2)->nullable();
                $table->boolean('is_unmatched')->default(false);
                $table->json('recommended_products')->nullable();
                $table->json('quick_replies')->nullable();
                $table->text('page_url')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_chat_messages');
        Schema::dropIfExists('catalog_chat_sessions');
    }
};
