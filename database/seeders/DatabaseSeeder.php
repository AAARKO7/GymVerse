<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Trainer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Run the PackageSeeder to seed gym packages
        $this->call(PackageSeeder::class);

        // 2. Clear existing users and trainers
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Trainer::truncate();
        Schema::enableForeignKeyConstraints();

        // 3. Create default Administrator account
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'phone' => '01711223344',
            'password' => 'admin123', // Automatically hashed by the User model password cast
            'isAdmin' => true,
            'age' => 30,
            'gender' => 'Male',
            'height' => 178,
            'weight' => 75.5,
        ]);

        // 4. Create default Member account
        User::create([
            'name' => 'John',
            'email' => 'john@gmail.com',
            'phone' => '01811223344',
            'password' => 'member123',
            'isAdmin' => false,
            'age' => 25,
            'gender' => 'Male',
            'height' => 175,
            'weight' => 70.0,
        ]);

        // 5. Seed default Trainers
        Trainer::create([
            'name' => 'Kabir',
            'description' => 'Dedicated to athletic strength, power building, and custom coaching.',
            'image_url' => '/site/img/kabir.jpg',
        ]);
        Trainer::create([
            'name' => 'David',
            'description' => 'Expert in active mobility training, posture, and core recovery.',
            'image_url' => '/site/img/david.jpg',
        ]);
        Trainer::create([
            'name' => 'Razin',
            'description' => 'Passionate about high-intensity interval training and stamina build.',
            'image_url' => '/site/img/charlie.jpg',
        ]);
        Trainer::create([
            'name' => 'Riya',
            'description' => 'Specializes in Vinyasa flow, mindful yoga, and mental focus.',
            'image_url' => '/site/img/Riya.jpg',
        ]);
    }
}
