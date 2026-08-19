@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="fw-bold text-white mb-0"><i class="fa-solid fa-list-check text-primary me-2"></i> Tra Cứu Đề Tài Tốt Nghiệp</h4>
        <button type="button" id="compareBtn" class="btn btn-sm btn-outline-info" onclick="goToCompare()">
            <i class="fa-solid fa-code-compare me-1"></i> So Sánh Đề Tài Đã Chọn (<span id="selectedCount">0</span>/3)
        </button>
    </div>

    <!-- Search Form -->
    <form action="{{ route('student.projects') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control bg-dark text-light border-secondary" placeholder="Nhập tên đề tài, từ khóa, công nghệ...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select bg-dark text-light border-secondary">
                <option value="">-- Tất cả Lĩnh vực --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="difficulty" class="form-select bg-dark text-light border-secondary">
                <option value="">-- Tất cả Độ khó --</option>
                <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Dễ</option>
                <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Trung Bình</option>
                <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Khó</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> Tìm Kiếm</button>
        </div>
    </form>

    <!-- Projects Table -->
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 40px;">So sánh</th>
                    <th>Mã</th>
                    <th>Tên Đề Tài</th>
                    <th>Lĩnh Vực</th>
                    <th>Độ Khó</th>
                    <th>Giảng Viên</th>
                    <th>Trạng Thái</th>
                    <th class="text-end">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $p)
                    <tr>
                        <td>
                            <input type="checkbox" class="form-check-input compare-checkbox" value="{{ $p->id }}" onchange="updateCompareCount()">
                        </td>
                        <td><span class="badge bg-secondary">{{ $p->code }}</span></td>
                        <td>
                            <div class="fw-bold text-light">{{ $p->name }}</div>
                            <div class="text-muted small">{{ Str::limit($p->description, 75) }}</div>
                        </td>
                        <td><span class="badge bg-info text-dark">{{ $p->category }}</span></td>
                        <td>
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
                        <td>{{ $p->lecturer->user->name ?? 'Giảng viên' }}</td>
                        <td>
                            @if($p->student_id !== null || $p->status === 'assigned')
                                <span class="badge bg-danger bg-opacity-20 text-danger border border-danger px-2 py-1">
                                    <i class="fa-solid fa-lock me-1"></i>Đã phân công
                                </span>
                            @elseif($p->status === 'pending')
                                <span class="badge bg-warning bg-opacity-20 text-warning border border-warning px-2 py-1">
                                    <i class="fa-solid fa-clock me-1"></i>Chờ duyệt
                                </span>
                            @else
                                <span class="badge bg-success bg-opacity-20 text-success border border-success px-2 py-1">
                                    <i class="fa-solid fa-circle-check me-1"></i>Sẵn sàng
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-1">
                                <a href="{{ route('projects.show', $p->id) }}" class="btn btn-sm btn-outline-info" title="Xem chi tiết">
                                    <i class="fa-solid fa-eye"></i> Chi tiết
                                </a>

                                @if($p->student_id !== null || $p->status === 'assigned')
                                    <button class="btn btn-sm btn-secondary" disabled title="Đề tài đã được phân công cho sinh viên khác">
                                        Đã Phân Công
                                    </button>
                                @else
                                    <form action="{{ route('student.project.register', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn gửi yêu cầu đăng ký đề tài này?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fa-solid fa-paper-plane me-1"></i> Đăng Ký
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Không tìm thấy đề tài nào phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $projects->links() }}
    </div>
</div>

<script>
    function updateCompareCount() {
        const checkboxes = document.querySelectorAll('.compare-checkbox:checked');
        if (checkboxes.length > 3) {
            alert('Bạn chỉ được chọn tối đa 3 đề tài để so sánh.');
            event.target.checked = false;
            return;
        }
        document.getElementById('selectedCount').innerText = document.querySelectorAll('.compare-checkbox:checked').length;
    }

    function goToCompare() {
        const selected = Array.from(document.querySelectorAll('.compare-checkbox:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            alert('Vui lòng chọn ít nhất 01 đề tài để so sánh.');
            return;
        }
        window.location.href = "{{ route('student.projects.compare') }}?ids=" + selected.join(',');
    }
</script>
@endsection
