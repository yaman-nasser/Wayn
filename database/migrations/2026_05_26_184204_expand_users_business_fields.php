<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // اسم النشاط التجاري
            $table->string('business_name')
                ->nullable();

            // وصف
            $table->text('bio')
                ->nullable();

            // الهاتف
            $table->string('phone')
                ->nullable();

            // العنوان
            $table->string('address')
                ->nullable();

            // صورة
            $table->string('image')
                ->nullable();

            // النجوم للفنادق
            $table->integer('stars')
                ->nullable();

            // سعر الدليل السياحي
            $table->decimal('price_per_day', 8, 2)
                ->nullable();

            // متاح أم لا
            $table->boolean('availability')
                ->default(true);

            // رابط خارجي
            $table->string('website')
                ->nullable();

            // الموقع الجغرافي
            $table->decimal('latitude', 10, 7)
                ->nullable();

            $table->decimal('longitude', 10, 7)
                ->nullable();

            // حالة الموافقة
            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('approved');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'business_name',
                'bio',
                'phone',
                'address',
                'image',
                'stars',
                'price_per_day',
                'availability',
                'website',
                'latitude',
                'longitude',
                'status'
            ]);
        });
    }
};