<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RoleTableSeeder::class);
        $this->call(UserTableSeeder::class);

        $countries = public_path('sql/countries.sql');
        $regions = public_path('sql/regions.sql');
        $districts = public_path('sql/districts.sql');
        $wards = public_path('sql/wards.sql');
        $trust_categories = public_path('sql/trust_categories.sql');
        $trust_revenue_codes = public_path('sql/trust_revenue_codes.sql');
        $trust_attachment_types = public_path('sql/trust_attachment_types.sql');
        $trust_reports = public_path('sql/reports.sql');
        $trust_foundations = public_path('sql/trust_foundations.sql');
        $certificate_types = public_path('sql/certificate_types.sql');
        $identity_types = public_path('sql/identity_types.sql');
        $registrar_generals = public_path('sql/registrar_generals.sql');

        $sql_countries = file_get_contents($countries);
        $sql_regions= file_get_contents($regions);
        $sql_districts = file_get_contents($districts);
        $sql_wards = file_get_contents($wards);
        $sql_trust_categories = file_get_contents($trust_categories);
        $sql_trust_revenue_codes = file_get_contents($trust_revenue_codes);
        $sql_trust_attachment_types = file_get_contents($trust_attachment_types);
        $sql_trust_reports = file_get_contents($trust_reports);
        $sql_trust_foundations= file_get_contents($trust_foundations);
        $sql_certificate_types= file_get_contents($certificate_types);
        $sql_identity_types= file_get_contents($identity_types);
        $sql_registrar_generals = file_get_contents($registrar_generals);


        $this->command->info('Seeding Geographical Location Tables!');
        \DB::unprepared($sql_countries);
        \DB::unprepared($sql_regions);
        \DB::unprepared($sql_districts);
        \DB::unprepared($sql_wards);

        $this->command->info('Geographical Location Tables Seeded!');

        $this->command->info('Seeding TrustCategories Tables!');
        \DB::unprepared($sql_trust_categories);
        $this->command->info('TrustCategories Tables Seeded!');

        $this->command->info('Seeding TrustRevenue Codes Tables!');
        \DB::unprepared($sql_trust_revenue_codes);
        $this->command->info('TrustRevenue Code Tables Seeded!');

        \DB::unprepared($sql_trust_attachment_types);
        $this->command->info('Attachments Seeded!');

        \DB::unprepared($sql_trust_reports);
        $this->command->info('Reports Table  Seeded!');
        \DB::unprepared($sql_trust_foundations);
        \DB::unprepared($sql_certificate_types);
        \DB::unprepared($sql_identity_types);
        \DB::unprepared($sql_registrar_generals);

    }
}
