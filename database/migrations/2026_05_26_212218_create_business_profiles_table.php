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
      Schema::create('business_profiles', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('city_id')->constrained()->onDelete('cascade');

    $table->enum('type', ['hotel', 'restaurant', 'guide']);

    $table->string('name');
    $table->text('description')->nullable();

    $table->string('phone')->nullable();
    $table->string('address')->nullable();
    $table->string('image_url')->nullable();

    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

    $table->decimal('price', 8, 2)->nullable(); // للدليل
    $table->tinyInteger('stars')->nullable();   // للفنادق

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_profiles');
    }
};
