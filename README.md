# HỆ THỐNG GỢI Ý ĐỀ TÀI TỐT NGHIỆP BẰNG AI (LARAVEL 11 + GEMINI AI)

Hệ thống phân tích hồ sơ sinh viên dựa trên kỹ năng, sở thích, điểm học tập, các môn học thế mạnh, công nghệ đã biết, định hướng nghề nghiệp và mức độ khó mong muốn để sử dụng AI đề xuất TOP 5 đề tài tốt nghiệp phù hợp nhất.

---

## 🛠 1. YÊU CẦU CẤU HÌNH HỆ THỐNG
* **PHP:** >= 8.2
* **Framework:** Laravel 11.x
* **Database:** MySQL 8.0+
* **Web Server:** Apache (thông qua XAMPP hoặc Laragon)
* **Package Manager:** Composer >= 2.x
* **AI API:** Google Gemini API Key

---

## 🚀 2. HƯỚNG DẪN CÀI ĐẶT & CHẠY PROJECT TỪ ĐẦU (STEP-BY-STEP)

### Bước 1: Chuẩn bị Môi trường
1. Tải và cài đặt **Laragon** (khuyên dùng) hoặc **XAMPP** hỗ trợ PHP 8.2+.
2. Bật dịch vụ **Apache** và **MySQL**.

### Bước 2: Tạo Cơ sở dữ liệu MySQL
Mở **phpMyAdmin** (http://localhost/phpmyadmin) hoặc HeidiSQL trong Laragon và tạo database mới:
```sql
CREATE DATABASE graduation_topic_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 3: Cấu hình File `.env`
Sao chép file `.env.example` thành `.env`:
```bash
cp .env.example .env
```
Cập nhật thông tin kết nối cơ sở dữ liệu và **GEMINI_API_KEY** trong file `.env`:
```env
APP_NAME="Graduation Topic AI"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=graduation_topic_ai
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=your_google_gemini_api_key_here
```

### Bước 4: Cài đặt Dependencies & Khởi tạo Key
Mở terminal tại thư mục project và chạy:
```bash
composer install
php artisan key:generate
```

### Bước 5: Chạy Migration & Seeder Dữ liệu Mẫu
Khởi tạo bảng và chèn dữ liệu mẫu thực tế (1 Admin, 1 Lecturer, 10 Sinh viên, 15 Môn học, 20 Kỹ năng, 15 Công nghệ, 30 Đề tài CNTT):
```bash
php artisan migrate --seed
```

### Bước 6: Khởi chạy Server Development
```bash
php artisan serve
```
Mở trình duyệt truy cập: **http://127.0.0.1:8000**

---

## 🔑 3. TÀI KHOẢN DÙNG THỬ MẶC ĐỊNH (SEEDER)

| Role | Email | Password | Ghi chú |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` | Quản trị toàn bộ hệ thống |
| **Lecturer** | `lecturer@gmail.com` | `password` | Giảng viên hướng dẫn |
| **Student** | `student1@gmail.com` | `password` | Sinh viên An (Định hướng AI/Data) |
| **Student** | `student2@gmail.com` | `password` | Sinh viên Mai (Định hướng Web Fullstack) |

---

## 🤖 4. CÔNG THỨC THUẬT TOÁN MATCHING & GEMINI AI
Hệ thống tính **Matching Score (0 - 100)** dựa trên trọng số chuẩn:
```text
Matching Score = (Skill Score * 0.30) + 
                 (Interest Score * 0.20) + 
                 (Academic Score * 0.20) + 
                 (Career Score * 0.15) + 
                 (Technology Score * 0.10) + 
                 (Difficulty Score * 0.05)
```
* **Xử lý sự cố Gemini:** Nếu Gemini API gặp sự cố hoặc vượt giới hạn lượt gọi, hệ thống tự động sử dụng Fallback Engine để trả về TOP 5 đề tài khớp nhất theo điểm số thuật toán mà không gây lỗi HTTP 500.

---

## 📡 5. API ENDPOINTS (DÀNH CHO INTEGRATION)

### Request: Gợi ý đề tài AI
`POST /api/recommend`
**Header:** `Content-Type: application/json`

**Body:**
```json
{
  "student_id": 1
}
```

**Response mẫu (200 OK):**
```json
{
  "success": true,
  "student": {
    "id": 1,
    "name": "Nguyễn Văn An",
    "gpa": 3.42,
    "major": "Khoa học dữ liệu & Trí tuệ nhân tạo"
  },
  "recommendations": [
    {
      "rank": 1,
      "project_id": 1,
      "project_name": "Hệ thống nhận diện khuôn mặt và cảnh báo an ninh bằng AI",
      "matching_score": 92.50,
      "score_breakdown": {
        "skill_score": 95,
        "interest_score": 100,
        "academic_score": 90,
        "career_score": 100,
        "technology_score": 90,
        "difficulty_score": 80
      },
      "difficulty": "medium",
      "matched_skills": ["Python", "OpenCV"],
      "missing_skills": ["Deep Learning", "YOLO"],
      "related_subjects": ["Xử lý ảnh số", "Học máy"],
      "recommended_technologies": ["Python", "PyTorch", "FastAPI"],
      "reason": "Sinh viên có điểm Xử lý ảnh cao (3.8) và kỹ năng Python tốt, định hướng AI Engineer rất phù hợp đề tài.",
      "learning_path": [
        "1. Ôn tập kiến thức Deep Learning cơ bản",
        "2. Tìm hiểu và cài đặt mô hình YOLO",
        "3. Xây dựng pipeline xử lý dữ liệu video",
        "4. Tích hợp giao diện cảnh báo và đánh giá độ chính xác"
      ]
    }
  ],
  "overall_advice": "Sinh viên có nền tảng rất vững về AI. Nên tập trung bổ sung các kỹ năng triển khai mô hình thực tế."
}
```

---

## 📂 6. CẤU TRÚC DỰ ÁN LARAVEL MVC
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── StudentController.php
│   │   ├── LecturerController.php
│   │   ├── AdminController.php
│   │   ├── RecommendationController.php
│   │   └── Api/
│   │       └── RecommendationController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Student.php
│   ├── Lecturer.php
│   ├── Subject.php
│   ├── StudentSubject.php
│   ├── Skill.php
│   ├── StudentSkill.php
│   ├── Interest.php
│   ├── StudentInterest.php
│   ├── Technology.php
│   ├── StudentTechnology.php
│   ├── CareerGoal.php
│   ├── Project.php
│   ├── ProjectSkill.php
│   ├── ProjectSubject.php
│   ├── ProjectTechnology.php
│   ├── ProjectCareerField.php
│   ├── Favorite.php
│   ├── Registration.php
│   └── RecommendationHistory.php
└── Services/
    ├── RecommendationService.php
    └── GeminiService.php
```
