@extends('layouts.auth')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label text-light">Địa chỉ Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark text-light border-secondary" required placeholder="student@gmail.com / lecturer@gmail.com">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label class="form-label text-light">Mật khẩu</label>
            <a href="{{ route('password.request') }}" class="text-primary text-decoration-none small">Quên mật khẩu?</a>
        </div>
        <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required placeholder="••••••••">
        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label text-muted small" for="remember">Ghi nhớ đăng nhập</label>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Đăng Nhập</button>

    <div class="mt-4 pt-3 border-top border-secondary">
        <div class="small text-uppercase text-muted fw-bold mb-2 text-center">
            <i class="fa-solid fa-flask text-warning me-1"></i> TÀI KHOẢN DEMO (KIỂM THỬ NHANH)
        </div>
        <div class="d-grid gap-2">
            <form action="{{ route('login.demo') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="student">
                <button type="submit" class="btn btn-sm btn-outline-info w-100 d-flex align-items-center justify-content-between py-2">
                    <span><i class="fa-solid fa-user-graduate me-2"></i> Đăng Nhập Student Demo</span>
                    <small class="badge bg-info bg-opacity-20 text-info">student@example.com</small>
                </button>
            </form>
            <form action="{{ route('login.demo') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="lecturer">
                <button type="submit" class="btn btn-sm btn-outline-warning w-100 d-flex align-items-center justify-content-between py-2">
                    <span><i class="fa-solid fa-chalkboard-user me-2"></i> Đăng Nhập Lecturer Demo</span>
                    <small class="badge bg-warning bg-opacity-20 text-warning">lecture@example.com</small>
                </button>
            </form>
            <form action="{{ route('login.demo') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="admin">
                <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-between py-2">
                    <span><i class="fa-solid fa-user-shield me-2"></i> Đăng Nhập Admin Demo</span>
                    <small class="badge bg-danger bg-opacity-20 text-danger">admin@example.com</small>
                </button>
            </form>
        </div>
    </div>

    <div class="mt-4 text-center">
        <span class="text-muted small">Chưa có tài khoản Sinh viên? </span>
        <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none small">Đăng ký ngay</a>
    </div>
</form>
@endsection
