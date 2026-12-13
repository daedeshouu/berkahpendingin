@extends('layouts.app')

@section('content')
<div class="container">
    <section class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="shop-crumb">Admin / Dashboard</div>
            <h1 class="page-title">Dashboard</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Produk</a>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-secondary">+ Kategori</a>
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary">Kelola Pesanan</a>
        </div>
    </section>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat">
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ $totalProduk }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat">
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">{{ $totalPesanan }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat accent">
                <div class="stat-label">Pesanan Baru (diproses)</div>
                <div class="stat-value">{{ $pesananBaru }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat">
                <div class="stat-label">Pendapatan (pesanan selesai)</div>
                <div class="stat-value sm">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Pesanan terbaru --}}
        <div class="col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="mb-0">Pesanan Terbaru</h3>
                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary btn-sm">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td>{{ $pesanan->kode }}</td>
                            <td>{{ $pesanan->user->name }}</td>
                            <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td>@include('_status', ['status' => $pesanan->status])</td>
                            <td><a href="{{ route('admin.pesanan.show', $pesanan) }}"
                                    class="btn btn-sm btn-info">Detail</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Status pesanan --}}
        <div class="col-lg-5">
            <h3 class="mb-2">Status Pesanan</h3>
            <div class="panel">
                @php
                $warnaStatus = ['diproses' => '#f2b84b', 'dikirim' => '#5aa9c9', 'selesai' => '#4c9a5b', 'dibatalkan' => '#d9695a'];
                $maksStatus = max(1, (int) $perStatus->max());
                @endphp
                @foreach ($warnaStatus as $status => $warna)
                @php $jml = $perStatus[$status] ?? 0; @endphp
                <div class="bar-row">
                    <span class="name">{{ ucfirst($status) }}</span>
                    <span class="track"><i
                            style="width: {{ ($jml / $maksStatus) * 100 }}%; background: {{ $warna }}"></i></span>
                    <span class="val">{{ $jml }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Stok menipis --}}
        <div class="col-lg-4">
            <h3 class="mb-2">Stok Menipis
                @if ($jumlahStokMenipis > 0)
                <span class="badge text-bg-danger align-middle fs-6">{{ $jumlahStokMenipis }}</span>
                @endif
            </h3>
            <div class="panel mini-list">
                @forelse ($stokMenipis as $produk)
                <div class="item">
                    <div>
                        <div class="p-name">{{ $produk->nama }}</div>
                        <div class="p-meta mb-0">{{ $produk->kategori->nama }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <span class="badge text-bg-{{ $produk->stok <= 0 ? 'danger' : 'warning' }}">
                            @if ($produk->stok <= 0) Habis @else Sisa @angka($produk->stok) {{ $produk->satuan }} @endif
                        </span>
                        <div><a href="{{ route('admin.produk.edit', $produk) }}" class="small">Isi stok</a></div>
                    </div>
                </div>
                @empty
                <p class="text-muted mb-0">Semua stok aman.</p>
                @endforelse
            </div>
        </div>

        {{-- Produk terlaris --}}
        <div class="col-lg-4">
            <h3 class="mb-2">Produk Terlaris</h3>
            <div class="panel mini-list">
                @forelse ($terlaris as $item)
                <div class="item">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rank">{{ $loop->iteration }}</span>
                        <span class="p-name">{{ $item->produk->nama }}</span>
                    </div>
                    <span class="text-muted small flex-shrink-0">@angka($item->terjual) terjual</span>
                </div>
                @empty
                <p class="text-muted mb-0">Belum ada penjualan.</p>
                @endforelse
            </div>
        </div>

        {{-- Produk per kategori --}}
        <div class="col-lg-4">
            <h3 class="mb-2">Produk per Kategori</h3>
            <div class="panel">
                @php $maksKategori = max(1, (int) $perKategori->max('produks_count')); @endphp
                @forelse ($perKategori as $kategori)
                <div class="bar-row">
                    <span class="name text-truncate" title="{{ $kategori->nama }}">{{ $kategori->nama }}</span>
                    <span class="track"><i
                            style="width: {{ ($kategori->produks_count / $maksKategori) * 100 }}%"></i></span>
                    <span class="val">{{ $kategori->produks_count }}</span>
                </div>
                @empty
                <p class="text-muted mb-0">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection