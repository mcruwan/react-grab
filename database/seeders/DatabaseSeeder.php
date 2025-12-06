<?php

namespace Database\Seeders;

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
        $this->call(UserSeeder::class);
        $this->call(OptionsSeeder::class);  // Seed all option tables from config
        $this->call(SubjectSubSpecializationSeeder::class);  // Seed subject sub-specializations
        $this->call(UniversitySeeder::class);
        $this->call(AcademicSeeder::class);  // Seed realistic academic profiles
    }
}
