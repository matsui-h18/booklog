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
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('comments')->insert([
            'id' => 2,
            'user_id' => 2,
            'content' => '面白い記事ですね。',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('comments')->insert([
            'id' => 3,
            'user_id' => 1,
            'content' => 'また読みたいです。',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
