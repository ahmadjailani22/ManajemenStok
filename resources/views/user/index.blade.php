@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Manajemen User</li>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users mr-1"></i> Daftar User</h3>
        <div class="card-tools">
            <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah User
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th class="text-center">Role</th>
                    <th>Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td>{{ $users->firstItem() + $index }}</td>
                    <td>
                        <strong>{{ $user->username }}</strong>
                        @if($user->id_user === Auth::user()->id_user)
                            <span class="badge badge-info ml-1">Anda</span>
                        @endif
                    </td>
                    <td>{{ $user->nama_lengkap }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td class="text-center">
                        @if($user->role === 'admin')
                            <span class="badge badge-danger">Admin</span>
                        @elseif($user->role === 'manager')
                            <span class="badge badge-warning">Manager</span>
                        @else
                            <span class="badge badge-secondary">Staff</span>
                        @endif
                    </td>
                    <td>
                        <small>{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</small>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('user.edit', $user->id_user) }}"
                           class="btn btn-warning btn-xs" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-info btn-xs btn-reset"
                            title="Reset Password"
                            data-id="{{ $user->id_user }}"
                            data-nama="{{ $user->nama_lengkap }}"
                            data-toggle="modal" data-target="#modalReset">
                            <i class="fas fa-key"></i>
                        </button>
                        @if($user->id_user !== Auth::user()->id_user)
                        <form action="{{ route('user.destroy', $user->id_user) }}"
                              method="POST" style="display:inline"
                              onsubmit="return confirm('Hapus user {{ $user->nama_lengkap }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $users->links() }}
    </div>
</div>

{{-- Modal Reset Password --}}
<div class="modal fade" id="modalReset" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="formReset" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p>Reset password untuk: <strong id="namaUserReset">-</strong></p>
                    <div class="form-group">
                        <label>Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Minimal 6 karakter" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Ulangi password" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-key mr-1"></i> Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-reset').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id   = this.dataset.id;
            const nama = this.dataset.nama;
            document.getElementById('namaUserReset').textContent = nama;
            document.getElementById('formReset').action = '/user/' + id + '/reset-password';
        });
    });
</script>
@endpush