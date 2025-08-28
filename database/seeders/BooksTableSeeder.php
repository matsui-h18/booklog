<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            'id'=>1,
            'title'=>'生殖記',
            'author'=>'朝井リョウ',
            'publisher'=>'小学館',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
            'id'=>2,
            'title'=>'ここはすべての夜明けまえ',
            'author'=>'間宮 改衣',
            'publisher'=>'早川書房',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
            'id'=>3,
            'title'=>'小説',
            'author'=>'野崎 まど',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}
