<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     */
    public function run(): void {
        // Create a generic user
        // \App\Models\User::factory(1)->create();

        // Create an admin user
        \App\Models\User::factory()->create([
            'first_name' => 'admin',
            'last_name'  => 'admin',
            'email'      => 'admin@admin.com',
            'password'   => bcrypt('12345678'),
            'role'       => 'admin',
        ]);
    }

}
