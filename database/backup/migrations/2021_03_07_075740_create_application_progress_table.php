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
          $table->unsignedBigInteger('application_id')->nullable();
          $table->unsignedBigInteger('role_id')->nullable();
          $table->unsignedBigInteger('user_id')->nullable();
          $table->mediumText('comments')->nullable();
          $table->date('date')->nullable();
          $table->boolean('status')->default(0);
          $table->boolean('active')->default(1);
          $table->foreign('role_id')->references('id')->on('roles');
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
        Schema::dropIfExists('application_progress');
    }
}
