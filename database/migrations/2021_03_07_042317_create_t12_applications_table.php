<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT12ApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t12_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id',30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trust_incorporation_id');
            $table->string('proposed_title',191)->nullable();
            $table->boolean('payment_status')->default(0);
            $table->string('minute_attachment',191)->nullable();
            $table->string('formt12_attachment',191)->nullable();
            $table->boolean('application_request_status')->default(false);
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->boolean('editable')->default(true);
            $table->boolean('formt13_status')->default(false);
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
        Schema::dropIfExists('t12_applications');
    }
}
