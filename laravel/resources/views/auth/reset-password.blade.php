@extends('layouts.auth')

@section('content')
<form action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

    <div class="mb-3">
        <label class="form-label text-light">Mật khẩu mới</label>
        <input type="password" name="password" class="form-control bg-dark text-light border-secondary" required placeholder="Tối thiểu 6 ký tự">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Xác nhận mật khẩu mới</label>
        <input type="password" name="password_confirmation" class="form-control bg-dark text-light border-secondary" required placeholder="Nhập lại mật khẩu mới">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Đặt Lai Mật Khẩu</button>
</form>
@endsection
