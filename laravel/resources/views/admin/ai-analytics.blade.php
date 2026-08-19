@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-white mb-1"><i class="fa-solid fa-chart-pie text-primary me-2"></i> Báo Cáo & Thống Kê AI Analytics</h3>
            <p class="text-muted small">Phân tích hiệu quả đề xuất, chỉ số chính xác của Gemini AI và phản hồi của Sinh viên.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại Dashboard</a>
    </div>

    <!-- Analytics Stat Cards -->
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-primary text-center">
            <div class="text-muted micro text-uppercase fw-bold">Tổng Lượt Phân Tích AI</div>
            <div class="h2 fw-bold text-primary mb-0 mt-1">{{ $totalRecommendations }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-success text-center">
            <div class="text-muted micro text-uppercase fw-bold">Độ Khớp Trung Bình</div>
            <div class="h2 fw-bold text-success mb-0 mt-1">{{ $avgMatchingScore }}%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-info text-center">
            <div class="text-muted micro text-uppercase fw-bold">Khả Năng Hoàn Thành TB</div>
            <div class="h2 fw-bold text-info mb-0 mt-1">{{ $avgCompletionProb }}%</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-dark border-warning text-center">
            <div class="text-muted micro text-uppercase fw-bold">Đánh Giá Hài Lòng</div>
            <div class="h2 fw-bold text-warning mb-0 mt-1">{{ $avgRating }} / 5.0 ★</div>
            <div class="micro text-muted">({{ $feedbackCount }} lượt phản hồi)</div>
        </div>
    </div>

    <!-- Student AI Feedbacks List -->
    <div class="col-md-12">
        <div class="card p-4">
            <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-comments text-primary me-2"></i> Phản Hồi Từ Sinh Viên Về Kết Quả Gợi Ý AI</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Thời Gian</th>
                            <th>Sinh Viên</th>
                            <th>Đánh Giá (Rating)</th>
                            <th>Nội Dung Phản Hồi / Nhận Xét</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedbacks as $fb)
                            <tr>
                                <td class="text-muted small">{{ $fb->created_at->format('H:i d/m/Y') }}</td>
                                <td class="fw-bold text-light">{{ $fb->student->user->name ?? 'Sinh viên' }}</td>
                                <td>
                                    <span class="badge {{ $fb->rating >= 4 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $fb->rating }} ★
                                    </span>
                                </td>
                                <td class="text-light small">{{ $fb->comment ?? 'Không có nhận xét thêm.' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Chưa có phản hồi nào từ sinh viên.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
