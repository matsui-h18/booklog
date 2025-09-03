<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id()->comment('書籍ID(PK)'); //書籍ID(PK)
            $table->string('isbn')->unique()->comment('国際標準図書番号');
            $table->string('title')->comment('書籍タイトル'); //書籍タイトル
            $table->string('author')->comment('著者'); //著者
            $table->string('publisher')->comment('出版社'); //出版社
            $table->timestamps(); //作成日・更新日
            $table->softDeletes()->comment('論理削除'); //論理削除
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
