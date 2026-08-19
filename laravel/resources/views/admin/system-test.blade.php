@extends('layouts.app')

@section('title', 'Kiem Tra He Thong Automated Test (32 Checks)')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                <span>Trình Kiểm Tra Toàn Diện Hệ Thống</span>
                <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $allPassed ? 'bg-emerald-950 text-emerald-300 border border-emerald-800' : 'bg-amber-950 text-amber-300 border border-amber-800' }}">
                    {{ $passedCount }}/{{ $totalCount }} PASSED
                </span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Tự động chạy 32 bài test kiểm tra Ràng buộc Nghiệp vụ, RoleMiddleware, Match Score AI, Status Project, Activity Logs.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.system-test') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-indigo-600/20 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Chạy Lại Test</span>
            </a>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
        <div class="flex justify-between text-xs font-bold">
            <span class="text-slate-300">Tỷ Lệ Đạt Yêu Cầu Chức Năng:</span>
            <span class="text-indigo-400">{{ round(($passedCount / $totalCount) * 100) }}%</span>
        </div>
        <div class="w-full h-3 bg-slate-800 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-emerald-500 to-indigo-500 transition-all duration-500" style="width: {{ ($passedCount / $totalCount) * 100 }}%"></div>
        </div>
    </div>

    <!-- Test Results Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        @foreach($tests as $test)
            <div class="p-4 rounded-xl border {{ $test['passed'] ? 'bg-slate-900/90 border-slate-800' : 'bg-red-950/30 border-red-800' }} flex items-start justify-between gap-3 shadow-md">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-800 text-slate-400">
                            {{ $test['category'] }}
                        </span>
                        <span class="font-bold text-slate-200">Test #{{ $test['id'] }}</span>
                    </div>
                    <div class="font-medium text-white">{{ $test['name'] }}</div>
                </div>

                <div>
                    @if($test['passed'])
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-emerald-950 text-emerald-300 border border-emerald-800 flex items-center gap-1">
                            ✓ PASSED
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold bg-red-950 text-red-300 border border-red-800 flex items-center gap-1">
                            ✗ FAILED
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
