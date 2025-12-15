@extends('layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Manajemen Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('header-action')
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Tambah Produk
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $p->kode_produk }}</strong></td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="{{ $p->stok < 10 ? 'text-danger fw-bold' : '' }}">
                                {{ $p->stok }}
                                @if($p->stok < 10)
                                    <small class="badge bg-warning">Stok Rendah</small>
                                @endif
                            </span>
                        </td>
                        <td>
                            @php
                                $statusColor = [
                                    'tersedia' => 'success',
                                    'habis' => 'danger',
                                    'preorder' => 'warning'
                                ][$p->status];
                            @endphp
                            <span class="badge bg-{{ $statusColor }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('produk.show', $p) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('produk.edit', $p) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('produk.destroy', $p) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus produk ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data produk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $produk->links() }}
        </div>
    </div>
</div>
@endsection
