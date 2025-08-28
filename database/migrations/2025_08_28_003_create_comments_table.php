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
        Schema::create('comments', function (Blueprint $table) {
            $table->id()->comment('コメントID');
            
            $table->unsignedBigInteger('book_id')->comment('書籍ID');
            $table->unsignedBigInteger('employee_id')->comment('社員ID');
            
            $table->string('comment_text', 1000)->comment('コメント本文');
            $table->tinyInteger('rating')->default(0)->comment('おすすめ度（0〜5）');
            $table->dateTime('create_at')->comment('登録日時');
            $table->dateTime('update_at')->comment('更新日時');
            $table->dateTime('deleate_at')->comment('論理削除');
            
            // 外部キー制約を明示的に追加
            $table->foreign('book_id')->references('id')->on('books');
            $table->foreign('employee_id')->references('id')->on('employees');       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
