@extends('layouts.admin', ['title' => 'NeoMart Admin - Nguoi dung'])

@section('content')
    <div class="d-flex flex-wrap justify-content-between gap-3 align-items-start mb-4">
        <div>
            <p class="text-uppercase text-secondary small fw-semibold mb-2">Quan tri nguoi dung</p>
            <h1 class="h2 fw-bold mb-1">Tai khoan trong he thong</h1>
            <p class="text-secondary mb-0">Theo doi nguoi dung dang hoat dong va cap nhat trang thai tai khoan khi can.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="soft-surface rounded-4 p-3">
                <div class="small text-secondary">Dang hoat dong</div>
                <div class="fs-4 fw-bold">{{ $activeCount }}</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="soft-surface rounded-4 p-3">
                <div class="small text-secondary">Tam khoa</div>
                <div class="fs-4 fw-bold">{{ $lockedCount }}</div>
            </div>
        </div>
    </div>

    <div class="surface rounded-4 p-3 p-lg-4 mb-4">
        <form class="row g-3 align-items-end">
            <div class="col-lg-9">
                <label class="form-label" for="search">Tim nguoi dung</label>
                <input class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Ten, email hoac so dien thoai">
            </div>
            <div class="col-lg-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Tim</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Bo loc</a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="surface rounded-4 p-4 h-100">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nguoi dung</th>
                                <th>Lien he</th>
                                <th>Vai tro</th>
                                <th>Trang thai</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="small text-secondary">ID {{ $user->id }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $user->email }}</div>
                                        <div class="small text-secondary">{{ $user->phone ?: 'Chua cap nhat' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light border">{{ $user->role?->name ?? 'Chua gan' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $user->status === 'active' ? 'Dang hoat dong' : 'Tam khoa' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.index', ['user' => $user->id]) }}">Sua</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">Chua co nguoi dung nao.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="surface rounded-4 p-4">
                <h2 class="h4 fw-bold mb-3">{{ $editing ? 'Cap nhat nguoi dung' : 'Chon nguoi dung de sua' }}</h2>

                @if ($editing)
                    <form method="post" action="{{ route('admin.users.update', $editing) }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label class="form-label" for="name">Ho ten</label>
                            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $editing->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $editing->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">So dien thoai</label>
                            <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $editing->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="status">Trang thai</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" @selected(old('status', $editing->status) === 'active')>Dang hoat dong</option>
                                <option value="locked" @selected(old('status', $editing->status) === 'locked')>Tam khoa</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" type="submit">Luu thay doi</button>
                            <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Huy</a>
                        </div>
                    </form>
                @else
                    <div class="soft-surface rounded-4 p-3 text-secondary">
                        Chon mot tai khoan o bang ben trai de cap nhat ho ten, lien he va trang thai.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
