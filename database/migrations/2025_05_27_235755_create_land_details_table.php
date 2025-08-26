<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLandDetailsTable extends Migration
{
    public function up(): void
    {
        Schema::create('land_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consent_land_application_id');
            $table->enum('property_type', ['Movable', 'IMMovable']);
            $table->text('description')->nullable();
            $table->foreign('consent_land_application_id')->references('id')->on('consent_land_applications');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('land_details');
    }
};
