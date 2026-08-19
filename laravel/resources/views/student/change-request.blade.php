@extends('layouts.app')

@section('title', 'Xin Đổi Đề Tài Tốt Nghiệp')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Yêu Cầu Xin Đổi Đề Tài Tốt Nghiệp</h1>
            <p class="text-xs text-slate-400 mt-1">Dành cho sinh viên đã được phân công đề tài nhưng có nguyện vọng xin chuyển sang đề tài khác.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-950/80 border border-emerald-800 text-emerald-200 text-xs flex items-center gap-3">
            <span>✓ {{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-950/80 border border-red-800 text-red-200 text-xs flex items-center gap-3">
            <span>⚠️ {{ session('error') }}</span>
        </div>
    @endif

    <!-- Change Request Form -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
        <h2 class="text-sm font-bold text-white border-b border-slate-800 pb-3 flex items-center gap-2">
            <span>Tạo Đơn Xin Đổi Đề Tài Mới</span>
        </h2>

        <form action="{{ route('student.change-requests.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-medium text-slate-300 mb-1.5">Chọn Đề Tài Mong Muốn Đổi Sang (*):</label>
                <select name="requested_project_id" required class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">-- Chọn đề tài còn trống từ danh sách --</option>
                    @foreach($availableProjects as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->name }} (GVHD: {{ $p->lecturer->user->name }}) - Độ khó: {{ $p->difficulty_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium text-slate-300 mb-1.5">Lý Do Xin Đổi Đề Tài (Cần ghi rõ năng lực, lý do cá nhân hoặc định hướng chuyên môn) (*):</label>
                <textarea name="reason" rows="4" required placeholder="Nhập lý do chi tiết (tối thiểu 10 ký tự)..." class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-slate-200 focus:outline-none focus:border-indigo-500"></textarea>
            </div>

            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold transition shadow-lg shadow-indigo-600/20">
                Gửi Đơn Xin Đổi Đề Tài
            </button>
        </form>
    </div>

    <!-- History of Change Requests -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4">
        <h2 class="text-sm font-bold text-white border-b border-slate-800 pb-3">
            Lịch Sử Yêu Cầu Đổi Đề Tài
        </h2>

        <div class="space-y-3 text-xs">
            @forelse($changeRequests as $req)
                <div class="p-4 rounded-xl border border-slate-800 bg-slate-800/40 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-indigo-300">Đơn ngày {{ $req->created_at->format('d/m/Y H:i') }}</span>
                        @if($req->status === 'pending')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-950 text-amber-300 border border-amber-800">Chờ Giảng Viên Duyệt</span>
                        @elseif($req->status === 'approved')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-300 border border-emerald-800">Đã Phê Duyệt</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-950 text-red-300 border border-red-800">Bị Từ Chối</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-slate-300 pt-1">
                        <div>
                            <span class="text-slate-400 font-medium">Đề tài hiện tại:</span>
                            <div class="font-semibold text-slate-200">{{ $req->currentProject->name ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <span class="text-slate-400 font-medium">Đề tài xin đổi sang:</span>
                            <div class="font-semibold text-emerald-400">{{ $req->requestedProject->name ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <div class="text-slate-400 bg-slate-900 p-3 rounded-lg mt-2">
                        <strong class="text-slate-300">Lý do xin đổi:</strong> {{ $req->reason }}
                    </div>

                    @if($req->status === 'rejected' && $req->rejection_reason)
                        <div class="text-red-300 bg-red-950/40 border border-red-900 p-3 rounded-lg mt-1">
                            <strong>Lý do từ chối:</strong> {{ $req->rejection_reason }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-slate-500 py-6">
                    Bạn chưa gửi đơn xin đổi đề tài nào.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
