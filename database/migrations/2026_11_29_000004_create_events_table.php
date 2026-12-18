<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('short_description', 600);
            $table->longText('description');
            $table->string('venue')->nullable();
            $table->string('city');
            $table->string('state')->nullable();
            $table->date('event_date')->nullable();
            $table->time('event_time')->nullable();
            $table->unsignedInteger('duration_days')->default(1);
            $table->unsignedInteger('guests')->nullable();
            $table->decimal('starting_price', 12, 2)->nullable();
            $table->string('image')->nullable();
            $table->json('highlights')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
