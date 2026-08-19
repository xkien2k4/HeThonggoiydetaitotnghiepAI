@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> Lịch Sử Lần Gợi Ý Đề Tài Bằng AI</h4>

    @forelse($histories as $h)
        <div class="p-3 bg-dark rounded border border-secondary mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i> {{ $h->created_at->format('H:i d/m/Y') }}</span>
                <div>
                    <span class="badge bg-success">Độ khớp Top 1: {{ $h->matching_score ?? '85' }}%</span>
                    <span class="badge bg-info text-dark">Khả năng hoàn thành: {{ $h->completion_probability ?? '80' }}%</span>
                </div>
            </div>
            <div class="text-light small mb-2">
                <strong>Lời khuyên chiến lược AI:</strong> "{{ $h->result_data['overall_advice'] ?? 'Đánh giá học thuật tốt' }}"
            </div>
        </div>
    @empty
        <div class="text-center text-muted py-4">Chưa có lịch sử gợi ý nào. Hãy chạy AI Gợi Ý Đề Tài lần đầu tiên!</div>
    @endforelse
</div>
@endsection
