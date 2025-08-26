<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT15ApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t15_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id',30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trust_incorporation_id')->nullable();
            $table->string('attachment',191)->nullable();
            $table->boolean('payment_status')->default(false);
            $table->double('fee',10,2)->nullable();
            $table->double('penalty',10,2)->nullable();
            $table->boolean('application_status')->default(false);
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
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
        Schema::dropIfExists('t15_applications');
    }
}
