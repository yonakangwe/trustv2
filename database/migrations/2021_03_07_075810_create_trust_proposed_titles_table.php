<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustProposedTitlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_proposed_titles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trust_incorporation_id')->nullable();
            $table->unsignedBigInteger('t12_application_id')->nullable();
            $table->string('title',191)->unique()->nullable();
            $table->boolean('active')->default(true);
            $table->foreign('trust_incorporation_id')->references('id')->on('trust_incorporations');
            $table->foreign('t12_application_id')->references('id')->on('t12_applications');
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
        Schema::dropIfExists('trust_proposed_titles');
    }
}
