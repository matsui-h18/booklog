<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('comments')->insert([
            'id' => 1,
            'user_id' => 1,
            'content' => 'とても参考になりました！',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('comments')->insert([
            'id' => 2,
            'user_id' => 2,
            'content' => '面白い記事ですね。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('comments')->insert([
            'id' => 3,
            'user_id' => 1,
            'content' => 'また読みたいです。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
