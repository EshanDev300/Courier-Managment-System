<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        
        // Truncate users to prevent duplicates if run multiple times
        DB::table('users')->truncate();

        \App\Models\User::factory()->create([
            'name' => 'Courier Admin',
            'email' => 'admin@courier.com',
            'password' => Hash::make('Secureadmins54234'),
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Regional Manager',
            'email' => 'manager@courier.com',
            'password' => Hash::make('Lightmanagers4312'),
            'role' => 'manager',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Dispatch Staff',
            'email' => 'staff@courier.com',
            'password' => Hash::make('Staff24124'),
            'role' => 'staff',
        ]);
        
        // Add dummy branch
        DB::table('branches')->truncate();
        DB::table('branches')->insert([
            'name' => 'Main Hub',
            'address' => 'Central Cyber Sector',
            'phone' => '1-800-SYSTEM',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        // Add a dummy shipment so dashboards are populated immediately
        DB::table('shipments')->truncate();
        DB::table('shipments')->insert([
            'tracking_code' => 'TRK-99021',
            'sender_id' => 1,
            'branch_id' => 1,
            'weight' => 12.5,
            'cost' => 150.00,
            'current_status' => 'Customs',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }
}
