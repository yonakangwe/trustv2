<?php

use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('users')->insert([
            'first_name' => 'Admin',
            'middle_name'=> "Middle",
            'last_name'=> "Last",
            'phone_number'=>"0719988993",
            'email' => 'admin@rita.com',
            'password' => Hash::make('rita'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        \DB::table('users')->insert([
            'first_name' => 'Applicant',
            'middle_name'=> "Middle",
            'last_name'=> "Last",
            'phone_number'=>"0719988993",
            'email' => 'applicant@rita.com',
            'password' => Hash::make('applicant'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s')
        ]);
        \DB::table('users')->insert([
            'first_name' => 'Officer',
            'middle_name'=> "Middle",
            'last_name'=> "Last",
            'phone_number'=>"0719988993",
            'email' => 'officer@rita.com',
            'password' => Hash::make('officer'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s')
        ]);
        \DB::table('users')->insert([
            'first_name' => 'Manager',
            'middle_name'=> "Middle",
            'last_name'=> "Last",
            'phone_number'=>"0719988993",
            'email' => 'manager@rita.com',
            'password' => Hash::make('manager'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s')
        ]);
        \DB::table('users')->insert([
            'first_name' => 'Director',
            'middle_name'=> "Middle",
            'last_name'=> "Last",
            'phone_number'=>"0719988993",
            'email' => 'director@rita.com',
            'password' => Hash::make('director'),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s')
        ]);




        $this->command->info('Users table seeded!');

        $user1 =  \App\Models\User::find(1);
        $user2 =  \App\Models\User::find(2);
        $user3 =  \App\Models\User::find(3);
        $user4 =  \App\Models\User::find(4);
        $user5 =  \App\Models\User::find(5);

        $user1->assignRole('Admin');
        $user2->assignRole('Applicant');
        $user3->assignRole('Officer');
        $user4->assignRole('Manager');
        $user5->assignRole('Director');


        $this->command->info('User Assigned Roles');
    }
}
