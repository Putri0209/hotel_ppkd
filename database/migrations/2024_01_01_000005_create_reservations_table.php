<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // RES-YYYYMMDD-XXXX
            $table->foreignId('guest_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->foreignId('receptionist_id')->constrained('users')->onDelete('cascade');
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->time('arrival_time')->nullable();
            $table->integer('person')->default(1);
            $table->enum('purpose', ['leisure', 'business', 'family', 'honeymoon', 'other'])->default('leisure');
            $table->decimal('room_rate', 12, 2); // harga per malam saat booking
            $table->integer('total_nights');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('payment_method', ['cash', 'transfer', 'debit', 'credit'])->nullable();
            $table->enum('payment_status', ['unpaid', 'dp', 'paid'])->default('unpaid');
            $table->enum('status', ['confirmed', 'checked_in', 'checked_out', 'cancelled', 'no_show'])->default('confirmed');
            $table->text('special_requests')->nullable();
            $table->text('notes')->nullable();
            // Card / payment detail fields
            $table->string('card_number')->nullable();
            $table->string('card_holder_name')->nullable();
            $table->string('card_type')->nullable();
            $table->string('card_expiry')->nullable();
            $table->string('bank_transfer_alt')->nullable();
            $table->text('card_signature')->nullable();
            $table->string('deposit_box_number')->nullable();
            $table->string('deposit_issued_by')->nullable();
            $table->date('deposit_issued_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
