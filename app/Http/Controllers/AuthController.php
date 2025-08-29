<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * ログイン画面の表示
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * ログイン認証
     */
    public function login(Request $request)
    {
        $employee = Employee::where('id', $request->input('id'))
            ->where('password', $request->input('password'))
            ->first();

            Log::debug('エラーが発生しました', ['employee' => $employee]);

        if ($employee) {
            Session::put('employee', $employee);
            return redirect('/home');
        } else {
            return redirect()->route('login')->withErrors(['ログインに失敗しました']);
        }
    }

    /**
     * ホーム画面
     */
    public function home()
    {
        if (!Session::has('employee')) {
            return redirect()->route('login');
        }

        $employee = Session::get('employee');
        return view('home', compact('employee'));
    }


    /**
     * ログアウト処理
     */
    public function logout()
    {
        Session::forget('employee');
        return redirect()->route('login');
    }
}

