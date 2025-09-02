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
            
            'employee_id' => 1,
            'book_id' => 1,
            'comment_text' => 'まだ57巻までしか読んでいないが、続きが気になる良い漫画。チャリンコ書くの上手い。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 1,
            'comment_text' => '自転車漕ぐのしんどそう。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 2,
            'comment_text' => 'バイブル。神。ただし1巻から15巻くらいまでは作画終わっている。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 3,
            'comment_text' => '続編を作って成功した稀にみる作品。バイブル。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]); DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 4,
            'comment_text' => '映画化したら絶対面白くなるが、R指定確実。',
            'rating' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 5,
            'comment_text' => '名前を言ってはいけないあの人が最終的にめっちゃ名前呼ばれる事になる。ダイアゴニョコチョーって噛む。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 6,
            'comment_text' => '男のロマン。明智の見方変わる。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 7,
            'comment_text' => 'アメフト自体は流行らなかったが、作品はものすごい流行った。読め。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 8,
            'comment_text' => '完結しているので、まとめて読んでしまうのがおすすめ。ナズナちゃんは正義。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 9,
            'comment_text' => '糟谷先生おすすめの作品',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 10,
            'comment_text' => '糟谷先生おすすめの作品その二。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 11,
            'comment_text' => 'もらいたばこのジーンと呼ばれたい人生だった。短めでサクッと読めて面白い。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 12,
            'comment_text' => '続編もあるが、この作品のみでいい。打ち切り漫画。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 13,
            'comment_text' => '若者が老紳士に恋をする話。舞台はイタリア。リストランテの話でサクッと読める面白い。読め。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 1,
            'book_id' => 14,
            'comment_text' => 'こんな青春を送りたかった。泣ける。読め。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]); DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 2,
            'comment_text' => '絵に抵抗があった。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 3,
            'comment_text' => '続編は絵が上手すぎて、別人かと思った。',
            'rating' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 1,
            'comment_text' => '長すぎる。',
            'rating' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 4,
            'comment_text' => 'この人の本はいつも狂気じみている。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 5,
            'comment_text' => 'また読みたいです。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 2,
            'book_id' => 8,
            'comment_text' => 'アニメから入りました。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 3,
            'book_id' => 8,
            'comment_text' => '夜の景色がきれい。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 3,
            'book_id' => 14,
            'comment_text' => '続きが気になる作品です。',
            'rating' => 5,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 3,
            'book_id' => 12,
            'comment_text' => '野球漫画多すぎ問題。',
            'rating' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('comments')->insert([
            
            'employee_id' => 3,
            'book_id' => 14,
            'comment_text' => '物語の着眼点がありきたりだが、引き込まれる。良き。',
            'rating' => 4,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
    }
}
