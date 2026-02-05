<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    // กำหนดฟิลด์ที่อนุญาตให้บันทึกข้อมูลได้ (Mass Assignment)
    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'note',
        'transaction_date'
    ];

    // เชื่อมกลับไปหา User (เจ้าของรายการเงิน)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // เชื่อมไปหา Category (หมวดหมู่ เช่น อาหาร, การเดินทาง)
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // เชื่อมไปหา Post (รายการเงินนี้อาจจะถูกเอาไปโพสต์ลงโซเชียล)
    public function post(): HasOne
    {
        return $this->hasOne(Post::class);
    }
}
