<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('board_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('board_id')->constrained('boards')->cascadeOnDelete();
            $table->string('token')->unique();
            $table->string('password_hash')->nullable();
            $table->json('permissions')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('board_shares');
    }
};

