<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique()->index();
            $table->string('brand');
            $table->string('type');
            $table->year('year');
            $table->string('color')->nullable();
            $table->enum('transmission', ['manual', 'automatic'])->default('manual');
            $table->string('fuel_type')->default('Bensin');
            $table->integer('seat_capacity')->default(5);
            
            // Media
            $table->string('photo_front')->nullable();
            $table->string('photo_left')->nullable();
            $table->string('photo_right')->nullable();
            $table->string('photo_back')->nullable();
            $table->string('video')->nullable();

            // Technical & Legal
            $table->string('engine_number')->nullable();
            $table->string('chassis_number')->nullable();
            $table->bigInteger('current_km')->default(0);
            $table->integer('maintenance_interval_km')->default(5000);
            $table->date('tax_expiry_date')->nullable();
            $table->date('stnk_expiry_date')->nullable();
            
            // Pricing & Status
            $table->decimal('rental_price', 15, 2)->default(0);
            $table->enum('status', ['available', 'rented', 'maintenance', 'inactive'])->default('available')->index();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicles');
    }
}
