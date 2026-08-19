@extends('layouts.app')

@section('title', 'Xét Duyệt Đơn Xin Đổi Đề Tài')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Danh Sách Yêu Cầu Xin Đổi Đề Tài</h1>
            <p class="text-xs text-slate-400 mt-1">Phê duyệt hoặc từ chối các đơn xin chuyển đổi đề tài của sinh viên do bạn hướng dẫn.</p>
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

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-4 text-xs">
        @forelse($changeRequests as $req)
            <div class="p-5 rounded-2xl border border-slate-800 bg-slate-800/40 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-700/60 pb-3">
                    <div>
                        <span class="font-bold text-white text-sm">{{ $req->student->user->name }}</span>
                        <span class="text-slate-400 ml-2">({{ $req->student->student_code }} - {{ $req->student->major }})</span>
                    </div>

                    @if($req->status === 'pending')
                        <span class="px-2.5 py-1 rounded-full font-bold bg-amber-950 text-amber-300 border border-amber-800">Đang Chờ Duyệt</span>
                    @elseif($req->status === 'approved')
                        <span class="px-2.5 py-1 rounded-full font-bold bg-emerald-950 text-emerald-300 border border-emerald-800">Đã Phê Duyệt</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full font-bold bg-red-950 text-red-300 border border-red-800">Bị Từ Chối</span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3 bg-slate-900 rounded-xl border border-slate-800">
                        <span class="text-slate-400 block mb-1">Đề tài hiện tại:</span>
                        <span class="font-bold text-slate-200">{{ $req->currentProject->name ?? 'N/A' }}</span>
                    </div>
                    <div class="p-3 bg-indigo-950/40 rounded-xl border border-indigo-800/60">
                        <span class="text-indigo-300 block mb-1">Đề tài xin chuyển sang:</span>
                        <span class="font-bold text-indigo-200">{{ $req->requestedProject->name ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="bg-slate-900/80 p-3.5 rounded-xl border border-slate-800 text-slate-300">
                    <strong class="text-slate-200">Lý do sinh viên đưa ra:</strong> {{ $req->reason }}
                </div>

                @if($req->status === 'pending')
                    <div class="pt-2 flex items-center gap-3">
                        <form action="{{ route('lecturer.change-requests.review', $req->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn phê duyệt cho sinh viên chuyển sang đề tài mới này?')">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-bold transition shadow-lg shadow-emerald-600/20">
                                Phê Duyệt Đổi Đề Tài
                            </button>
                        </form>

                        <button onclick="document.getElementById('reject-form-{{ $req->id }}').classList.toggle('hidden')" class="px-4 py-2 bg-red-600/20 text-red-300 hover:bg-red-600/30 border border-red-800 rounded-xl font-bold transition">
                            Từ Chối...
                        </button>
                    </div>

                    <form id="reject-form-{{ $req->id }}" action="{{ route('lecturer.change-requests.review', $req->id) }}" method="POST" class="hidden mt-3 p-4 bg-red-950/30 border border-red-800/80 rounded-xl space-y-3">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <div>
                            <label class="block font-medium text-red-200 mb-1">Lý do từ chối đơn xin đổi (*):</label>
                            <input type="text" name="rejection_reason" required placeholder="Nhập lý do chi tiết..." class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-slate-200 focus:outline-none focus:border-red-500">
                        </div>
                        <button type="submit" class="px-4 py-1.5 bg-red-600 hover:bg-red-500 text-white rounded-lg font-bold transition">
                            Xác Nhận Từ Chối
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="text-center text-slate-500 py-8">
                Chưa có đơn xin đổi đề tài nào gửi đến bạn.
            </div>
        @endforelse
    </div>
</div>
@endsection
