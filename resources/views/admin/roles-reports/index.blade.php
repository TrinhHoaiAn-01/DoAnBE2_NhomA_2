@extends('layouts.admin', ['title' => 'NeoMart Admin - Phan quyen'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start mb-4">
        <div>
            <p class="text-uppercase text-secondary small fw-semibold mb-2">Phan quyen vai tro</p>
            <h1 class="h2 fw-bold mb-1">Cau hinh vai tro he thong</h1>
            <p class="text-secondary mb-0">Theo doi nhom quyen co trong he thong va so tai khoan dang duoc gan vao tung nhom.</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($roles as $role)
            <div class="col-md-6 col-xl-4">
                <div class="surface rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <div class="small text-secondary text-uppercase">{{ $role->code }}</div>
                            <h2 class="h4 fw-bold mb-1">{{ $role->name }}</h2>
                        </div>
                        <span class="badge {{ $role->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $role->is_active ? 'Dang dung' : 'Tam tat' }}
                        </span>
                    </div>
                    <p class="text-secondary">{{ $role->description }}</p>
                    <div class="soft-surface rounded-4 p-3">
                        <div class="small text-secondary">So nguoi dung dang gan</div>
                        <div class="fs-4 fw-bold">{{ $role->users_count }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
