<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class Sub_Seeder extends Seeder
{
    public function run(): void
    {
        Subscription::create([
            'type' => 'prime',
            'star_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonth(),
            'user_id' => User::factory()->create()->id,
        ]);

        Subscription::create([
            'type' => 'gold',
            'star_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonth(),
            'user_id' => User::factory()->create()->id,
        ]);

        Subscription::create([
            'type' => 'basic',
            'star_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonth(),
            'user_id' => User::factory()->create()->id,
        ]);
    }
}
