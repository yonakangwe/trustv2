<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationProgressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_progress', function (Blueprint $table) {
          $table->id();
          $table->unsignedBigInteger('service_id')->nullable();
          $table->unsignedBigInteger('service_type_id')->nullable();
          $table->unsignedBigInteger('role_id')->nullable();
          $table->unsignedBigInteger('user_id')->nullable();
          $table->unsignedBigInteger('sender_id')->nullable();
          $table->unsignedBigInteger('receiver_id')->nullable();
          $table->mediumText('comments')->nullable();
          $table->date('date')->nullable();
          $table->boolean('status')->default(0);
          $table->boolean('active')->default(1);
          $table->enum('progress',['RECEIVED','UNDER REVIEW','ACCEPTED','REVOKED'])->default('RECEIVED');
          $table->foreign('role_id')->references('id')->on('roles');
          $table->foreign('user_id')->references('id')->on('users');
          $table->foreign('sender_id')->references('id')->on('users');
          $table->foreign('receiver_id')->references('id')->on('users');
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
        Schema::dropIfExists('application_progress');
    }
}
