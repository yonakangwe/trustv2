<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustPostalAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_postal_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trust_incorporation_id')->nullable();
            $table->unsignedBigInteger('t16_application_id')->nullabte();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->string('box_number',10);
            $table->boolean('active')->default(true);
            $table->foreign('region_id')->references('id')->on('regions');
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('t16_application_id')->references('id')->on('t16_applications');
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
        Schema::dropIfExists('trust_postal_addresses');
    }
}
