<?php   // database/migrations/2025_05_28_000002_migrate_land_detail_data.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateMigrateLandDetailDataTable extends Migration
{
    public function up(): void
    {
        DB::statement("
            INSERT INTO land_details
            (consent_land_application_id, property_type, description, created_at, updated_at)
            SELECT id, property_type, description, NOW(), NOW()
            FROM consent_land_applications
        ");
    }

    public function down(): void
    {
        // Put the data back (helpful on rollback)
        DB::statement("
            UPDATE consent_land_applications cla
            JOIN land_details ld
              ON ld.consent_land_application_id = cla.id
            SET 
                cla.property_type = ld.property_type,
                cla.description   = ld.description
        ");
    }
};
