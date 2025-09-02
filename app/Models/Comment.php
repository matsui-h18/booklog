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
        'create_at',
        'update_at',
        'deleate_at',
    ];

    protected $dates = [
        'create_at',
        'update_at',
        'deleate_at',
    ];

    public $timestamps = false; // create_at, update_at を使っているので自動管理は無効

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
