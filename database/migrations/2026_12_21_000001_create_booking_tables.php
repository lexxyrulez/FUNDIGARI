<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('about', 200)->nullable();
            // Empty means that the price is given after looking at the car.
            $table->unsignedInteger('price')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 120);
            $table->string('phone', 15)->index();
            $table->string('car', 80);
            $table->string('plate', 20)->nullable();
            $table->string('place', 300);
            // What was chosen, with the prices of that day.
            $table->json('services');
            $table->date('day');
            $table->string('time', 10);
            $table->string('notes', 1000)->nullable();
            $table->string('status', 12)->default('new')->index();
            $table->string('mechanic', 80)->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->string('workshop_note', 1000)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['day', 'time']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('name', 40)->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'bookings', 'services'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
