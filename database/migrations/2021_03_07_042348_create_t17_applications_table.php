<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT17ApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t17_applications', function (Blueprint $table) {
          $table->id();
          $table->string('application_id',30)->unique();
          $table->unsignedBigInteger('user_id');
          $table->unsignedBigInteger('trust_incorporation_id')->nullable();
          $table->text('form_change')->nullable();
          $table->text('effect_change')->nullable();
          $table->date('date_change')->nullable();
          $table->string('letter_attachment',191)->nullable();
          $table->string('formt17_attachment',191)->nullable();
          $table->DateTime('submitted_date')->nullable();
          $table->DateTime('approved_date')->nullable();
          $table->boolean('application_request_status')->default(false);
          $table->boolean('editable')->default(true);
          $table->boolean('payment_status')->default(false);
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
        Schema::dropIfExists('t17_applications');
    }
}
