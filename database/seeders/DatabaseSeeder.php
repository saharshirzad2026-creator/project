<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Subjects;
use App\Models\Students;
use App\Models\Teachers;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(100)->create();
        // Teachers::factory(10)->create();
        // Classes::factory(4)->create();
        // Students::factory(90)->create();
        // Subjects::factory(6)->create();
        Grade::factory(90)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
