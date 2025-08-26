<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustApplicationAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_application_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trust_incorporation_id');
            $table->string('recommendation_letter_dc',191);
            $table->string('minute_meeting',191);
            $table->string('trust_deeds',191);
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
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
        Schema::dropIfExists('trust_application_attachments');
    }
}
