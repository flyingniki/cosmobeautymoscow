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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('logo')->nullable();
            $table->string('phone');
            $table->string('phone_display');
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();
            $table->string('instagram_handle')->nullable();
            $table->json('locations')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('hero_eyebrow')->nullable();
            $table->text('hero_title')->nullable();
            $table->text('hero_text')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('procedures_title')->nullable();
            $table->text('procedures_text')->nullable();
            $table->string('advantages_title')->nullable();
            $table->json('advantages')->nullable();
            $table->string('booking_title')->nullable();
            $table->text('booking_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
