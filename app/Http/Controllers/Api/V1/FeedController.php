<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    public function index()
{
    // ดึงโพสต์ล่าสุด พร้อมข้อมูล User และข้อมูล Transaction (Eager Loading)
    $posts = Post::with(['user', 'transaction.category'])
                ->orderBy('created_at', 'desc')
                ->paginate(10); // แบ่งหน้าเพื่อไม่ให้ App โหลดหนักเกินไป

    return response()->json($posts);
}
}
