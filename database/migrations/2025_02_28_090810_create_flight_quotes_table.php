<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlightQuotesTable extends Migration
{
    public function up()
    {
        Schema::create('flight_quotes', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 255);         // From form: full_name
            $table->string('email', 255);             // From form: email
            $table->string('phone', 20);              // From form: phone
            $table->string('passport_number', 50);    // From form: passport_number
            $table->integer('num_travelers');         // From form: num_travelers
            $table->string('carrier');                // From form: carrier
            $table->string('departure');              // From form: departure
            $table->string('arrival');                // From form: arrival
            $table->string('price');                  // From form: price (stored as string per validation)
            $table->string('status')->default('pending'); // Optional status field
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('flight_quotes');
    }
}