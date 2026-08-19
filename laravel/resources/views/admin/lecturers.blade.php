@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-chalkboard-user text-warning me-2"></i>Quản Lý Giảng Viên
            </h3>
            <p class="text-muted small mb-0">Danh sách giảng viên, bộ môn, học hàm học vị, số lượng đề tài và sinh viên đang hướng dẫn</p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light">
            <i class="fa-solid fa-users me-1"></i> Quản lý toàn bộ tài khoản
        </a>
    </div>

    {{-- Filter Form --}}
    <div class="card p-3 mb-4">
        <form action="{{ route('admin.lecturers') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text" name="keyword" class="form-control bg-dark text-light border-secondary" placeholder="Tìm theo tên, email, mã giảng viên..." value="{{ request('keyword') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm Kiếm</button>
                <a href="{{ route('admin.lecturers') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="table-active">
                        <th>Mã GV</th>
                        <th>Học Hàm / Học Vị & Họ Tên</th>
                        <th>Email</th>
                        <th>Bộ Môn / Khoa</th>
                        <th>Số Đề Tài</th>
                        <th>Trạng Thái</th>
                        <th class="text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lecturers as $lect)
                        <tr>
                            <td><span class="badge bg-warning text-dark">{{ $lect->lecturer_code }}</span></td>
                            <td class="fw-bold text-light">
                                <span class="text-muted me-1">{{ $lect->academic_rank }}</span>
                                {{ $lect->user->name ?? 'Giảng viên' }}
                            </td>
                            <td class="text-muted small">{{ $lect->user->email ?? '' }}</td>
                            <td>{{ $lect->department }}</td>
                            <td><span class="badge bg-info">{{ $lect->projects->count() }} đề tài</span></td>
                            <td>
                                @if($lect->user && $lect->user->is_active)
                                    <span class="badge bg-success">Đang hoạt động</span>
                                @else
                                    <span class="badge bg-danger">Khóa tài khoản</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($lect->user)
                                    <form action="{{ route('admin.users.toggle-active', $lect->user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $lect->user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="Mở/Khóa">
                                            <i class="fa-solid {{ $lect->user->is_active ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Không tìm thấy giảng viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($lecturers->hasPages())
            <div class="p-3 border-top border-slate-800">
                {{ $lecturers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
