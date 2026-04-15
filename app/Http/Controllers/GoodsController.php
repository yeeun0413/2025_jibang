<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class GoodsController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'photo' => 'required',
            'title' => 'required',
            'price' => 'required',
            'deli' => 'required',
        ],[
            'required' => '값을 모두 적어주세요'
        ]);

        Product::create([
            'category' => $request->category,
            'photo' => $request->photo,
            'title' => $request->title,
            'price' => $request->price,
            'discount' => $request->discount,
            'delivery' => $request->deli,
        ]);

        return back()->with('msg', '상품이 등록되었습니다.');
    }

    public function modify_page($id)
    {
        $goods= Product::find($id);
        return view('modify.goods', ['goods'=>$goods]);
    }

    public function modify(Request $request, $id)
    {
        $goods = Product::find($id);

        $goods->update([
            'category' => $request->category,
            'title' => $request->title,
            'price' => $request->price,
            'discount' => $request->discount,
            'delivery' => $request->deli
        ]);

        return redirect()->route('all.manage.page')->with('msg', '상품을 수정하였습니다.');
    }

    public function delete($id)
    {
        $goods = Product::find($id);
        $goods->delete();

        return back()->with('msg', '상품이 삭제되었습니다.');
    }
}
