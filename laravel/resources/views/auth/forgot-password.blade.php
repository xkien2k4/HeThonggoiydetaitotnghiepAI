@extends('layouts.auth')

@section('content')
<p class="text-muted small mb-4">Nhập địa chỉ email tài khoản của bạn để nhận liên kết khôi phục mật khẩu.</p>

<form action="{{ route('password.email') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label text-light">Địa chỉ Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark text-light border-secondary" required placeholder="nhapemail@gmail.com">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Gửi Yêu Cầu Khôi Phục</button>

    <div class="mt-4 text-center">
        <a href="{{ route('login') }}" class="text-muted text-decoration-none small"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại Đăng nhập</a>
    </div>
</form>
@endsection
