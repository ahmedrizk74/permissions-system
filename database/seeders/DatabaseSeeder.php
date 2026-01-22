<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\profile;
use App\Models\Subscription;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        User::factory()->count(10)->create();
        Subscription::factory()->count(10)->create();
        Product::factory()->count(10)->create();
        profile::factory()->count(10)->create();

        
        $this->call([
            RoleSeeder::class,
            // Sub_Seeder::class,
        ]);
    }
}
