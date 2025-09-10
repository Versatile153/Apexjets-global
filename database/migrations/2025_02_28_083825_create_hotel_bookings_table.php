<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('hotel_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('hotel_id');              // From form: hotel_id
            $table->string('hotel_name');            // From form: hotel_name
            $table->string('location');              // From form: location (cityCode)
            $table->string('offer_id');              // From form: offer_id
            $table->date('check_in');                // From form: check_in
            $table->date('check_out');               // From form: check_out
            $table->integer('guests');               // From form: guests
            $table->integer('rooms');                // From form: rooms
            $table->decimal('total_price', 8, 2);    // From form: total_price
            $table->string('currency');              // From form: currency
            $table->string('customer_name');         // From form: name
            $table->string('customer_email');        // From form: email
            $table->string('phone');                 // From form: phone
            $table->string('status')->default('pending'); // Booking status
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hotel_bookings');
    }
}