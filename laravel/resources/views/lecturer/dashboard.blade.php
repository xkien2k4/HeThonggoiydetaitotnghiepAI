@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Header -->
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-white mb-1">Dashboard Giảng Viên 👨‍🏫</h3>
            <p class="text-muted small">Quản lý danh sách đề tài, duyệt đăng ký sinh viên và tìm kiếm sinh viên phù hợp bằng AI.</p>
        </div>
        <a href="{{ route('lecturer.projects.create') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus me-1"></i> Thêm Đề Tài Mới</a>
    </div>

    <!-- Pending Registrations Review -->
    <div class="col-lg-12">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-user-clock text-warning me-2"></i> Yêu Cầu Đăng Ký Đang Chờ Duyệt</h5>
            @forelse($pendingRegistrations as $pReg)
                <div class="p-3 bg-dark rounded border border-secondary mb-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                        <div>
                            <span class="badge bg-primary mb-1">{{ $pReg->project->code }}</span>
                            <h6 class="fw-bold text-white mb-1">{{ $pReg->project->name }}</h6>
                            <div class="text-light small">
                                <strong>Sinh viên:</strong> {{ $pReg->student->user->name }} (MSSV: {{ $pReg->student->student_code }} | GPA: {{ $pReg->student->gpa }})
                            </div>
                        </div>

                        <!-- Review Action Form -->
                        <div class="d-flex gap-2">
                            <!-- Approve -->
                            <form action="{{ route('lecturer.registrations.review', $pReg->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-sm btn-success fw-bold"><i class="fa-solid fa-check me-1"></i> Phê Duyệt</button>
                            </form>

                            <!-- Reject with Reason Modal Trigger -->
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $pReg->id }}">
                                <i class="fa-solid fa-xmark me-1"></i> Từ Chối
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal{{ $pReg->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content bg-dark text-light border-secondary">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title text-danger"><i class="fa-solid fa-circle-exclamation me-1"></i> Từ chối đăng ký đề tài</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('lecturer.registrations.review', $pReg->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <div class="modal-body">
                                    <label class="form-label text-light">Lý do từ chối (bắt buộc gửi cho sinh viên):</label>
                                    <textarea name="rejection_reason" class="form-control bg-secondary text-light border-dark" rows="3" required placeholder="Ví dụ: Đề tài đã đủ chỉ tiêu / Hồ sơ chưa đáp ứng kỹ năng bắt buộc..."></textarea>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                    <button type="submit" class="btn btn-danger fw-bold">Xác Nhận Từ Chối</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-3">Hiện không có yêu cầu đăng ký nào đang chờ duyệt.</div>
            @endforelse
        </div>
    </div>

    <!-- Managed Projects List -->
    <div class="col-lg-12">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-folder-open text-primary me-2"></i> Danh Sách Đề Tài Đang Quản Lý</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên Đề Tài</th>
                            <th>Lĩnh Vực</th>
                            <th>Số Lượng</th>
                            <th>Đang Chờ</th>
                            <th>Thao Tác AI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $proj)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $proj->code }}</span></td>
                                <td class="fw-bold text-light">{{ $proj->name }}</td>
                                <td><span class="badge bg-info text-dark">{{ $proj->category }}</span></td>
                                <td>{{ $proj->approved_count }} / {{ $proj->max_students }} SV</td>
                                <td><span class="badge bg-warning text-dark">{{ $proj->pending_count }}</span></td>
                                <td>
                                    <!-- PHẦN 8: Button to Find Top 10 Matching Students -->
                                    <a href="{{ route('lecturer.projects.students', $proj->id) }}" class="btn btn-sm btn-outline-primary fw-bold">
                                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> AI Tìm Top 10 SV Khớp
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Giảng viên chưa đăng đề tài nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
