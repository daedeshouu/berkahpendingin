@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Data Pesanan</h3>
        @include('admin._alert')

        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari kode atau nama pelanggan...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (['diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-secondary">Cari</button></div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="width:90px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr>
                            <td>{{ $pesanan->kode }}</td>
                            <td>{{ $pesanan->user->name }}</td>
                            <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td>@include('_status', ['status' => $pesanan->status])</td>
                            <td><a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pesanans->links() }}
    </div>
@endsection