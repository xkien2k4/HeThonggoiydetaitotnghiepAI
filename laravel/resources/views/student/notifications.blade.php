@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold text-white mb-3"><i class="fa-solid fa-bell text-primary me-2"></i> Danh Sách Thông Báo</h4>

    @forelse($notifications as $n)
        <div class="p-3 bg-dark rounded border border-secondary mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-white mb-1">{{ $n->title }}</h6>
                <span class="micro text-muted">{{ $n->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-light small mb-0">{{ $n->message }}</p>
        </div>
    @empty
        <div class="text-center text-muted py-4">Bạn không có thông báo nào mới.</div>
    @endforelse
</div>
@endsection
