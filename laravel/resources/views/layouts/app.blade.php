<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Hệ Thống Gợi Ý Đề Tài Tốt Nghiệp AI') }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; }
        .card { background-color: #1e293b; border: 1px solid #334155; color: #f8fafc; border-radius: 0.75rem; }
        .btn-primary { background-color: #4f46e5; border-color: #4f46e5; }
        .btn-primary:hover { background-color: #4338ca; }
        .badge-ai { background: linear-gradient(135deg, #6366f1, #a855f7); color: white; }
        .navbar-dark { background-color: #020617 !important; border-bottom: 1px solid #1e293b; }
        .sidebar { background-color: #0f172a; border-right: 1px solid #1e293b; min-height: calc(100vh - 70px); }
        .sidebar .nav-link { color: #94a3b8; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.2s; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #ffffff; background-color: #1e293b; }
        .sidebar .nav-link i { width: 24px; }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                <div class="p-2 rounded bg-primary bg-opacity-20 text-primary">
                    <i class="fa-solid fa-brain"></i>
                </div>
                <span class="fs-5 tracking-wide">GRADUATION AI</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    @auth
                        <li class="nav-item">
                            <span class="badge bg-success bg-opacity-20 text-success border border-success px-2 py-1" title="Gemini API Status">
                                <i class="fa-solid fa-sparkles me-1 text-warning"></i> Gemini API
                            </span>
                        </li>

                        <li class="nav-item">
                            @if(Auth::user()->isStudent())
                                <a class="nav-link position-relative text-light" href="{{ route('student.notifications') }}" title="Thông báo">
                                    <i class="fa-solid fa-bell fs-5"></i>
                                    @if(Auth::user()->unreadNotificationsCount() > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ Auth::user()->unreadNotificationsCount() }}
                                        </span>
                                    @endif
                                </a>
                            @else
                                <a class="nav-link position-relative text-light" href="{{ route('lecturer.notifications') }}" title="Thông báo">
                                    <i class="fa-solid fa-bell fs-5"></i>
                                </a>
                            @endif
                        </li>

                        <li class="nav-item d-flex align-items-center gap-2 border-start border-secondary ps-3 me-2">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="text-end me-1">
                                <div class="fw-bold text-light small">{{ Auth::user()->name }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ Auth::user()->email }}</small>
                            </div>
                            @if(Auth::user()->isAdmin())
                                <span class="badge bg-danger bg-opacity-20 text-danger border border-danger px-2 py-1">Quản Trị Viên</span>
                            @elseif(Auth::user()->isLecturer())
                                <span class="badge bg-warning bg-opacity-20 text-warning border border-warning px-2 py-1">Giảng Viên</span>
                            @else
                                <span class="badge bg-info bg-opacity-20 text-info border border-info px-2 py-1">Sinh Viên</span>
                            @endif
                        </li>

                        <li class="nav-item d-flex align-items-center gap-2">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light px-2 py-1 fw-medium" title="Đổi sang tài khoản khác">
                                    <i class="fa-solid fa-users-arrows me-1"></i> Đổi tài khoản
                                </button>
                            </form>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-1 fw-medium">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Đăng xuất
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Đăng Nhập</a></li>
                        <li class="nav-item"><a class="btn btn-sm btn-primary ms-2" href="{{ route('register') }}">Đăng Ký Sinh Viên</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main App Container with Sidebar -->
    <div class="container-fluid px-0">
        <div class="row g-0">
            @auth
                <!-- Left Sidebar Navigation -->
                <div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">
                    <div class="mb-3 px-2 text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                        @if(Auth::user()->isAdmin())
                            Menu Quản Tri Bổ Bản
                        @elseif(Auth::user()->isLecturer())
                            Menu Giảng Viên
                        @else
                            Menu Sinh Viên
                        @endif
                    </div>
                    
                    <ul class="nav flex-column gap-1">
                        @if(Auth::user()->isStudent())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                                    <i class="fa-solid fa-gauge text-primary"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.my-project') ? 'active' : '' }}" href="{{ route('student.my-project') }}">
                                    <i class="fa-solid fa-folder-special text-info"></i> Đề Tài Của Tôi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}" href="{{ route('student.profile') }}">
                                    <i class="fa-solid fa-user-pen text-info"></i> Hồ Sơ Kỹ Năng
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.recommendations') ? 'active' : '' }} badge-ai-link" href="{{ route('student.recommendations') }}">
                                    <i class="fa-solid fa-wand-magic-sparkles text-warning"></i> AI Gợi Ý Đề Tài
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.projects') ? 'active' : '' }}" href="{{ route('student.projects') }}">
                                    <i class="fa-solid fa-list-check text-success"></i> Tra Cứu Đề Tài
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.history') ? 'active' : '' }}" href="{{ route('student.history') }}">
                                    <i class="fa-solid fa-clock-rotate-left text-secondary"></i> Lịch Sử AI
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.favorites') ? 'active' : '' }}" href="{{ route('student.favorites') }}">
                                    <i class="fa-solid fa-heart text-danger"></i> Đề Tài Yêu Thích
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('student.notifications') ? 'active' : '' }}" href="{{ route('student.notifications') }}">
                                    <i class="fa-solid fa-bell text-warning"></i> Thông Báo
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('password.change') ? 'active' : '' }}" href="{{ route('password.change') }}">
                                    <i class="fa-solid fa-key text-secondary"></i> Đổi Mật Khẩu
                                </a>
                            </li>
                        @elseif(Auth::user()->isLecturer())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lecturer.dashboard') ? 'active' : '' }}" href="{{ route('lecturer.dashboard') }}">
                                    <i class="fa-solid fa-gauge text-warning"></i> Dashboard Giảng Viên
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lecturer.projects') ? 'active' : '' }}" href="{{ route('lecturer.projects') }}">
                                    <i class="fa-solid fa-folder-open text-info"></i> Quản Lý Đề Tài
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lecturer.projects.create') ? 'active' : '' }}" href="{{ route('lecturer.projects.create') }}">
                                    <i class="fa-solid fa-plus-circle text-success"></i> Thêm Đề Tài Mới
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lecturer.registrations') ? 'active' : '' }}" href="{{ route('lecturer.registrations') }}">
                                    <i class="fa-solid fa-clipboard-check text-primary"></i> Đăng Ký Chờ Duyệt
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lecturer.notifications') ? 'active' : '' }}" href="{{ route('lecturer.notifications') }}">
                                    <i class="fa-solid fa-bell text-warning"></i> Thông Báo
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('password.change') ? 'active' : '' }}" href="{{ route('password.change') }}">
                                    <i class="fa-solid fa-key text-secondary"></i> Đổi Mật Khẩu
                                </a>
                            </li>
                        @elseif(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="fa-solid fa-chart-line text-danger"></i> Dashboard Admin
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                                    <i class="fa-solid fa-users text-primary"></i> Quản Lý Tài Khoản
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.students') ? 'active' : '' }}" href="{{ route('admin.students') }}">
                                    <i class="fa-solid fa-user-graduate text-info"></i> Quản Lý Sinh Viên
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.lecturers') ? 'active' : '' }}" href="{{ route('admin.lecturers') }}">
                                    <i class="fa-solid fa-chalkboard-user text-warning"></i> Quản Lý Giảng Viên
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.projects') ? 'active' : '' }}" href="{{ route('admin.projects') }}">
                                    <i class="fa-solid fa-boxes-stacked text-info"></i> Quản Lý Đề Tài
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.skills') ? 'active' : '' }}" href="{{ route('admin.skills') }}">
                                    <i class="fa-solid fa-graduation-cap text-success"></i> Quản Lý Kỹ Năng
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.ai.analytics') ? 'active' : '' }}" href="{{ route('admin.ai.analytics') }}">
                                    <i class="fa-solid fa-chart-pie text-warning"></i> AI Analytics
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.system-test') ? 'active' : '' }}" href="{{ route('admin.system-test') }}">
                                    <i class="fa-solid fa-vial-circle-check text-danger"></i> Verification Test
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('password.change') ? 'active' : '' }}" href="{{ route('password.change') }}">
                                    <i class="fa-solid fa-key text-secondary"></i> Đổi Mật Khẩu
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-9 col-lg-10 p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            @else
                <div class="col-12 p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            @endauth
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
