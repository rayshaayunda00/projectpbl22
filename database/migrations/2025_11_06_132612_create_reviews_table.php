<?php
// database/migrations/2024_01_01_000000_create_reviews_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReviewsTable extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->integer('rating'); // 1-5
            $table->text('review_text')->nullable();
            $table->json('media')->nullable(); // Untuk menyimpan path foto/video
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            // Pastikan satu order item hanya bisa diulas sekali
            $table->unique(['order_item_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
}