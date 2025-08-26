<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT13ApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t13_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id',30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('t12_application_id')->nullable();
            $table->boolean('payment_status')->default(0);
            $table->string('formt13_attachment',191)->nullable();
            $table->string('original_certificate',191)->nullable();
            $table->boolean('application_request_status')->default(false);
            $table->boolean('editable')->default(true);
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->foreign('t12_application_id')->references('id')->on('t12_applications');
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
        Schema::dropIfExists('t13_applications');
    }
}
