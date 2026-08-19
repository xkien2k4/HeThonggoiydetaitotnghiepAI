@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-users text-primary me-2"></i> Quản Lý Tài Khoản Người Dùng</h4>

    <!-- Search & Filter -->
    <form action="{{ route('admin.users') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control bg-dark text-light border-secondary" placeholder="Tìm theo tên hoặc email...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select bg-dark text-light border-secondary">
                <option value="">-- Tất cả Vai trò --</option>
                <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Sinh viên (Student)</option>
                <option value="lecturer" {{ request('role') == 'lecturer' ? 'selected' : '' }}>Giảng viên (Lecturer)</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm Kiếm</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ Tên & Email</th>
                    <th>Vai Trò</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác Quản Lý</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>{{ $u->id }}</td>
                        <td>
                            <div class="fw-bold text-light">{{ $u->name }}</div>
                            <div class="text-muted small">{{ $u->email }}</div>
                        </td>
                        <td>
                            <form action="{{ route('admin.users.change-role', $u->id) }}" method="POST" class="d-inline">
                                @csrf
                                <select name="role" onchange="this.form.submit()" class="form-select form-select-sm bg-dark text-light border-secondary w-auto d-inline">
                                    <option value="student" {{ $u->role == 'student' ? 'selected' : '' }}>Student</option>
                                    <option value="lecturer" {{ $u->role == 'lecturer' ? 'selected' : '' }}>Lecturer</option>
                                    <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            @if($u->is_active)
                                <span class="badge bg-success">Đang hoạt động</span>
                            @else
                                <span class="badge bg-danger">Đã vô hiệu hóa</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- Lock / Unlock Toggle -->
                                <form action="{{ route('admin.users.toggle-active', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        @if($u->is_active)
                                            <i class="fa-solid fa-lock me-1"></i> Khóa
                                        @else
                                            <i class="fa-solid fa-lock-open me-1"></i> Mở khóa
                                        @endif
                                    </button>
                                </form>

                                <!-- Reset Password Modal Trigger -->
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#resetPassModal{{ $u->id }}">
                                    <i class="fa-solid fa-key me-1"></i> Reset Pass
                                </button>
                            </div>

                            <!-- Modal Reset Password -->
                            <div class="modal fade" id="resetPassModal{{ $u->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-light border-secondary">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title">Reset mật khẩu cho {{ $u->name }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.users.reset-password', $u->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <label class="form-label text-light">Mật khẩu mới:</label>
                                                <input type="text" name="password" class="form-control bg-secondary text-light border-dark" required placeholder="password123">
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                                <button type="submit" class="btn btn-warning fw-bold">Xác Nhận Đổi Mật Khẩu</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
