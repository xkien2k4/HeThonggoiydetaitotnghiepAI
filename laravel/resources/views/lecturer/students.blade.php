@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-primary me-2">{{ $matchResult['project']['code'] }}</span>
            <h4 class="fw-bold text-white d-inline">{{ $matchResult['project']['name'] }}</h4>
            <div class="text-muted small mt-1">TOP 10 Sinh viên phù hợp nhất được AI gợi ý dựa trên Kỹ năng, Học tập và Nghề nghiệp.</div>
        </div>
        <a href="{{ route('lecturer.dashboard') }}" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Quay lại</a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Hạng</th>
                    <th>Sinh Viên</th>
                    <th>Ngành & GPA</th>
                    <th>Độ Khớp</th>
                    <th>Khả Năng Hoàn Thành</th>
                    <th>Giải Thích Chi Tiết AI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matchResult['top_students'] as $idx => $st)
                    <tr>
                        <td><span class="badge bg-warning text-dark fw-bold">#{{ $idx + 1 }}</span></td>
                        <td>
                            <div class="fw-bold text-light">{{ $st['student_name'] }}</div>
                            <div class="text-muted micro">MSSV: {{ $st['student_code'] }}</div>
                        </td>
                        <td>
                            <div>{{ $st['major'] }}</div>
                            <div class="text-warning small font-monospace"><i class="fa-solid fa-star me-1"></i> {{ $st['gpa'] }}</div>
                        </td>
                        <td>
                            <div class="fw-extrabold text-success fs-5">{{ $st['matching_score'] }}%</div>
                        </td>
                        <td>
                            <div class="fw-bold text-info">{{ $st['completion_probability'] }}%</div>
                        </td>
                        <td>
                            <div class="small text-light bg-dark p-2 rounded border border-secondary">{{ $st['explanation'] }}</div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
