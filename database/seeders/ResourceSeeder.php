<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $user = User::where('email', 'demo@driftlens.test')->first()
            ?? User::factory()->create([
                'name' => 'Demo User',
                'email' => 'demo@driftlens.test',
            ]);

        Resource::factory()->count(8)->for($user)->create();
        Resource::factory()->count(2)->stopped()->for($user)->create();
        Resource::factory()->terminated()->for($user)->create();
    }
}
