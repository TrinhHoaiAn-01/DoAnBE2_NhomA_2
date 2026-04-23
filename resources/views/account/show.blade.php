@extends('layouts.app', ['title' => 'Tai khoan NeoMart'])

@section('content')
    <div class="row g-4">
        <div class="col-xl-4">
            <div class="surface rounded-4 p-4 h-100">
                <div class="text-center">
                    <img class="rounded-circle border mb-3" src="{{ $user->avatar_url ?: 'https://placehold.co/160x160?text=User' }}" alt="{{ $user->name }}" width="120" height="120" style="object-fit: cover">
                    <h1 class="h3 fw-bold mb-1">{{ $user->name }}</h1>
                    <p class="text-secondary mb-3">{{ $user->email }}</p>
                    <span class="badge text-bg-success">{{ $user->status === 'active' ? 'Dang hoat dong' : 'Tam khoa' }}</span>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="surface rounded-4 p-4">
                <p class="text-uppercase small text-secondary fw-semibold mb-2">Ho so nguoi dung</p>
                <h2 class="h3 fw-bold mb-4">Cap nhat thong tin ca nhan</h2>

                <form method="post" action="{{ route('account.update') }}">
                    @csrf
                    @method('put')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Ho ten</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">So dien thoai</label>
                            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="avatar_url">Avatar URL</label>
                            <input class="form-control @error('avatar_url') is-invalid @enderror" id="avatar_url" name="avatar_url" value="{{ old('avatar_url', $user->avatar_url) }}">
                            @error('avatar_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Mat khau moi</label>
                            <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password">
                            <div class="form-text">De trong neu ban chua muon doi mat khau.</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Nhap lai mat khau moi</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password">
                        </div>
                    </div>

                    <button class="btn btn-primary mt-4" type="submit">Luu thong tin</button>
                </form>
            </div>
        </div>
    </div>
@endsection
