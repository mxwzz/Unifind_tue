<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    /**
     * ฟังก์ชันสำหรับบันทึกคอมเมนต์ใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'message' => 'required|string',
        ]);

        $comment = Comment::create([
            'item_id' => $request->item_id,
            'message' => $request->message,
            'author_name' => 'เพื่อนนิรนาม', 
        ]);

        return response()->json($comment, 201);
    }

    /**
     * ✨ ฟังก์ชันสำหรับแก้ไขคอมเมนต์ (เพิ่มใหม่)
     */
    public function update(Request $request, $id)
    {
        // 1. ตรวจสอบข้อมูลที่ส่งมา
        $request->validate([
            'message' => 'required|string',
        ]);

        // 2. ค้นหาคอมเมนต์และอัปเดต
        $comment = Comment::findOrFail($id);
        $comment->update([
            'message' => $request->message
        ]);

        // 3. ส่งข้อมูลที่อัปเดตแล้วกลับไป
        return response()->json($comment);
    }

    /**
     * ✨ ฟังก์ชันสำหรับลบคอมเมนต์ (เพิ่มใหม่)
     */
    public function destroy($id)
    {
        // ค้นหาและลบข้อมูล
        $comment = Comment::findOrFail($id);
        $comment->delete();

        // ส่งข้อความยืนยันการลบ
        return response()->json(['message' => 'ลบข้อความสำเร็จ']);
    }
}