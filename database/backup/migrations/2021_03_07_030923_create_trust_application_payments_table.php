<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustApplicationPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_application_payments', function (Blueprint $table) {
          $table->id();
          $table->string('application_id',30)->unique();
          $table->unsignedBigInteger('trust_revenue_code_id')->nullable();
          $table->string('bill_id',45)->unique();
          $table->double('paid_amount',20,2)->default(0);
          $table->string('control_number')->nullable();
          $table->string('payment_receipt')->nullable();
          $table->string('pay_email')->nullable();
          $table->string('pay_phone')->nullable();
          $table->boolean('payment_status')->default(0);
          $table->foreign('trust_revenue_code_id')->references('id')->on('trust_revenue_codes');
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
        Schema::dropIfExists('trust_application_payments');
    }
}
