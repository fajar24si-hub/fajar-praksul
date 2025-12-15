@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Produk</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Kode Produk:</strong></div>
                    <div class="col-md-9">
                        <span class="badge bg-primary">{{ $produk->kode_produk }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Nama Produk:</strong></div>
                    <div class="col-md-9"><h5>{{ $produk->nama_produk }}</h5></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Kategori:</strong></div>
                    <div class="col-md-9">{{ $produk->kategori }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Harga:</strong></div>
                    <div class="col-md-9">
                        <h4 class="text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Stok:</strong></div>
                    <div class="col-md-9">
                        <span class="{{ $produk->stok < 10 ? 'text-danger fw-bold' : 'text-success fw-bold' }}">
                            {{ $produk->stok }} unit
                        </span>
                        @if($produk->stok < 10)
                            <span class="badge bg-warning ms-2">Stok Rendah</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Status:</strong></div>
                    <div class="col-md-9">
                        @php
                            $statusColor = [
                                'tersedia' => 'success',
                                'habis' => 'danger',
                                'preorder' => 'warning'
                            ][$produk->status];
                        @endphp
                        <span class="badge bg-{{ $statusColor }}">
                            {{ ucfirst($produk->status) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Deskripsi:</strong></div>
                    <div class="col-md-9">
                        {{ $produk->deskripsi ?? 'Tidak ada deskripsi' }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Tanggal Dibuat:</strong></div>
                    <div class="col-md-9">{{ $produk->created_at->format('d-m-Y H:i') }}</div>
                </div>
                <div class="row">
                    <div class="col-md-3"><strong>Terakhir Update:</strong></div>
                    <div class="col-md-9">{{ $produk->updated_at->format('d-m-Y H:i') }}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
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
                    <a href="{{ route('produk.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Produk
                    </a>
                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit Produk Ini
                    </a>
                    <form action="{{ route('produk.destroy', $produk) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Hapus produk ini?')">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
