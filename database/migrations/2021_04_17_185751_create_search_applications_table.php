<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSearchApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('search_applications', function (Blueprint $table) {

          $table->id();
          $table->string('application_id',30)->unique();
          $table->enum('title',['Mr','Mrs','Ms']);
          $table->string('first_name',30);
          $table->string('middle_name',30);
          $table->string('last_name',30);
          $table->enum('gender',['Male','Female']);
          $table->enum('marital_status',['Single','Married']);
          $table->date('date_of_birth');
          $table->enum('identity_type',['Driving License','National Identity Card','Voters Identity Card']);
          $table->string('identity_number',30);
          $table->unsignedBigInteger('country_id');
          $table->unsignedBigInteger('region_id')->nullable();
          $table->unsignedBigInteger('district_id')->nullable();
          $table->string('email_address')->nullable();
          $table->string('mobile_number');

          $table->unsignedBigInteger('trust_category_id')->nullable();
          $table->string('trust_name',191);
          $table->string('trust_postal_address',191);
          $table->text('description');

          $table->boolean('payment_status')->default(false);
          $table->DateTime('submitted_date')->nullable();
          $table->DateTime('approved_date')->nullable();
          $table->boolean('application_request_status')->default(false);


          $table->foreign('country_id')->references('id')->on('countries');
          $table->foreign('trust_category_id')->references('id')->on('trust_categories');
          $table->foreign('region_id')->references('id')->on('regions');
          $table->foreign('district_id')->references('id')->on('districts');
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
        Schema::dropIfExists('search_applications');
    }
}
