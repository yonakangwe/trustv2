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
            $table->string('application_request_id',30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('trust_category_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('ward_id')->nullable();
            $table->string('supreme_authority',90)->nullable();
            $table->string('original_certificate_number',20)->unique();
            $table->string('certificate_number',20)->nullable();
            $table->string('year_registration',6)->nullable();
            $table->string('trust_category_name')->nullable();
            $table->string('dispute_settlement')->nullable();
            $table->string('trust_subject',191)->nullable();
            $table->string('persons_cease_circumstances',191)->nullable();
            $table->string('trustees_appointed_by',191)->nullable();
            $table->string('common_seal_affix',191)->nullable();
            $table->string('lands_proposed_body',191)->nullable();
            $table->DateTime('submitted_date')->nullable();
            $table->DateTime('approved_date')->nullable();
            $table->boolean('existing_status')->default(false);
            $table->DateTime('registered_date')->nullable()->nullable();
            $table->boolean('application_payment_status')->default(0);
            $table->DateTime('application_request_date');
            $table->string('formt11_attachment',191)->nullable();
            $table->string('cert_registrar_political_parties',191)->nullable();
            $table->string('cert_registrar_mha',191)->nullable();
            $table->string('cert_registration_bmt',191)->nullable();
            $table->string('cert_registration_basata',191)->nullable();
            $table->boolean('editable')->default(true);
            $table->boolean('application_request_status')->default(0);//NOT APPROVED
            $table->enum('incorporation_status',['INACTIVE','ACTIVE','REVOKED','DORMANT'])->default('INACTIVE');
            $table->foreign('trust_category_id')->references('id')->on('trust_categories');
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
        Schema::dropIfExists('trust_incorporations');
    }
}
