<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed initial data
        DB::table('settings')->insert([
            ['key' => 'rental_name', 'value' => 'KUNCIKARYA RENT'],
            ['key' => 'rental_address', 'value' => 'Jl. Kebon Jeruk No. 123, Jakarta'],
            ['key' => 'rental_phone', 'value' => '08123456789'],
            ['key' => 'rental_email', 'value' => 'admin@kuncikarya.rent'],
            ['key' => 'rental_logo', 'value' => null],
            ['key' => 'rental_footer_note', 'value' => 'Terima kasih telah menggunakan jasa layanan kami.'],
            ['key' => 'primary_color', 'value' => '#666cff'],
            ['key' => 'secondary_color', 'value' => '#666cff'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
