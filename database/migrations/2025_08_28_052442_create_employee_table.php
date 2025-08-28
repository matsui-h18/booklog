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
        Schema::create('employee', function (Blueprint $table) {
            $table->bigInteger('id')->primary()->comment('社員ID（PK）');
            $table->string('name')->comment('社員名');
            $table->string('password')->comment('パスワード');
            $table->string('role')->comment('権限（general/accounting）');
            $table->timestamps();
            $table->softDeletes()->comment('論理削除');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee');
    }
};
