@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-boxes-stacked text-info me-2"></i>Quản Lý Đề Tài Tốt Nghiệp
            </h3>
            <p class="text-muted small mb-0">Quản lý toàn bộ danh sách đề tài toàn trường, kiểm tra trạng thái phân công và khóa/xóa đề tài</p>
        </div>
    </div>

    {{-- Filter & Search Form --}}
    <div class="card p-3 mb-4">
        <form action="{{ route('admin.projects') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="keyword" class="form-control bg-dark text-light border-secondary" placeholder="Mã, tên đề tài..." value="{{ request('keyword') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select bg-dark text-light border-secondary">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select bg-dark text-light border-secondary">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Sẵn sàng (Active)</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt (Pending)</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Đã phân công (Assigned)</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã khóa (Cancelled)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-filter me-1"></i> Lọc</button>
                <a href="{{ route('admin.projects') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
            </div>
        </form>
    </div>

    <div class="card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="table-active">
                        <th>Mã</th>
                        <th>Tên Đề Tài</th>
                        <th>Danh Mục</th>
                        <th>Giảng Viên</th>
                        <th>Sinh Viên Được Phân Công</th>
                        <th>Trạng Thái</th>
                        <th class="text-end">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $p)
                        <tr>
                            <td><span class="badge bg-primary">{{ $p->code }}</span></td>
                            <td class="fw-bold text-light" style="max-width: 300px;">{{ $p->name }}</td>
                            <td><span class="badge bg-secondary">{{ $p->category }}</span></td>
                            <td class="small">{{ $p->lecturer->user->name ?? 'Giảng viên' }}</td>
                            <td>
                                @if($p->assignedStudent)
                                    <span class="badge bg-success" title="{{ $p->assignedStudent->student_code }}">
                                        <i class="fa-solid fa-user-check me-1"></i>{{ $p->assignedStudent->user->name ?? $p->assignedStudent->student_code }}
                                    </span>
                                @else
                                    <span class="text-muted small">Chưa phân công</span>
                                @endif
                            </td>
                            <td>
                                @if($p->status === 'assigned')
                                    <span class="badge bg-success">Đã phân công</span>
                                @elseif($p->status === 'pending')
                                    <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                @elseif($p->status === 'active' || $p->status === 'open')
                                    <span class="badge bg-info text-dark">Khả dụng</span>
                                @elseif($p->status === 'cancelled')
                                    <span class="badge bg-danger">Đã khóa</span>
                                @else
                                    <span class="badge bg-secondary">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.projects.toggle-lock', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $p->status === 'cancelled' ? 'btn-outline-success' : 'btn-outline-warning' }}" title="{{ $p->status === 'cancelled' ? 'Mở khóa' : 'Khóa đề tài' }}">
                                        <i class="fa-solid {{ $p->status === 'cancelled' ? 'fa-lock-open' : 'fa-lock' }}"></i>
                                    </button>
                                </form>
                                @if($p->status !== 'assigned' && !$p->assignedStudent)
                                    <form action="{{ route('admin.projects.delete', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa đề tài này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa đề tài">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Không có đề tài nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($projects->hasPages())
            <div class="p-3 border-top border-slate-800">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
