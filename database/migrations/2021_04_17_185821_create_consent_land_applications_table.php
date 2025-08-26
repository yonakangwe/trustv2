<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsentLandApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consent_land_applications', function (Blueprint $table) {
          $table->id();
          $table->string('application_id',30)->unique();
          $table->unsignedBigInteger('user_id')->nullable();
          $table->unsignedBigInteger('trust_incorporation_id')->nullable();
          $table->unsignedBigInteger('district_id')->nullable();
          $table->string('place',60)->nullable();
          $table->enum('property_type',['Movable','IMMovable']);
          $table->text('description')->nullable();
          $table->string('attachment',90)->nullable();
          $table->boolean('payment_status')->default(false);
          $table->DateTime('submitted_date')->nullable();
          $table->DateTime('approved_date')->nullable();
          $table->boolean('editable')->default(true);
          $table->boolean('application_request_status')->default(0);
          $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
          $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('consent_land_applications');
    }
}
