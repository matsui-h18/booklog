<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Book;
use App\Models\Comment;

class DbController extends Controller
{
    public function home(Request $req)
    {
        $id=$req->id;
        $password=$req->password;
        $role=$req->role;

        if(!isset($id)||strlen($id)===0||!isset($password)||strlen($password)===0){
            return redirect('/');
        }

        if(Employee::find($id)->password===$password&&Employee::find($id)->role==="accounting"){
            return view('db.home');
        }else if(Employee::find($id)->password===$password&&Employee::find($id)->role==="general"){
            return view('db.home2');
        }else{
            return redirect('/');
        }
    }
    
    public function create(){
        return view('db.create');
    }
    
    public function store(Request $req){
        return view('db.store');
    }

    public function bookShow()
{
    $books = \App\Models\Book::all();
    return view('bookShow', compact('books'));
}

public function bookDetail($id)
{
    $book = \App\Models\Book::findOrFail($id);
    $comments = $book->comments()->orderBy('create_at', 'desc')->paginate(10);
    return view('bookDetail', compact('book', 'comments'));
}





}