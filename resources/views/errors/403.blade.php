@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('page-title', 'Akses Ditolak')

@section('content')
<div class="text-center py-5">
    <i class="fas fa-lock fa-5x text-danger mb-4"></i>
    <h2 class="text-danger">403 - Akses Ditolak</h2>
    <p class="text-muted mb-4">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="fas fa-home mr-1"></i> Kembali ke Dashboard
    </a>
</div>
@endsection