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
            $table->string('first_name',20);
            $table->string('middle_name',20)->nullable();
            $table->string('last_name',20);
            $table->string("postal_address",191);
            $table->string('phone_number',15);
            $table->string('fax',20)->nullable();
            $table->string('house_number',20)->nullable();
            $table->string('email_address',45)->nullable();
            $table->string('photo',191);
            $table->string('cv',191);
            $table->string('copy_identity',191);
            $table->boolean('nationality')->nullable()->comment("1 - Tanzanian 2-NON Tanzanian");
            $table->string('identity_number',191)->nullable();
            $table->unsignedBigInteger('identity_type_id')->nullable();
            $table->enum('status',["ELECTED","RELECTED","REMOVED"])->default('ELECTED');
            $table->boolean('active')->default(true);
            $table->unsignedInteger('batch_no');
            $table->boolean('batch_status')->default(false);
            $table->string('attachment',191)->nullable();



            $table->unsignedBigInteger('t14_application_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('ward_id')->nullable();

            $table->foreign('t14_application_id')->references('id')->on('t14_applications');
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('region_id')->references('id')->on('regions');
            $table->foreign('district_id')->references('id')->on('districts');
            $table->foreign('identity_type_id')->references('id')->on('identity_types');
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
