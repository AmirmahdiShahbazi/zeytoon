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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('phone', 30);
            $table->unsignedSmallInteger('guest_count')->default(2);
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->text('message')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, rejected, completed, cancelled
            $table->timestamps();

            $table->index(['status', 'reservation_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
