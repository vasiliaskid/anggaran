@extends('layouts.app')

@section('title', 'Pengguna — Pengaturan SIANGGAR')
@section('breadcrumb')
    <span>Pengaturan</span>
    <span>&rsaquo;</span>
    <span>Pengguna</span>
@endsection
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun operator dan administrator berdasarkan Username atau NIP')

@push('styles')
<style>
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 200px), 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }
    .form-group label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: #334155;
    }
    .form-group input, .form-group select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-family: inherit;
        font-size: 0.86rem;
        background: #f8fafc;
        outline: none;
    }
    .form-group input:focus, .form-group select:focus {
        background: #ffffff;
        border-color: #175cd3;
        box-shadow: 0 0 0 3px rgba(23, 92, 211, 0.1);
    }
    .table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    table.data-table {
        width: 100%;
        min-width: 560px;
        border-collapse: collapse;
        font-size: 0.85rem;
    }
    @media (max-width: 640px) {
        .form-group input, .form-group select { font-size: 16px; }
        .btn-submit-user { width: 100%; }
    }
    table.data-table th, table.data-table td {
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        text-align: left;
    }
    table.data-table tr:last-child td { border-bottom: none; }
    table.data-table th {
        background: #f8fafc;
        font-weight: 800;
        color: #334155;
    }
    .badge-role {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .badge-admin { background: #dbeafe; color: #1e40af; }
    .badge-operator { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <h2 class="card-title">Tambah Akun Baru</h2>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="username">Username / NIP</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required placeholder="Contoh: 197809231998031003">
                </div>
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Nama beserta gelar">
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" required placeholder="Minimal 6 karakter">
                </div>
                <div class="form-group">
                    <label for="role">Hak Akses</label>
                    <select id="role" name="role" required>
                        <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="opd">Perangkat Daerah (Opsional)</label>
                    <input type="text" id="opd" name="opd" value="{{ old('opd') }}" placeholder="Contoh: BPKPD">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-submit-user">Simpan Pengguna</button>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Akun Terdaftar ({{ $users->count() }})</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Username / NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Hak Akses</th>
                        <th>Perangkat Daerah</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><strong>{{ $user->username }}</strong></td>
                            <td>{{ $user->name }}</td>
                            <td>
                                <span class="badge-role {{ $user->isAdmin() ? 'badge-admin' : 'badge-operator' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>{{ $user->opd ?: '-' }}</td>
                            <td>
                                @if (auth()->id() !== $user->id)
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @else
                                    <span class="muted" style="font-size: 0.76rem; font-weight: 600;">Sedang Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
