<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('comments')->insert([
            'id' => 1,
            'employee_id' => 1,
            'book_id' => 1,
            'comment_text' => 'とても参考になりました！',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            'id' => 2,
            'employee_id' => 2,
            'book_id' => 1,
            'comment_text' => '面白い記事ですね。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            'id' => 3,
            'employee_id' => 1,
            'book_id' => 2,
            'comment_text' => 'また読みたいです。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
