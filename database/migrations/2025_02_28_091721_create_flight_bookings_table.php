<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlightBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('flight_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // From request: name
            $table->string('email');             // From request: email
            $table->string('phone');             // From request: phone
            $table->string('flight_carrier');    // From request: flight_carrier
            $table->string('departure_code');    // From request: departure_code
            $table->string('arrival_code');      // From request: arrival_code
            $table->string('price');             // From request: price (stored as string per current use)
            $table->string('status')->default('pending'); // Optional status field
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('flight_bookings');
    }
}