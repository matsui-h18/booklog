<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            'id'=>1,
            'name'=>'中墳',
            'password'=>'user12pass',
            'role'=>'accounting',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);

        DB::table('employees')->insert([
            'id'=>2,
            'name'=>'やまだ',
            'password'=>'user1pass',
            'role'=>'general',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);

        DB::table('employees')->insert([
            'id'=>3,
            'name'=>'田中',
            'password'=>'user2pass',
            'role'=>'accounting',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}
