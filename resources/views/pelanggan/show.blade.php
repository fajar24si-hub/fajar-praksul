@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><strong>ID Pelanggan:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Nama:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->nama }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Email:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Telepon:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->telepon ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Alamat:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->alamat ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Status:</strong></div>
                    <div class="col-md-9">
                        <span class="badge bg-{{ $pelanggan->status == 'aktif' ? 'success' : 'secondary' }}">
                            {{ ucfirst($pelanggan->status) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Tanggal Daftar:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->created_at->format('d-m-Y H:i') }}</div>
                </div>
                <div class="row">
                    <div class="col-md-3"><strong>Terakhir Update:</strong></div>
                    <div class="col-md-9">{{ $pelanggan->updated_at->format('d-m-Y H:i') }}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="card-title">Aksi Cepat</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Pelanggan
                    </a>
                    <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit Data Ini
                    </a>
                    <form action="{{ route('pelanggan.destroy', $pelanggan) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Hapus pelanggan ini?')">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
