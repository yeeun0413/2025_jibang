<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'userid' => 'required',
            'pw' => 'required',
            'name' => 'required',
            'email' => 'required',
        ], [
            'required' => '모든 값 입력해주세요'
        ]);

        $salt = Str::random(32);
        $pw = hash('sha256', $salt.$request->pw);

        User::create([
            'userid' => $request->userid,
            'pw' => $pw,
            'name' => $request->name,
            'email' => $request->email,
            'salt' => $salt,
        ]);

        return back()->with('msg', '회원가입되었습니다.');
    }

    public function login(Request $request){
        $request->validate([
            'userid' => 'required',
            'pw' => 'required',
        ], [
            'required' => '모든 값 입력해주세요'
        ]);

        $user = User::query()->where('userid',$request->userid)->first();
        if (!$user) return back()->with('msg', '아이디가 틀립니다.');

        if ($user) {
            $pw = hash('sha256', $user->salt.$request->pw);

            if ($pw !== $user->pw) return back()->with('msg', '비번이 틀립니다.');
        }

        Auth::login($user);
        return back()->with('msg', '로그인 되었습니다.');
    }

    public function logout()
    {
        Auth::logout();
        return back()->with('msg', '로그아웃 되었습니다.');
    }
}
