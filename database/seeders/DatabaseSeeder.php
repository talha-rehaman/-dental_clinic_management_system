<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Surgery;
use App\Models\TaskTemplate;
use App\Models\StockItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin/Manager User
        User::create([
            'name' => 'Anna Adame (Manager)',
            'email' => 'admin@effinic.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Nurses
        User::create(['name' => 'Sarah (Nurse)', 'email' => 'sarah@effinic.com', 'password' => Hash::make('password'), 'role' => 'nurse']);
        User::create(['name' => 'John (Nurse)', 'email' => 'john@effinic.com', 'password' => Hash::make('password'), 'role' => 'nurse']);

        // Receptionist
        User::create(['name' => 'Emma (Receptionist)', 'email' => 'emma@effinic.com', 'password' => Hash::make('password'), 'role' => 'receptionist']);

        // Surgeries
        for ($i = 1; $i <= 5; $i++) {
            Surgery::create(['name' => "Surgery $i"]);
        }

        // Task Templates
        TaskTemplate::create(['title' => 'Turn on compressor', 'time_due' => '08:30:00', 'role_responsible' => 'nurse', 'is_mandatory' => true]);
        TaskTemplate::create(['title' => 'Flush waterlines', 'time_due' => '08:35:00', 'role_responsible' => 'nurse', 'is_mandatory' => true]);
        TaskTemplate::create(['title' => 'Run Decon cycle', 'time_due' => '12:30:00', 'role_responsible' => 'nurse', 'is_mandatory' => true]);
        TaskTemplate::create(['title' => 'Check daily appointments', 'time_due' => '08:00:00', 'role_responsible' => 'receptionist', 'is_mandatory' => true]);

        // Stock Items
        StockItem::create(['name' => 'Gloves (Box of 100)', 'par_level' => 40, 'current_quantity' => 45]);
        StockItem::create(['name' => 'Face Masks', 'par_level' => 100, 'current_quantity' => 110]);
        StockItem::create(['name' => 'LA Cartridges', 'par_level' => 20, 'current_quantity' => 8]); // low stock example
        StockItem::create(['name' => 'Sharps Bin Large', 'par_level' => 5, 'current_quantity' => 2]); // low stock example
    }
}
