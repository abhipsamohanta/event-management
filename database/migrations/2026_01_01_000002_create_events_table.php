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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->longText('description');
            $table->string('banner_image', 255)->nullable();
            $table->string('venue', 255);
            $table->string('city', 255);
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->integer('total_tickets');
            $table->integer('available_tickets');
            $table->enum('status', ['draft', 'published', 'cancelled'])->default('published');
            $table->timestamps();

            $table->index(['event_date', 'status']);
            $table->index(['city']);
            $table->index(['category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
