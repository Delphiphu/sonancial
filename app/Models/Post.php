<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'user_id',
        'transaction_id',
        'content',
        'privacy'
    ];

    // ใครเป็นคนโพสต์
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // โพสต์นี้เชื่อมกับรายการเงินไหน (Nullable)
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    // โพสต์นี้มีคนมาคอมเมนต์อะไรบ้าง
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
