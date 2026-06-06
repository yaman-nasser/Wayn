<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('hotel_profiles');

        Schema::dropIfExists('restaurant_profiles');

        Schema::dropIfExists('guide_profiles');
    }

    public function down(): void
    {
        //
    }
};