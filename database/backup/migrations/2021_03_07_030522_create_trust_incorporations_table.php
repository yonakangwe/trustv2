<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustIncorporationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_incorporations', function (Blueprint $table) {
            $table->id();
            $table->string('application_id',30)->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('trust_category_id')->nullable();
            $table->string('trust_category_name')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();//residence
            $table->string('trust_subject',191);
            $table->string('persons_cease_circumstances',191);
            $table->string('trustees_appointed_by',191);
            $table->string('proposed_common_seal',191);
            $table->string('common_seal_affix',191);
            $table->string('lands_proposed_body',191)->nullable();
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->date('registration_date');
            $table->boolean('application_status')->default(0);//NOT APPROVED
            $table->enum('incorporation_status',['ACTIVE','REVOKED','DORMANT'])->default('ACTIVE');
            $table->foreign('trust_category_id')->references('id')->on('trust_categories');
            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('region_id')->references('id')->on('regions');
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
        Schema::dropIfExists('trust_incorporations');
    }
}
