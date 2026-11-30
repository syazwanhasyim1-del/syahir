<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id(); $table->string('number')->unique(); $table->string('type'); $table->unsignedTinyInteger('capacity'); $table->decimal('price', 10, 2); $table->text('description')->nullable(); $table->string('status')->default('Available'); $table->timestamps();
        });
        Schema::create('customers', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->unique(); $table->string('phone')->nullable(); $table->timestamps();
        });
        Schema::create('bookings', function (Blueprint $table) {
            $table->id(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('room_id')->nullable()->constrained()->nullOnDelete(); $table->string('name'); $table->string('email')->index(); $table->string('phone')->nullable(); $table->string('room_number'); $table->string('room_type'); $table->date('check_in'); $table->date('check_out'); $table->unsignedSmallInteger('nights'); $table->unsignedTinyInteger('guests'); $table->decimal('total', 10, 2); $table->string('payment_method'); $table->string('status')->default('Confirmed'); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); Schema::dropIfExists('customers'); Schema::dropIfExists('rooms'); }
};
