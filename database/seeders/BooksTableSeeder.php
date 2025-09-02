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
            
            'title'=>'弱虫ペダル',
            'author'=>'渡辺航',
            'publisher'=>'秋田書店',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
            
            'title'=>'CROWS',
            'author'=>'高橋ヒロシ',
            'publisher'=>'秋田書店',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
           
            'title'=>'WORST',
            'author'=>'高橋ヒロシ',
            'publisher'=>'秋田書店',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'人間標本',
            'author'=>'湊かなえ',
            'publisher'=>'KADOKAWA',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ハリーポッターと賢者の石',
            'author'=>'J.K.ローリング',
            'publisher'=>'静山社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'信長を殺した男～本能寺の変 431年目の真実～',
            'author'=>'藤堂裕',
            'publisher'=>'秋田書店',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'アイシールド21',
            'author'=>'稲垣理一郎',
            'publisher'=>'集英社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'よふかしのうた',
            'author'=>'コトヤマ',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'波よ聞いてくれ',
            'author'=>'沙村広明',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'君のいる町',
            'author'=>'瀬尾公治',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ACCA13区監察課',
            'author'=>'オノ・ナツメ',
            'publisher'=>'スクウェア・エニックス',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ダイヤのA',
            'author'=>'寺嶋裕二',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'リストランテ・パラディーゾ',
            'author'=>'オノ・ナツメ',
            'publisher'=>'エンターブレイン',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'薫る花は凛と咲く',
            'author'=>'三香見サカ',
            'publisher'=>'講談社',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}
