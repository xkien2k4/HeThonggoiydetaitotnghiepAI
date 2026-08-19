@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-user-graduate text-primary me-2"></i>Quản Lý Sinh Viên
            </h3>
            <p class="text-muted small mb-0">Danh sách sinh viên, mã sinh viên, GPA, chuyên ngành và trạng thái đề tài phân công</p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-light">
            <i class="fa-solid fa-users me-1"></i> Quản lý toàn bộ tài khoản
        </a>
    </div>

    {{-- Filter Form --}}
    <div class="card p-3 mb-4">
        <form action="{{ route('admin.students') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text" name="keyword" class="form-control bg-dark text-light border-secondary" placeholder="Tìm theo tên, email, mã sinh viên..." value="{{ request('keyword') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm Kiếm</button>
                <a href="{{ route('admin.students') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="table-active">
                        <th>Mã SV</th>
                        <th>Họ & Tên</th>
                        <th>Email</th>
                        <th>Chuyên Ngành</th>
                        <th>GPA</th>
                        <th>Đề Tài Phân Công</th>
                        <th>Trạng Thái Tài Khoản</th>
                        <th class="text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $st)
                        @php
                            $approvedReg = $st->registrations->firstWhere('status', 'approved');
                        @endphp
                        <tr>
                            <td><span class="badge bg-primary">{{ $st->student_code }}</span></td>
                            <td class="fw-bold text-light">{{ $st->user->name ?? 'Sinh viên' }}</td>
                            <td class="text-muted small">{{ $st->user->email ?? '' }}</td>
                            <td><span class="badge bg-secondary">{{ $st->major }}</span></td>
                            <td class="fw-bold text-warning">{{ number_format($st->gpa, 2) }}</td>
                            <td>
                                @if($approvedReg && $approvedReg->project)
                                    <span class="text-success small fw-bold" title="{{ $approvedReg->project->name }}">
                                        <i class="fa-solid fa-circle-check me-1"></i>{{ $approvedReg->project->code }}
                                    </span>
                                @else
                                    <span class="text-muted small">Chưa phân công</span>
                                @endif
                            </td>
                            <td>
                                @if($st->user && $st->user->is_active)
                                    <span class="badge bg-success">Đang hoạt động</span>
                                @else
                                    <span class="badge bg-danger">Khóa tài khoản</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($st->user)
                                    <form action="{{ route('admin.users.toggle-active', $st->user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $st->user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="Mở/Khóa">
                                            <i class="fa-solid {{ $st->user->is_active ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Không tìm thấy sinh viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="p-3 border-top border-slate-800">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
