# 💰 Sonancial (Social + Financial)

**Sonancial** เป็นแพลตฟอร์มโซเชียลเน็ตเวิร์กที่เน้นด้านการจัดการการเงินส่วนบุคคล (Personal Finance) ออกแบบมาเพื่อให้การบันทึกรายรับ-รายจ่ายไม่น่าเบื่ออีกต่อไป โดยผู้ใช้สามารถแชร์กิจกรรมทางการเงินและมีปฏิสัมพันธ์กับเพื่อนในระบบได้

---

## 🚀 จุดเด่นของโปรเจกต์ (Features)
* **API-First Architecture:** พัฒนาด้วย Laravel API เพื่อรองรับการใช้งานผ่าน Web Browser และ Mobile App (Android/iOS)
* **Finance Dashboard:** ระบบบันทึกรายรับ-รายจ่าย พร้อมสรุปผลยอดคงเหลือ
* **Social Integration:** สามารถเลือกแชร์ธุรกรรมทางการเงินลงหน้า Social Feed ได้ทันทีที่บันทึก
* **Interactive Feed:** ระบบหน้าฟีดรวมโพสต์จากเพื่อนๆ รองรับการกด Like และ Comment

---

## 🛠 Tech Stack
* **Backend:** Laravel 11.x (PHP 8.2+)
* **Database:** MySQL
* **Authentication:** Laravel Sanctum (Token-based)
* **API Testing:** Thunder Client (VS Code Extension)
* **Future Frontend:** Flutter (Mobile) & Next.js (Web)

---

## 📂 โครงสร้างฐานข้อมูลที่สำคัญ (Database Schema)
* `users`: เก็บข้อมูลสมาชิกและระบบ Authentication
* `categories`: หมวดหมู่รายรับ-รายจ่าย (เช่น อาหาร, การเดินทาง, เงินเดือน)
* `transactions`: ข้อมูลการเงินรายบุคคล
* `posts`: ข้อมูลการโพสต์ลง Social Feed (เชื่อมโยงกับธุรกรรมการเงิน)

---

## 🚦 เริ่มต้นใช้งาน (Getting Started)

1.  **Clone โปรเจกต์:**
    ```bash
    git clone [https://github.com/your-username/sonancial.git](https://github.com/your-username/sonancial.git)
    cd sonancial
    ```

2.  **ติดตั้ง Dependencies:**
    ```bash
    composer install
    ```

3.  **ตั้งค่า Environment:**
    * Copy `.env.example` เป็น `.env`
    * ตั้งค่า `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` ให้ตรงกับเครื่องคุณ

4.  **สร้าง Key และ Migrate ฐานข้อมูล:**
    ```bash
    php artisan key:generate
    php artisan migrate
    ```

5.  **รัน Server:**
    ```bash
    php artisan serve
    ```

---

## 📡 API Endpoints (ตัวอย่าง)
* `POST /api/login` - เข้าสู่ระบบเพื่อรับ Token
* `POST /api/transactions` - บันทึกรายจ่าย (รองรับ flag `share_to_feed`)
* `GET /api/feed` - ดึงข้อมูลโพสต์ล่าสุดในระบบ

---

## 📝 บันทึกการพัฒนา (Dev Log)
* **Feb 2026:** เริ่มต้นวางโครงสร้างฐานข้อมูลใหม่ และสร้าง API ชุดแรกสำเร็จ (Transaction & Feed)
