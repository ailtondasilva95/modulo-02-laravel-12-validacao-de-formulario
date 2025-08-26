<?php

namespace Database\Seeders;

use App\Enums\GenderEnum;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(30)->create();

        User::factory()->create([
            'name' => 'Ailton da Silva',
            'gender' => GenderEnum::MALE,
            'email' => 'ailton@gmail.com',
        ]);
    }
}
