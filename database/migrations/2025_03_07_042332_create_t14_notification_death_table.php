<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateT14NotificationDeathTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t14_notification_death', function (Blueprint $table) {
            $table->id();
            $table->string('application_id', 30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trust_incorporation_id')->nullable();
            $table->unsignedBigInteger('trustee_id')->nullable();
            $table->string('death_attachment', 191)->nullable();
            $table->Date('date_of_death')->nullable();
            $table->boolean('payment_status')->default(false);
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->boolean('editable')->default(true);
            $table->boolean('application_request_status')->default(0);
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('trustee_id')->references('id')->on('trustees');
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
        Schema::dropIfExists('t14_notification_death');
    }
}
