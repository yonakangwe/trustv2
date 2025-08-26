<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustApplicationStepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_application_steps', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('service_type_id');
            $table->boolean('step1')->default(true);
            $table->boolean('step2')->default(false);
            $table->boolean('step3')->default(false);
            $table->boolean('step4')->default(false);
            $table->boolean('step5')->default(false);
            $table->boolean('step6')->default(false);
            $table->boolean('step7')->default(false);
            $table->boolean('step8')->default(false);
            $table->boolean('step9')->default(false);
            $table->boolean('step10')->default(false);
            $table->boolean('status')->default(false);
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
        Schema::dropIfExists('trust_application_steps');
    }
}
