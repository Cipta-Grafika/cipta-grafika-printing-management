<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_catalog_chat_intents')) {
            Schema::create('m_catalog_chat_intents', function (Blueprint $table) {
                $table->id();
                $table->string('topic_key', 100)->unique();
                $table->string('category', 50)->default('general');
                $table->string('title');
                $table->json('keywords_synonyms');
                $table->text('answer_text');
                $table->json('product_match_keywords')->nullable();
                $table->json('quick_replies')->nullable();
                $table->integer('priority')->default(10);
                $table->boolean('is_active')->default(true);
                $table->string('created_by')->default('System');
                $table->string('updated_by')->default('System');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('catalog_chat_unmatched_logs')) {
            Schema::create('catalog_chat_unmatched_logs', function (Blueprint $table) {
                $table->id();
                $table->text('user_message');
                $table->text('normalized_message')->nullable();
                $table->string('last_topic_key', 100)->nullable();
                $table->unsignedInteger('hit_count')->default(1);
                $table->boolean('is_resolved')->default(false);
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_chat_unmatched_logs');
        Schema::dropIfExists('m_catalog_chat_intents');
    }
};
