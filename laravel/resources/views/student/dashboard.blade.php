@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Student Header & Profile Completion Progress -->
    <div class="col-12">
        <div class="card p-4 bg-dark border-primary">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h3 class="fw-bold text-white mb-1">Xin chào, {{ $student->user->name }} 👋</h3>
                    <div class="text-muted small">MSSV: {{ $student->student_code }} | Ngành: {{ $student->major }} | GPA: {{ number_format($student->gpa, 2) }}</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('student.profile') }}" class="btn btn-outline-light"><i class="fa-solid fa-pen-to-square me-1"></i> Hồ Sơ</a>
                    <a href="{{ route('student.recommendations') }}" class="btn btn-primary fw-bold"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Gợi Ý AI Top 5</a>
                </div>
            </div>

            <!-- PHẦN 2.1: Profile Completion Progress Bar -->
            <div class="mt-4 pt-3 border-top border-secondary">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small text-muted font-monospace"><i class="fa-solid fa-chart-line text-primary me-1"></i> Mức độ hoàn thiện hồ sơ năng lực:</span>
                    <span class="fw-bold text-primary">{{ $student->profile_completion }}%</span>
                </div>
                <div class="progress bg-secondary" style="height: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $student->profile_completion }}%"></div>
                </div>
                @if($student->profile_completion < 100)
                    <div class="micro text-warning mt-1"><i class="fa-solid fa-circle-info me-1"></i> Cập nhật đầy đủ kỹ năng và môn học để AI đưa ra gợi ý chuẩn xác nhất.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Active Registrations List -->
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-paper-plane text-primary me-2"></i> Trạng Thái Đăng Ký Đề Tài</h5>
            @forelse($registrations as $reg)
                <div class="p-3 bg-dark rounded border border-secondary mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-secondary mb-1">{{ $reg->project->code }}</span>
                            <h6 class="fw-bold text-white mb-1">{{ $reg->project->name }}</h6>
                            <div class="text-muted small"><i class="fa-solid fa-user-tie me-1"></i> GVHD: {{ $reg->project->lecturer->user->name }}</div>
                        </div>
                        <div>
                            @if($reg->status === 'approved')
                                <span class="badge bg-success px-3 py-2"><i class="fa-solid fa-check me-1"></i> Đã Duyệt</span>
                            @elseif($reg->status === 'rejected')
                                <span class="badge bg-danger px-3 py-2"><i class="fa-solid fa-xmark me-1"></i> Từ Chối</span>
                            @elseif($reg->status === 'cancelled')
                                <span class="badge bg-secondary px-3 py-2">Đã Hủy</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2"><i class="fa-solid fa-clock me-1"></i> Chờ Duyệt</span>
                            @endif
                        </div>
                    </div>

                    <!-- PHẦN 12: Display Rejection Reason if Rejected -->
                    @if($reg->status === 'rejected' && $reg->rejection_reason)
                        <div class="mt-2 p-2 bg-danger bg-opacity-10 border border-danger rounded text-danger small">
                            <strong><i class="fa-solid fa-circle-exclamation me-1"></i> Lý do từ chối từ Giảng viên:</strong> {{ $reg->rejection_reason }}
                        </div>
                    @endif

                    @if($reg->status === 'pending')
                        <form action="{{ route('student.registration.cancel', $reg->id) }}" method="POST" class="mt-2 text-end">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc chắn muốn hủy yêu cầu đăng ký này?')">Hủy yêu cầu</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="text-center text-muted py-4">Bạn chưa đăng ký đề tài nào. Hãy dùng chức năng Gợi Ý AI để tìm đề tài phù hợp!</div>
            @endforelse
        </div>
    </div>

    <!-- Favorite Projects -->
    <div class="col-lg-5">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-star text-warning me-2"></i> Đề Tài Đã Lưu Yêu Thích</h5>
            @forelse($favorites as $fav)
                <div class="p-3 bg-dark rounded border border-secondary mb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('projects.show', $fav->project->id) }}" class="fw-bold text-light text-decoration-none small d-block">{{ $fav->project->name }}</a>
                        <div class="text-muted micro">{{ $fav->project->category }} | GV: {{ $fav->project->lecturer->user->name }}</div>
                    </div>
                    <form action="{{ route('student.project.favorite', $fav->project->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            @empty
                <div class="text-center text-muted py-4">Chưa có đề tài nào trong danh sách yêu thích.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
