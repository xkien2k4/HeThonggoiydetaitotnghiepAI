@extends('layouts.app')

@section('title', 'Lịch Sử Hoạt Động Hệ Thống')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Lịch Sử Hoạt Động (Activity Logs)</h1>
            <p class="text-xs text-slate-400 mt-1">Ghi nhận các thao tác quan trọng từ tất cả người dùng trong hệ thống.</p>
        </div>

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.reset-demo-data') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn khôi phục lại dữ liệu Demo ban đầu?')">
                @csrf
                <button type="submit" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-amber-600/20 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Khôi Phục Dữ Liệu Demo</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
        <form method="GET" action="{{ route('admin.activity-logs') }}" class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs">
            <div>
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm người dùng, thao tác..." class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-xl text-slate-200 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <select name="module" class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-xl text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Tất cả Phân hệ (Module)</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ request('module') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="action" class="w-full px-3 py-2 bg-slate-800 border border-slate-700 rounded-xl text-slate-200 focus:outline-none focus:border-indigo-500">
                    <option value="">Tất cả Hành động (Action)</option>
                    @foreach($actions as $a)
                        <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold transition">
                    Lọc Nhật Ký
                </button>
                <a href="{{ route('admin.activity-logs') }}" class="px-3 py-2 bg-slate-800 text-slate-400 hover:text-white rounded-xl transition">
                    Xóa
                </a>
            </div>
        </form>
    </div>

    <!-- Activity Log Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 uppercase text-[11px] text-slate-400 border-b border-slate-700">
                    <tr>
                        <th class="p-4">Thời Gian</th>
                        <th class="p-4">Người Thực Hiện</th>
                        <th class="p-4">Phân Hệ</th>
                        <th class="p-4">Hành Động</th>
                        <th class="p-4">Nội Dung Chi Tiết</th>
                        <th class="p-4">Địa Chỉ IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 whitespace-nowrap text-slate-400 font-mono">
                                {{ $log->created_at->format('H:i:s d/m/Y') }}
                            </td>
                            <td class="p-4 whitespace-nowrap font-medium text-white">
                                {{ $log->user ? $log->user->name : 'Hệ thống' }}
                                @if($log->user)
                                    <span class="block text-[10px] text-slate-400">{{ $log->user->email }} ({{ $log->user->role }})</span>
                                @endif
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md font-semibold text-[10px] bg-slate-800 text-slate-300 border border-slate-700">
                                    {{ $log->module }}
                                </span>
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md font-bold text-[10px] bg-indigo-950 text-indigo-300 border border-indigo-800">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-200">
                                {{ $log->description }}
                            </td>
                            <td class="p-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">
                                {{ $log->ip_address }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500">
                                Chưa có nhật ký hoạt động nào ghi nhận.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
