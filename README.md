# ระบบการศึกษาออนไลน์ (Modern Education System)
## Version 2.0 - Redesigned

---

## 🎨 การเปลี่ยนแปลงหลัก

### ดีไซน์ใหม่ทั้งหมด
- ✨ UI/UX ทันสมัย สีสันสดใส
- 📱 Responsive Design รองรับทุกหน้าจอ
- 🎯 Typography ใหม่ด้วย Inter Font
- 🌈 Color Palette ใหม่:
  - Primary: #1e3a8a (Deep Blue)
  - Secondary: #10b981 (Emerald Green) 
  - Accent: #f59e0b (Amber)

### ไฟล์ที่อัพเดท
1. **login.php** - หน้าเข้าสู่ระบบแบบใหม่
2. **register.php** - หน้าสมัครสมาชิกดีไซน์ใหม่
3. **admin_menu.php** - Dashboard หลักแบบ Modern
4. **admin_subjects.php** - หน้าจัดการรายวิชาใหม่
5. **assets/css/modern-style.css** - CSS ไฟล์หลัก

---

## 🚀 การติดตั้งและใช้งาน

### ข้อกำหนด
- PHP 7.0 ขึ้นไป
- MySQL/MariaDB
- Web Server (Apache/Nginx)

### ขั้นตอนการติดตั้ง

1. **แตกไฟล์**
   ```bash
   unzip ed_system.zip
   ```

2. **ตั้งค่าฐานข้อมูล**
   - สร้างฐานข้อมูลใหม่:
   ```sql
   CREATE DATABASE ed_system;
   ```
   - Import ไฟล์ SQL:
   ```bash
   mysql -u root -p ed_system < ed_db.sql
   ```

3. **แก้ไข config.php**
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "your_password";
   $dbname = "ed_system";
   ```

4. **เข้าใช้งาน**
   - เปิดเว็บเบราว์เซอร์ไปที่: `http://localhost/ed_system/`

---

## 👥 บัญชีทดสอบ

### ครู (Teacher)
- Email: `teacher@test.com`
- Password: `123456`
- สิทธิ์: สร้างรายวิชา, ออกข้อสอบ, ตรวจงาน, ให้คะแนน

### นักเรียน (Student)
- Email: `student@test.com`
- Password: `123456`
- สิทธิ์: ดูรายวิชา, ทำข้อสอบ, ส่งงาน, ดูคะแนน

---

## 📋 ฟีเจอร์หลัก

### สำหรับครู 👨‍🏫
- ✅ สร้างและจัดการรายวิชา
- ✅ ออกข้อสอบและมอบหมายการบ้าน
- ✅ ตรวจงานและให้คะแนน
- ✅ บันทึกเกรดและประเมินผล
- ✅ ดูรายงานและส่งออกข้อมูล

### สำหรับนักเรียน 👨‍🎓
- ✅ ดูรายวิชาที่เปิดสอน
- ✅ ดูข้อสอบและส่งการบ้าน
- ✅ ตรวจสอบผลคะแนน
- ✅ ดูประวัติการเรียน

---

## 🎨 โครงสร้างไฟล์

```
ed_system/
├── assets/
│   └── css/
│       └── modern-style.css      # CSS หลัก
├── uploads/                       # โฟลเดอร์เก็บไฟล์
├── config.php                     # ตั้งค่าฐานข้อมูล
├── login.php                      # หน้าเข้าสู่ระบบ
├── register.php                   # หน้าสมัครสมาชิก
├── admin_menu.php                 # หน้า Dashboard หลัก
├── admin_subjects.php             # จัดการรายวิชา
├── create_assignment.php          # สร้างข้อสอบ/การบ้าน
├── check_submissions.php          # ตรวจงานนักเรียน
├── enter_grade.php                # บันทึกเกรด
├── submit_work.php                # ส่งงาน (นักเรียน)
├── export_report.php              # รายงาน
├── logout.php                     # ออกจากระบบ
└── ed_db.sql                      # ไฟล์ฐานข้อมูล
```

---

## 🔧 การปรับแต่ง

### เปลี่ยนสี Theme
แก้ไขในไฟล์ `assets/css/modern-style.css`:

```css
:root {
    --primary-color: #1e3a8a;     /* สีหลัก */
    --secondary-color: #10b981;   /* สีรอง */
    --accent-color: #f59e0b;      /* สีเน้น */
}
```

### เพิ่ม Logo
เพิ่ม Logo ในไฟล์ที่มี navbar:
```php
<div class="navbar-brand">
    <img src="assets/img/logo.png" alt="Logo" style="height: 40px;">
    ระบบการศึกษา
</div>
```

---

## 🐛 การแก้ไขปัญหา

### ปัญหา: ไม่สามารถเข้าสู่ระบบได้
- ตรวจสอบการตั้งค่า `config.php`
- ตรวจสอบว่า import database สำเร็จ
- ลองสร้างผู้ใช้ใหม่ผ่านหน้า register

### ปัญหา: CSS ไม่โหลด
- ตรวจสอบ path ของ CSS:
  ```html
  <link rel="stylesheet" href="assets/css/modern-style.css">
  ```
- เช็ค permissions ของโฟลเดอร์ assets

### ปัญหา: Upload ไฟล์ไม่ได้
- ตรวจสอบ permissions ของโฟลเดอร์ uploads:
  ```bash
  chmod 755 uploads
  ```

---

## 📝 License

ระบบนี้สร้างขึ้นเพื่อการศึกษา สามารถนำไปใช้และพัฒนาต่อได้ฟรี

---

## 📞 ติดต่อและสนับสนุน

หากพบปัญหาหรือต้องการความช่วยเหลือ:
- 📧 Email: support@education-system.com
- 🌐 Website: https://education-system.com
- 📱 Line: @education-system

---

## 🎯 การอัพเดทในอนาคต

- [ ] ระบบแจ้งเตือน (Notifications)
- [ ] Chat แบบ Real-time
- [ ] ระบบตารางสอน (Timetable)
- [ ] Mobile App
- [ ] ระบบวิดีโอออนไลน์
- [ ] AI สำหรับตรวจข้อสอบอัตโนมัติ

---

**Version:** 2.0  
**Last Updated:** February 2024  
**Designed by:** Claude AI Assistant

---

## 🌟 ขอบคุณที่ใช้งาน!

หากชอบระบบนี้ อย่าลืม ⭐ Star และแชร์ต่อเพื่อนๆ ของคุณ!
