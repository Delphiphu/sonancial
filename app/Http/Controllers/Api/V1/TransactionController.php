<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validation ข้อมูลที่ส่งมาจาก App
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric',
            'note' => 'nullable|string',
            'share_to_feed' => 'boolean' // รับค่าว่าต้องการแชร์ลง Social ไหม
        ]);

        // 2. ใช้ DB Transaction เพื่อความปลอดภัย (ถ้าพังต้องพังทั้งหมด)
        return DB::transaction(function () use ($request) {

            // บันทึกรายการเงิน
            // แก้ไขบรรทัดนี้: เปลี่ยนจาก $request->user()->transactions()->create(...) เป็น:
        $transaction = Transaction::create([
            'user_id' => 1, // บังคับใส่เป็น 1 ไปก่อน (เช็คในตาราง users ด้วยว่ามี ID 1 หรือยัง)
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'note' => $request->note,
            'transaction_date' => now(),
        ]);

        if ($request->share_to_feed) {
            Post::create([
                'user_id' => 1, // บังคับใส่เป็น 1 เช่นกัน
                'transaction_id' => $transaction->id,
                'content' => "เพิ่งจ่ายค่า " . $transaction->note . " ไปจำนวน " . number_format($transaction->amount) . " บาท",
                'privacy' => 'public'
            ]);
        }

        return response()->json([
            'message' => 'บันทึกสำเร็จ!',
            'data' => $transaction->load('category')
        ], 201);
        });
    }
}
