<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrusteesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trustees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trust_incorporation_id')->nullable();
            $table->unsignedBigInteger('ward_id')->nullable();
            $table->string('first_name',20);
            $table->string('middle_name',20)->nullable();
            $table->string('last_name',20);
            $table->string("postal_address",191);
            $table->string('phone_number',15);
            $table->string('fax',20)->nullable();
            $table->string('house_number',20)->nullable();
            $table->string('email_address',45)->nullable();
            $table->string('photo',191)->nullable();
            $table->string('national_identity',191)->nullable();
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('ward_id')->references('id')->on('wards');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trustees');
    }
}
