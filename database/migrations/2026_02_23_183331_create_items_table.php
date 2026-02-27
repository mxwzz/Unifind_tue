<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // 1. ชื่อหัวข้อ
            
            // ✨ แก้ไขบรรทัดนี้: เติม ->nullable() เพื่อให้ระบบยอมรับค่าว่างได้
            $table->text('description')->nullable(); 

            $table->string('type');             // 3. ประเภท (หาย/เจอ)
            $table->string('category');         // 4. หมวดหมู่
            $table->string('location_name');    // 5. สถานที่
            $table->dateTime('incident_date');  // 6. วันเวลาที่เกิดเหตุ
            $table->string('contact_name');     // 7. ชื่อผู้ติดต่อ
            $table->string('contact_phone');    // 8. เบอร์โทร
            $table->string('contact_email');    // 9. อีเมล
            $table->string('image_url')->nullable(); // 10. รูปภาพ (เผื่อไม่มี)
            $table->decimal('reward', 10, 2)->default(0); // 11. เงินรางวัล
            $table->string('status')->default('pending'); // 12. สถานะ
            $table->string('color')->nullable(); // 13. สี
            $table->string('brand')->nullable(); // 14. ยี่ห้อ
            $table->string('user_id');          // 15. ID ผู้ใช้จาก NextAuth
            $table->timestamps();               // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};