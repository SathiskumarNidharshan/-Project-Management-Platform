<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('board_id')->constrained('boards')->cascadeOnDelete();
            $table->string('name');
            $table->string('key');
            $table->string('type');
            $table->text('description')->nullable();
            $table->json('config')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['board_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
