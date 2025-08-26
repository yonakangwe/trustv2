<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrusteeStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trustee_status', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trustee_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->boolean('batch_no');
            $table->boolean('status')->default(false);
            $table->string('attachments',191)->nullable();
            $table->foreign('trustee_id')->references('id')->on('trustees');
            $table->foreign('status_id')->references('id')->on('statuses');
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
        Schema::dropIfExists('trustee_status');
    }
}
