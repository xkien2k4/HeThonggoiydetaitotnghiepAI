# 🚀 HƯỚNG DẪN CÀI ĐẶT, CHẠY SOURCE CODE VÀ GẮN API GEMINI

Hệ thống **Gợi ý Đề tài Tốt nghiệp AI** — Khoa Công nghệ Thông tin (Trường Đại học Hải Phòng) được xây dựng trên nền tảng **React 18 + Vite + Tailwind CSS** và backend **Node.js Express + Google GenAI SDK (Gemini)**.

---

## 📌 BƯỚC 1: LẤY API KEY CỦA GOOGLE GEMINI (MIỄN PHÍ)

1. Truy cập vào trang quản lý API của Google: 👉 **[https://aistudio.google.com/](https://aistudio.google.com/)**
2. Đăng nhập bằng tài khoản Google (Gmail) của bạn.
3. Nhấp vào nút **"Get API key"** (ở menu bên trái) hoặc truy cập trực tiếp: [https://aistudio.google.com/apikey](https://aistudio.google.com/apikey)
4. Nhấn **"Create API key"** -> Chọn một Google Cloud Project bất kỳ hoặc tạo mới.
5. Sao chép (Copy) chuỗi mã API Key được cấp (chuỗi bắt đầu bằng `AIzaSy...`).

---

## 📌 BƯỚC 2: CẤU HÌNH BIẾN MÔI TRƯỜNG (.env)

1. Tại thư mục gốc của dự án, mở file `.env` (hoặc nhân bản file `.env.example` thành `.env` nếu chưa có).
2. Điền API Key bạn vừa lấy ở Bước 1 vào dòng `GEMINI_API_KEY`:

```env
GEMINI_API_KEY=AIzaSy...Dien_Api_Key_Cua_Ban_Vao_Day...
PORT=3000
```

> 🔒 **Lưu ý bảo mật:** API Key của Gemini chỉ chạy trên máy chủ backend (`server.ts`), tuyệt đối không bị lộ ra trình duyệt người dùng.

---

## 📌 BƯỚC 3: CÀI ĐẶT VÀ CHẠY SOURCE CODE TRÊN MÁY TÍNH

### 1. Yêu cầu môi trường:
* Máy tính đã cài đặt **Node.js** (phiên bản 18 hoặc 20 trở lên): Tải tại [https://nodejs.org/](https://nodejs.org/)

### 2. Mở Terminal / Command Prompt tại thư mục dự án và chạy các lệnh sau:

```bash
# 1. Cài đặt toàn bộ các thư viện cần thiết
npm install

# 2. Khởi động môi trường lập trình (Development)
npm run dev
```

### 3. Mở ứng dụng:
* Mở trình duyệt web (Chrome, Edge, Safari...) và truy cập: 👉 **`http://localhost:3000`**

---

## 📌 BƯỚC 4: TÀI KHOẢN ĐĂNG NHẬP MẪU

Khi mở màn hình đăng nhập, bạn có thể nhấn vào các thẻ chọn nhanh hoặc nhập:

| Vai trò | Email đăng nhập | Mật khẩu mặc định | Chức năng chính |
| :--- | :--- | :--- | :--- |
| **Sinh Viên** | `sinhvien@dhhp.edu.vn` | `admin` (hoặc `123456`) | Nhập hồ sơ năng lực, nhận gợi ý đề tài AI, xem đề cương 5 chương, đăng ký đề tài & xin đổi đề tài. |
| **Giảng Viên** | `giangvien@dhhp.edu.vn` | `admin` (hoặc `123456`) | Quản lý đề tài hướng dẫn, duyệt sinh viên đăng ký, tiếp nhận & xử lý đơn đổi đề tài. |
| **Quản Trị (Admin)** | `admin@dhhp.edu.vn` | `admin` (hoặc `123456`) | Quản trị tài khoản toàn trường, phân quyền người dùng, reset dữ liệu. |

---

## 📌 BƯỚC 5: HƯỚNG DẪN TÙY CHỈNH THẺ LOGO & THÔNG TIN TRƯỜNG

### 1. Cách thay đổi Logo (Icon hoặc Ảnh Logo trường):
* Mở file: **`/src/components/AppLogo.tsx`**
* **Cách 1: Sử dụng ảnh logo trường của bạn:**
  - Đặt file ảnh logo vào thư mục `public/` (ví dụ `public/logo-dhhp.png`).
  - Trong `AppLogo.tsx` hoặc tại nơi gọi `<AppLogo imageSrc="/logo-dhhp.png" />`.
* **Cách 2: Đổi icon biểu tượng khác:**
  - Trong `AppLogo.tsx`, bạn có thể thay đổi component `<GraduationCap />` sang các icon khác của thư viện `lucide-react` như `<BookOpen />`, `<School />`, v.v.

### 2. Cách thay đổi tên trường / khoa:
* Mở các file:
  - **`/src/components/Header.tsx`** (Dòng 34-45): Tên trường trên thanh điều hướng.
  - **`/src/components/LoginScreen.tsx`** (Dòng 130-145): Tên trường trên màn hình đăng nhập.
  - **`/server.ts`**: Tùy chỉnh prompt hệ thống cho Gemini AI.

---

## 🛠️ LỆNH ĐÓNG GÓI CHO PRODUCTION (DEPOLYMENT)

```bash
# Build đóng gói ứng dụng
npm run build

# Chạy ứng dụng sản xuất
npm start
```
