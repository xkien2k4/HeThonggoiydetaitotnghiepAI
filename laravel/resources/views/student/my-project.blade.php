@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-folder-special text-primary me-2"></i>Đề Tài Của Tôi
            </h3>
            <p class="text-muted small mb-0">Quản lý và theo dõi tiến độ đăng ký/phân công đề tài tốt nghiệp chính thức</p>
        </div>
        <a href="{{ route('student.recommendations') }}" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Gợi ý đề tài AI
        </a>
    </div>

    @if(!$activeRegistration)
        <div class="card p-5 text-center border-dashed">
            <div class="mb-3">
                <i class="fa-solid fa-file-circle-question text-muted" style="font-size: 4rem;"></i>
            </div>
            <h4 class="fw-bold text-light">Bạn chưa đăng ký đề tài tốt nghiệp</h4>
            <p class="text-muted max-w-lg mx-auto mb-4">
                Theo quy định, mỗi sinh viên chỉ được đăng ký và phân công chính thức cho 01 đề tài tốt nghiệp. 
                Hãy sử dụng công cụ AI phân tích hồ sơ để chọn đề tài có chỉ số phù hợp cao nhất.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('student.recommendations') }}" class="btn btn-primary px-4">
                    <i class="fa-solid fa-brain me-2"></i>Phân Tích & Gợi Ý AI
                </a>
                <a href="{{ route('student.projects') }}" class="btn btn-outline-light px-4">
                    <i class="fa-solid fa-magnifying-glass me-2"></i>Tra Cứu Đề Tài
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                {{-- CASE 1: PENDING --}}
                @if($activeRegistration->status === 'pending')
                    <div class="card border-warning border-opacity-50">
                        <div class="card-header bg-warning bg-opacity-10 border-warning border-opacity-25 py-3 d-flex align-items-center justify-content-between">
                            <span class="badge bg-warning text-dark px-3 py-2 fw-bold fs-6">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Đang Chờ Giảng Viên Duyệt
                            </span>
                            <small class="text-muted">Ngày đăng ký: {{ \Carbon\Carbon::parse($activeRegistration->registered_at ?? $activeRegistration->created_at)->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="card-body p-4">
                            <h4 class="fw-bold text-light mb-2">{{ $activeRegistration->project->name }}</h4>
                            <p class="text-muted small mb-3">Mã đề tài: <span class="badge bg-secondary">{{ $activeRegistration->project->code }}</span> | Lĩnh vực: <span class="text-info">{{ $activeRegistration->project->category }}</span></p>
                            
                            <div class="p-3 bg-dark bg-opacity-50 rounded mb-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block mb-1">Giảng viên hướng dẫn:</small>
                                        <div class="fw-bold text-light">
                                            <i class="fa-solid fa-user-tie text-warning me-2"></i>
                                            {{ $activeRegistration->project->lecturer->user->name ?? 'Giảng viên' }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block mb-1">Bộ môn / Khoa:</small>
                                        <div class="text-light">
                                            {{ $activeRegistration->project->lecturer->department ?? 'Công nghệ thông tin' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info border-info border-opacity-25 bg-info bg-opacity-10 mb-4">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                Yêu cầu đăng ký của bạn đang nằm trong danh sách chờ duyệt của Giảng viên. Bạn sẽ nhận được thông báo ngay khi Giảng viên xử lý đơn.
                            </div>

                            <form action="{{ route('student.registration.cancel', $activeRegistration->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đăng ký này?');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-xmark me-1"></i> Hủy Yêu Cầu Đăng Ký
                                </button>
                            </form>
                        </div>
                    </div>

                {{-- CASE 2: APPROVED --}}
                @elseif($activeRegistration->status === 'approved')
                    <div class="card border-success border-opacity-50">
                        <div class="card-header bg-success bg-opacity-10 border-success border-opacity-25 py-3 d-flex align-items-center justify-content-between">
                            <span class="badge bg-success text-white px-3 py-2 fw-bold fs-6">
                                <i class="fa-solid fa-circle-check me-1"></i> Đã Phân Công Chính Thức
                            </span>
                            <small class="text-muted">Ngày phê duyệt: {{ $activeRegistration->approved_at ? \Carbon\Carbon::parse($activeRegistration->approved_at)->format('d/m/Y H:i') : 'Đã duyệt' }}</small>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-primary">{{ $activeRegistration->project->code }}</span>
                                <span class="badge bg-info bg-opacity-20 text-info border border-info">{{ $activeRegistration->project->category }}</span>
                            </div>
                            <h3 class="fw-bold text-light mb-3">{{ $activeRegistration->project->name }}</h3>
                            
                            <p class="text-slate-300 mb-4">{{ $activeRegistration->project->description }}</p>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="p-3 bg-slate-900 rounded border border-slate-800">
                                        <small class="text-muted d-block mb-1">Giảng viên hướng dẫn chính:</small>
                                        <div class="fw-bold text-light fs-5">
                                            <i class="fa-solid fa-user-graduate text-success me-2"></i>
                                            {{ $activeRegistration->project->lecturer->user->name ?? 'Giảng viên' }}
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $activeRegistration->project->lecturer->academic_rank ?? '' }} - {{ $activeRegistration->project->lecturer->user->email ?? '' }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-slate-900 rounded border border-slate-800">
                                        <small class="text-muted d-block mb-1">Trạng thái phân công:</small>
                                        <div class="fw-bold text-success fs-5">
                                            <i class="fa-solid fa-lock me-2"></i>Đã khóa phân công 1:1
                                        </div>
                                        <small class="text-muted d-block mt-1">Đề tài đã gán cho sinh viên: {{ Auth::user()->name }}</small>
                                    </div>
                                </div>
                            </div>

                            <h6 class="fw-bold text-light mb-2">Công nghệ áp dụng:</h6>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @forelse($activeRegistration->project->technologies as $tech)
                                    <span class="badge bg-secondary">{{ $tech->name }}</span>
                                @empty
                                    <span class="text-muted small">PHP, Laravel, MySQL</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                {{-- CASE 3: REJECTED --}}
                @elseif($activeRegistration->status === 'rejected')
                    <div class="card border-danger border-opacity-50">
                        <div class="card-header bg-danger bg-opacity-10 border-danger border-opacity-25 py-3 d-flex align-items-center justify-content-between">
                            <span class="badge bg-danger text-white px-3 py-2 fw-bold fs-6">
                                <i class="fa-solid fa-circle-xmark me-1"></i> Đơn Đăng Ký Bị Từ Chối
                            </span>
                            <small class="text-muted">Ngày từ chối: {{ $activeRegistration->rejected_at ? \Carbon\Carbon::parse($activeRegistration->rejected_at)->format('d/m/Y H:i') : 'Đã từ chối' }}</small>
                        </div>
                        <div class="card-body p-4">
                            <h4 class="fw-bold text-light mb-2">{{ $activeRegistration->project->name }}</h4>
                            
                            <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded mb-4">
                                <h6 class="fw-bold text-danger mb-1"><i class="fa-solid fa-comment-dots me-2"></i>Lý do từ chối từ Giảng viên:</h6>
                                <p class="text-light mb-0">{{ $activeRegistration->rejection_reason ?? 'Không đủ tiêu chuẩn kỹ năng đáp ứng yêu cầu của đề tài.' }}</p>
                            </div>

                            <p class="text-muted small mb-4">
                                Đơn đăng ký này đã kết thúc. Bạn hiện có thể tìm kiếm và đăng ký một đề tài khác phù hợp hơn với năng lực của mình.
                            </p>

                            <a href="{{ route('student.recommendations') }}" class="btn btn-primary px-4">
                                <i class="fa-solid fa-rotate me-2"></i>Đăng Ký Đề Tài Khác qua AI
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Sidebar: Registration History Log --}}
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5 class="fw-bold text-light mb-3"><i class="fa-solid fa-clock-rotate-left me-2 text-info"></i>Lịch Sử Đăng Ký</h5>
                    <div class="timeline">
                        @forelse($allRegistrations as $reg)
                            <div class="border-start border-2 ps-3 mb-3 pb-2 {{ $reg->status === 'approved' ? 'border-success' : ($reg->status === 'pending' ? 'border-warning' : 'border-danger') }}">
                                <div class="d-flex align-items-center justify-content-between">
                                    <small class="fw-bold text-light">{{ $reg->project->code }}</small>
                                    @if($reg->status === 'approved')
                                        <span class="badge bg-success">Đã duyệt</span>
                                    @elseif($reg->status === 'pending')
                                        <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                    @elseif($reg->status === 'rejected')
                                        <span class="badge bg-danger">Từ chối</span>
                                    @else
                                        <span class="badge bg-secondary">Đã hủy</span>
                                    @endif
                                </div>
                                <div class="small text-truncate text-slate-300 mt-1" title="{{ $reg->project->name }}">{{ $reg->project->name }}</div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                    {{ \Carbon\Carbon::parse($reg->created_at)->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Chưa có lịch sử đăng ký nào.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
