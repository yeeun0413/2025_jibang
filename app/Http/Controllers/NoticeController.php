<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function notice_create(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'title' => 'required',
            'date' => 'required',
        ],[
            'required' => '값을 모두 적어주세요'
        ]);

        Notice::create([
            'type' => $request->type,
            'title' => $request->title,
            'date' => $request->date,
        ]);

        return back()->with('msg', '공지사항이 등록되었습니다.');
    }

    public function notice_delete($id)
    {
        $goods = Notice::find($id);
        $goods->delete();

        return back()->with('msg', '공지사항이 삭제되었습니다.');
    }
}
