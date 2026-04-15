<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Notice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $notice = Notice::query()->orderBy('date', 'desc')->paginate(6);
        return view('main', ['notice' => $notice]);
    }

    public function introduce_page()
    {
        return view('introduce');
    }

    public function cart_page()
    {
        return view('cart');
    }

    public function all_page()
    {

        return view('all');
    }

    public function popular_page()
    {
        return view('popular');
    }

    public function notice_page()
    {
        return view('notice');
    }

    public function all_manage_page()
    {
        $good = Product::all();
        return view('manage');
    }

    public function member()
    {
        $user = User::all();
        return view('member', ['user' => $user]);
    }
}
