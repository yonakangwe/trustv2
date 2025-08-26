<?php   // …000003_strip_land_columns_from_consent_applications.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class  CreateStripLandColumnsFromConsentApplicationsTable extends Migration
{
    public function up(): void
    {
        Schema::table('consent_land_applications', function (Blueprint $table) {
            $table->dropColumn(['property_type', 'description']);
        });
    }

    public function down(): void
    {
        Schema::table('consent_land_applications', function (Blueprint $table) {
            $table->enum('property_type', ['Movable', 'IMMovable'])->nullable();
            $table->text('description')->nullable();
        });
    }
};
