<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Farisah',
                'lastname' => 'Zaina',
                'email' => 'farisahzaina@gmail.com',
                'age' => 25,
                'position_id' => 1
            ],
            [
                'firstname' => 'Chalisa',
                'lastname' => 'Nur Azizah',
                'email' => 'chalisanurazizah@gmail.com',
                'age' => 22,
                'position_id' => 2
            ],
            [
                'firstname' => 'Nurul',
                'lastname' => 'Widad',
                'email' => 'nurul.widad@gmail.com',
                'age' => 23,
                'position_id' => 3
            ],
        ]);

        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
