<?php

namespace Database\Seeders\Landlord;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LandlordUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if users table exists and if there are no users yet
        if (DB::connection('landlord')->getSchemaBuilder()->hasTable('users')) {
            if (DB::connection('landlord')->table('users')->count() === 0) {
                DB::connection('landlord')->table('users')->insert([
                    [
                        'name' => 'Super Admin',
                        'email' => 'admin@saleprosaas.com',
                        'password' => Hash::make('admin123'), // Default password - change this!
                        'phone' => null,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
                
                $this->command->info('Landlord user created successfully!');
                $this->command->warn('Default credentials: admin@saleprosaas.com / admin123');
                $this->command->warn('Please change the default password after first login!');
            } else {
                $this->command->info('Landlord users already exist. Skipping seed.');
            }
        } else {
            $this->command->error('Users table does not exist in landlord database. Please run migrations first.');
        }
    }
}
