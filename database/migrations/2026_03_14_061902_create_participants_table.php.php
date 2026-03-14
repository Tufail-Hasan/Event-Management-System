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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')
              ->constrained()
              ->onDelete('cascade');

            $table->foreignId('ticket_booking_id')
              ->nullable()
              ->constrained()
              ->onDelete('set null');

            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('status')->default('Registered');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
