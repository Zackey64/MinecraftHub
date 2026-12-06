<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // 認証情報
            $table->string('name')->unique();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            // Java Edition
            $table->string('java_name')->nullable();
            $table->uuid('java_uuid')->nullable()->unique();
            // Bedrock Edition
            $table->string('bedrock_name')->nullable();
            $table->uuid('bedrock_uuid')->nullable()->unique();
            // 共通情報
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};
