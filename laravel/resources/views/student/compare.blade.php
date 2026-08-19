@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-light mb-1">
                <i class="fa-solid fa-code-compare text-info me-2"></i>So Sánh Đề Tài Tốt Nghiệp
            </h3>
            <p class="text-muted small mb-0">So sánh trực quan các chỉ số phù hợp, độ khó, công nghệ và giảng viên hướng dẫn (Tối đa 3 đề tài)</p>
        </div>
        <a href="{{ route('student.recommendations') }}" class="btn btn-sm btn-outline-light">
            <i class="fa-solid fa-arrow-left me-1"></i> Quay lại gợi ý AI
        </a>
    </div>

    @if(!$projects || count($projects) === 0)
        <div class="card p-5 text-center">
            <i class="fa-solid fa-scale-unbalanced text-muted mb-3" style="font-size: 3.5rem;"></i>
            <h4 class="fw-bold text-light">Chưa chọn đề tài để so sánh</h4>
            <p class="text-muted">Vui lòng chọn từ 1 đến 3 đề tài từ trang Gợi ý AI hoặc Danh sách đề tài để tiến hành so sánh.</p>
            <div>
                <a href="{{ route('student.recommendations') }}" class="btn btn-primary px-4">
                    <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Chọn Đề Tài Từ Gợi Ý AI
                </a>
            </div>
        </div>
    @else
        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle mb-0">
                    <thead>
                        <tr class="table-active">
                            <th style="width: 20%;" class="py-3 px-4 text-uppercase text-muted fw-bold small">Tiêu Chí So Sánh</th>
                            @foreach($projects as $p)
                                <th style="width: {{ 80 / count($projects) }}%;" class="py-3 px-4 text-center border-start border-slate-700">
                                    <span class="badge bg-primary mb-1">{{ $p->code }}</span>
                                    <h6 class="fw-bold text-light mb-1">{{ $p->name }}</h6>
                                    <span class="badge bg-secondary">{{ $p->category }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- 1. Matching Score --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-bullseye text-warning me-2"></i>Điểm Phù Hợp (Matching %)</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <span class="fs-4 fw-bold text-warning">{{ $p->matching_score ?? 85 }}%</span>
                                    <div class="progress mt-1 mx-auto" style="height: 6px; width: 80%;">
                                        <div class="progress-bar bg-warning" style="width: {{ $p->matching_score ?? 85 }}%;"></div>
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 2. Completion Probability --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-chart-line text-success me-2"></i>Xác Suất Hoàn Thành</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <span class="fs-5 fw-bold text-success">{{ $p->completion_probability ?? 80 }}%</span>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 3. Difficulty --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-gauge-high text-danger me-2"></i>Mức Độ Khó</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    @if($p->difficulty === 'easy')
                                        <span class="badge bg-success">Dễ</span>
                                    @elseif($p->difficulty === 'medium')
                                        <span class="badge bg-info text-dark">Trung Bình</span>
                                    @elseif($p->difficulty === 'hard')
                                        <span class="badge bg-warning text-dark">Khó</span>
                                    @else
                                        <span class="badge bg-danger">Rất Khó</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        {{-- 4. Lecturer --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-user-tie text-info me-2"></i>Giảng Viên Hướng Dẫn</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <div class="fw-bold text-light">{{ $p->lecturer->user->name ?? 'Chưa rõ' }}</div>
                                    <small class="text-muted">{{ $p->lecturer->department ?? '' }}</small>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 5. Technologies --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-laptop-code text-primary me-2"></i>Công Nghệ Áp Dụng</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <div class="d-flex flex-wrap justify-content-center gap-1">
                                        @forelse($p->technologies as $tech)
                                            <span class="badge bg-secondary">{{ $tech->name }}</span>
                                        @empty
                                            <span class="text-muted small">Cơ bản</span>
                                        @endforelse
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 6. Required Skills --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-brain text-purple me-2"></i>Kỹ Năng Yêu Cầu</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <div class="d-flex flex-wrap justify-content-center gap-1">
                                        @forelse($p->requiredSkills as $sk)
                                            <span class="badge bg-dark border border-secondary">{{ $sk->name }}</span>
                                        @empty
                                            <span class="text-muted small">Không giới hạn</span>
                                        @endforelse
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 7. Career Match --}}
                        <tr>
                            <td class="fw-bold px-4"><i class="fa-solid fa-briefcase text-warning me-2"></i>Định Hướng Nghề Nghiệp</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    <div class="text-light small">
                                        @forelse($p->careerFields as $c)
                                            <span class="badge bg-info bg-opacity-20 text-info border border-info me-1">{{ $c->name }}</span>
                                        @empty
                                            <span class="text-muted">Phù hợp chung</span>
                                        @endforelse
                                    </div>
                                </td>
                            @endforeach
                        </tr>

                        {{-- 8. Action --}}
                        <tr>
                            <td class="fw-bold px-4">Thao Tác</td>
                            @foreach($projects as $p)
                                <td class="text-center border-start border-slate-700 py-3">
                                    @if($p->student_id !== null || $p->status === 'assigned')
                                        <button class="btn btn-sm btn-secondary" disabled>Đã Phân Công</button>
                                    @else
                                        <form action="{{ route('student.project.register', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn đăng ký đề tài {{ $p->name }}?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fa-solid fa-paper-plane me-1"></i> Đăng Ký Đề Tài
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
