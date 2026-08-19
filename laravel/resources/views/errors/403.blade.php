<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied | GRADUATION AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-card { background-color: #1e293b; border: 1px solid #334155; border-radius: 1rem; max-width: 500px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5); }
    </style>
</head>
<body>
    <div class="error-card p-5 text-center">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center p-3 bg-danger bg-opacity-10 text-danger rounded-circle fs-1 mb-3">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h1 class="display-4 fw-bold text-danger mb-0">403</h1>
            <h4 class="fw-semibold text-light mt-2">Truy Cập Bị Từ Chối</h4>
        </div>
        <p class="text-muted mb-4">
            Bạn không có quyền truy cập vào trang này. Hệ thống yêu cầu vai trò cao hơn hoặc khu vực dành riêng cho đối tượng người dùng khác.
        </p>

        @auth
            @php
                $dashboardUrl = match(Auth::user()->role) {
                    'admin' => route('admin.dashboard'),
                    'lecturer' => route('lecturer.dashboard'),
                    default => route('student.dashboard'),
                };
            @endphp
            <a href="{{ $dashboardUrl }}" class="btn btn-primary px-4 py-2 fw-semibold">
                <i class="fa-solid fa-house me-2"></i> Quay về Dashboard chính
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Đăng nhập hệ thống
            </a>
        @endauth
    </div>
</body>
</html>
