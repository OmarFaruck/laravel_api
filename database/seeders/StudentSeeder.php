<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Faker =Faker::create();
        foreach (range(1,10) as $vlaue) {
            DB::table('students')->insert([
                'name'=> $Faker->name(),
                'email'=> $Faker->email(),
                'address'=> $Faker->address(),
                'image'=> null,

            ]);
        }
    }
}
