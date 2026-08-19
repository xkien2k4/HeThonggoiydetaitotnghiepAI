@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Stat Cards -->
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-primary text-center">
            <div class="text-muted micro text-uppercase fw-bold">Tổng Sinh Viên</div>
            <div class="h2 fw-bold text-primary mb-0 mt-1">{{ $totalStudents }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-info text-center">
            <div class="text-muted micro text-uppercase fw-bold">Tổng Giảng Viên</div>
            <div class="h2 fw-bold text-info mb-0 mt-1">{{ $totalLecturers }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-warning text-center">
            <div class="text-muted micro text-uppercase fw-bold">Tổng Đề Tài</div>
            <div class="h2 fw-bold text-warning mb-0 mt-1">{{ $totalProjects }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-success text-center">
            <div class="text-muted micro text-uppercase fw-bold">Đã Phê Duyệt</div>
            <div class="h2 fw-bold text-success mb-0 mt-1">{{ $approvedRegistrations }}</div>
        </div>
    </div>

    <!-- Quick Navigation Links -->
    <div class="col-12 d-flex gap-3">
        <a href="{{ route('admin.ai.analytics') }}" class="btn btn-primary fw-bold px-4 py-2"><i class="fa-solid fa-chart-pie me-2"></i> Xem AI Analytics Chi Tiết</a>
        <a href="{{ route('admin.users') }}" class="btn btn-outline-light px-4 py-2"><i class="fa-solid fa-users me-2"></i> Quản Lý Tài Khoản</a>
    </div>

    <!-- Popular Projects -->
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-fire text-danger me-2"></i> Đề Tài Hot Được Đăng Ký Nhiều Nhất</h5>
            <ul class="list-group list-group-flush bg-transparent">
                @foreach($popularProjects as $pop)
                    <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $pop->name }}</div>
                            <div class="text-muted micro">{{ $pop->category }}</div>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $pop->registrations_count }} lượt đăng ký</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Latest AI Sessions -->
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-brain text-info me-2"></i> Lịch Sử Quét AI Mới Nhất</h5>
            <ul class="list-group list-group-flush bg-transparent">
                @foreach($latestHistories as $his)
                    <li class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">{{ $his->student->user->name ?? 'Sinh viên' }}</div>
                            <div class="text-muted micro">{{ $his->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="badge bg-success">Quét Top 5 thành công</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
