<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // เพิ่มตัวนี้สำหรับคำนวณ Query

class ItemController extends Controller
{
    /**
     * ✨ ดูข้อมูลทั้งหมด
     */
    public function index()
    {
        return response()->json(Item::withCount('comments')->latest()->get());
    }

    /**
     * ✨ ฟังก์ชันใหม่: ดึงข้อมูล Leaderboard (กระดานคนดี)
     * ดึงรายชื่อคนที่นำของมาคืน (สถานะ RETURNED) มากที่สุด 10 อันดับแรก
     */
    public function leaderboard()
    {
        try {
            $leaders = Item::select('finder_name', DB::raw('count(*) as return_count'))
                ->where('status', 'RETURNED')
                ->whereNotNull('finder_name')
                ->groupBy('finder_name')
                ->orderBy('return_count', 'desc')
                ->limit(10)
                ->get();

            return response()->json($leaders);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }

    /**
     * เพิ่มข้อมูลใหม่
     */
    public function store(Request $request)
    {
        $item = Item::create($request->all());
        
        return response()->json([
            'message' => 'บันทึกข้อมูลสำเร็จ!',
            'data' => $item
        ], 201);
    }

    /**
     * ดูข้อมูลรายชิ้น 
     */
    public function show($id)
    {
        $item = Item::with('comments')->find($id);

        if (!$item) {
            return response()->json(['message' => 'ไม่พบข้อมูล'], 404);
        }

        return response()->json($item);
    }

    /**
     * แก้ไขข้อมูล
     */
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->update($request->all());
        
        return response()->json([
            'message' => 'แก้ไขสำเร็จ!', 
            'data' => $item
        ]);
    }

    /**
     * ลบข้อมูล
     */
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        
        return response()->json(['message' => 'ลบข้อมูลสำเร็จ!']);
    }

    /**
     * ปิดเคส (หาของเจอแล้ว / คืนของแล้ว)
     */
    public function resolve($id)
    {
        try {
            $item = Item::find($id); 
            
            if (!$item) {
                return response()->json(['message' => 'ไม่พบข้อมูลสิ่งของนี้'], 404);
            }

            $item->status = 'RETURNED';
            $item->save();

            return response()->json([
                'message' => 'ปิดเคสสำเร็จ!',
                'data' => $item
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }

    /**
     * ✨ ดึงข้อมูลโพสต์ของ User คนนั้น (ใช้ในหน้า Profile)
     */
    public function getUserItems($email)
    {
        try {
            // ค้นหาในตาราง items โดยเช็คว่าคอลัมน์ contact_email ตรงกับที่ส่งมา
            // ⚠️ หมายเหตุ: ตรวจสอบให้แน่ใจว่าในตารางของคุณใช้ชื่อคอลัมน์ 'contact_email' จริงๆ
            $items = Item::where('contact_email', $email)
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json($items, 200);
            
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }
}