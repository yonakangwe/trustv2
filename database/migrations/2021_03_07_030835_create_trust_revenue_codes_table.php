<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrustRevenueCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trust_revenue_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code',5);
            $table->string('revenue_type',20);
            $table->double('fee',20,2);
            $table->string('revenue_source',60)->nullable();
            $table->string('gfs_code',10);
            $table->string('gfs_code_description',60)->nullable();
            $table->SoftDeletes();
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
        Schema::dropIfExists('trust_revenue_codes');
    }
}
