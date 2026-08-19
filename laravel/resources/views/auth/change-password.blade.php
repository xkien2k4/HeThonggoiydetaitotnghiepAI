@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h4 class="fw-bold text-light mb-3">
                    <i class="fa-solid fa-key text-warning me-2"></i>Đổi Mật Khẩu Tài Khoản
                </h4>
                <p class="text-muted small mb-4">Vui lòng nhập mật khẩu hiện tại và mật khẩu mới để đảm bảo an toàn tài khoản.</p>

                <form action="{{ route('password.change.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-light fw-medium">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-label form-control bg-dark text-light border-secondary" required>
                        @error('current_password')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-light fw-medium">Mật khẩu mới (Tối thiểu 6 ký tự)</label>
                        <input type="password" name="password" class="form-label form-control bg-dark text-light border-secondary" required>
                        @error('password')
                            <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-light fw-medium">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-label form-control bg-dark text-light border-secondary" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary">Hủy</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-save me-1"></i> Lưu Mật Khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
