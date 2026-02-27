<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // นำเข้า HasMany

class Item extends Model
{
    // บอก Laravel ว่าฟิลด์พวกนี้อนุญาตให้เขียนข้อมูลลงไปได้
    protected $fillable = [
        'title', 'description', 'type', 'category', 'location_name', 
        'incident_date', 'contact_name', 'contact_phone', 'contact_email', 
        'image_url', 'reward', 'status', 'color', 'brand', 'user_id'
    ];

    /**
     * ✨ ส่วนที่เพิ่มเข้ามา: เชื่อมโยงกับ Model Comment
     */
    public function comments(): HasMany
    {
        // บ่งบอกว่า Item หนึ่งชิ้น มีได้หลาย Comment
        return $this->hasMany(Comment::class);
    }
}