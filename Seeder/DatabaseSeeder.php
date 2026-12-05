<?php

namespace Database\Seeders;

// use App\Models\contact;
// use App\Models\User;
use App\Models\student;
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
        student::factory(100)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
}
//     public function run(): void
//     {
//         User::contactFactory(10)->create();
//         user::contactFactory()->create()([
//             'name' => 'Test User',
//             'email' => 'test@example.com',
//         ]);
//     }
}