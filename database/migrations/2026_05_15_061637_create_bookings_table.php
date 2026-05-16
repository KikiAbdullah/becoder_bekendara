<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('vehicle_id')->index();
            $table->dateTime('start_date')->index();
            $table->dateTime('end_date')->index();
            
            // Pricing & Payment
            $table->decimal('price', 15, 2);
            $table->decimal('dp_amount', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->decimal('deposit', 15, 2)->default(0);
            $table->decimal('penalty', 15, 2)->default(0);
            $table->text('penalty_reason')->nullable();
            
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending')->index();
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->text('notes')->nullable();
            
            // Pickup Info & Media
            $table->dateTime('pickup_time')->nullable();
            $table->unsignedBigInteger('pickup_by')->nullable();
            $table->bigInteger('pickup_km')->nullable();
            $table->integer('pickup_fuel')->nullable(); // percentage
            $table->string('pickup_photo_front')->nullable();
            $table->string('pickup_photo_left')->nullable();
            $table->string('pickup_photo_right')->nullable();
            $table->string('pickup_photo_back')->nullable();
            $table->string('pickup_video')->nullable();
            
            // Return Info & Media
            $table->dateTime('return_time')->nullable();
            $table->unsignedBigInteger('return_by')->nullable();
            $table->bigInteger('return_km')->nullable();
            $table->integer('return_fuel')->nullable();
            $table->string('return_photo_front')->nullable();
            $table->string('return_photo_left')->nullable();
            $table->string('return_photo_right')->nullable();
            $table->string('return_photo_back')->nullable();
            $table->string('return_video')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('pickup_by')->references('id')->on('users');
            $table->foreign('return_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}
