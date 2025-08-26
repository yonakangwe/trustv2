<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT16ApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t16_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id',30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trust_incorporation_id');
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('ward_id')->nullable();
            $table->string('box_number',15)->nullable();
            $table->boolean('payment_status')->default(0);
            $table->boolean('application_request_status')->default(0);
            $table->string('minute_attachment',191)->nullable();
            $table->string('formt16_attachment',191)->nullable();
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->boolean('editable')->default(true);
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('ward_id')->references('id')->on('wards');
            $table->foreign('country_id')->references('id')->on('countries');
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
        Schema::dropIfExists('t16_applications');
    }
}
