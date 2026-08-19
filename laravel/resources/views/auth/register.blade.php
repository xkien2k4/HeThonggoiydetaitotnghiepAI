@extends('layouts.auth')

@section('content')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <input type="hidden" name="role" value="student">

    <div class="mb-3">
        <label class="form-label text-light">Họ và Tên</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-dark text-light border-secondary" required placeholder="Nguyễn Văn A">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Mã Sinh Viên</label>
        <input type="text" name="student_code" value="{{ old('student_code') }}" class="form-control bg-dark text-light border-secondary" required placeholder="SV2024001">
        @error('student_code') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Ngành Học</label>
        <select name="major" class="form-select bg-dark text-light border-secondary">
            <option value="Kỹ thuật Phần mềm">Kỹ thuật Phần mềm</option>
            <option value="Khoa học dữ liệu & AI">Khoa học dữ liệu & AI</option>
            <option value="An toàn thông tin">An toàn thông tin</option>
            <option value="Hệ thống thông tin">Hệ thống thông tin</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Địa chỉ Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark text-light border-secondary" required placeholder="student@gmail.com">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Mật khẩu</label>
        <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required placeholder="Tối thiểu 6 ký tự">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Xác nhận Mật khẩu</label>
        <input type="password" name="password_confirmation" class="form-control bg-dark text-light border-secondary" required placeholder="Nhập lại mật khẩu">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Đăng Ký Tài Khoản Sinh Viên</button>

    <div class="mt-4 text-center">
        <span class="text-muted small">Đã có tài khoản? </span>
        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none small">Đăng nhập ngay</a>
    </div>
</form>
@endsection
