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
        Schema::create('home', function (Blueprint $table) {
            $table->id();
             $table->string('home_image_1')->nullable();
            $table->string('home_heading_text')->nullable();
            $table->text('home_paragraph_text')->nullable();

            $table->string('services_heading_text')->nullable();
            $table->text('services_paragraph_text')->nullable();

            $table->string('card_1_image')->nullable();
            $table->string('card_2_image')->nullable();
            $table->string('card_3_image')->nullable();

            $table->text('card_1_text_1')->nullable();
            $table->text('card_1_text_2')->nullable();
            $table->text('card_2_text_1')->nullable();
            $table->text('card_2_text_2')->nullable();
            $table->text('card_3_text_1')->nullable();
            $table->text('card_3_text_2')->nullable();

            $table->string('home_image_2')->nullable();
            $table->string('home_image_heading_text')->nullable();
            $table->text('home_image_paragraph_text')->nullable();

            // Carousel 1
            $table->string('carousel_1_image_1')->nullable();
            $table->string('carousel_1_image_2')->nullable();
            $table->string('carousel_1_image_3')->nullable();

            // Carousel 2
            for ($i = 1; $i <= 15; $i++) {
                $table->string("carousel_2_image_$i")->nullable();
            }
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home');
    }
};
