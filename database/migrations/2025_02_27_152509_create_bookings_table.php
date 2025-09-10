<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('hotel_id');
            $table->string('hotel_name');
            $table->string('offer_id');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('guests');
            $table->integer('rooms');
            $table->decimal('total_price', 8, 2);
            $table->string('currency');
            $table->string('status')->default('pending'); // e.g., pending, confirmed
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
}