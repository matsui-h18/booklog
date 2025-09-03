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
            
            'title'=>'弱虫ペダル(96)',
            'author'=>'渡辺航',
            'publisher'=>'秋田書店',
            'isbn'=>'9784253282680',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
            
            'title'=>'CROWS(1)',
            'author'=>'高橋ヒロシ',
            'publisher'=>'秋田書店',
            'isbn'=>'4253211410',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        DB::table('books')->insert([
           
            'title'=>'WORST(1)',
            'author'=>'高橋ヒロシ',
            'publisher'=>'秋田書店',
            'isbn'=>'9784253202176',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'人間標本',
            'author'=>'湊かなえ',
            'publisher'=>'KADOKAWA',
            'isbn'=>'9784041142233',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ハリーポッターと賢者の石',
            'author'=>'J.K.ローリング',
            'publisher'=>'静山社',
            'isbn'=>'9784863894600',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'信長を殺した男～本能寺の変 431年目の真実～',
            'author'=>'藤堂裕',
            'publisher'=>'秋田書店',
            'isbn'=>'9784253141918',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'アイシールド21(21)',
            'author'=>'稲垣理一郎',
            'publisher'=>'集英社',
            'isbn'=>'9784088742649',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'よふかしのうた',
            'author'=>'コトヤマ',
            'publisher'=>'講談社',
            'isbn'=>'9784091294920',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'波よ聞いてくれ',
            'author'=>'沙村広明',
            'publisher'=>'講談社',
            'isbn'=>'9784063880588',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'君のいる町(1)',
            'author'=>'瀬尾公治',
            'publisher'=>'講談社',
            'isbn'=>'9784063840292',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ACCA13区監察課(1)',
            'author'=>'オノ・ナツメ',
            'publisher'=>'スクウェア・エニックス',
            'isbn'=>'9784757541498',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'ダイヤのA act2(34)',
            'author'=>'寺嶋裕二',
            'publisher'=>'講談社',
            'isbn'=>'9784065312872',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'リストランテ・パラディーゾ',
            'author'=>'オノ・ナツメ',
            'publisher'=>'エンターブレイン',
            'isbn'=>'9784778320140',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
         DB::table('books')->insert([
            
            'title'=>'薫る花は凛と咲く(2)',
            'author'=>'三香見サカ',
            'publisher'=>'講談社',
            'isbn'=>'9784065278512',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}
