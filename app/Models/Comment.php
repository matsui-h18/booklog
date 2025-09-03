<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $table = 'comments';

    protected $fillable = [
        'book_id',
        'employee_id',
        'comment_text',
        'rating',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Laravelのタイムスタンプ管理を有効にする（created_at, updated_at）
    public $timestamps = true;

    /**
     * 書籍とのリレーション
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * 社員とのリレーション
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
