<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 
use Database\Seeders\SaleSeeder;
use Database\Seeders\StudentSeeder;
use Database\Seeders\CustomerSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

      $this->call([
        StudentSeeder::class,
      ]);
      $this->call([
        CustomerSeeder::class,
      ]);
      $this->call([
        SaleSeeder::class,
      ]);
  
    }
}
