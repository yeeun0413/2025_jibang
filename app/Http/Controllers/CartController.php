<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function cart_data($id)
    {
        $find = Product::find($id);

        if (Cart::where('userid',auth()->user()->userid)->where('title', $find->title)->first())return back()->with('msg', '이미 장바구니에 있는 물건입니다.');

        Cart::create([
            'userid' => auth()->user()->userid,
            'photo' => $find->photo,
            'title' => $find->title,
            'price' => $find->price,
            'calcPrice' => $find->price,
        ]);

        return back()->with('msg', '장바구니에 담겼습니다.');
    }

    public function up($id)
    {
        $cart = Cart::find($id);
        $cart->count += 1;
        $cart->calcPrice = $cart->count * $cart->price;
        $cart->save();
        return back();
    }

    public function down($id)
    {
        $cart = Cart::find($id);
        if ($cart->count === '1') return back();
        $cart->count -= 1;
        $cart->calcPrice = $cart->count * $cart->price;
        $cart->save();
        return back();
    }
}
