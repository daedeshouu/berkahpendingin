@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Pesanan Saya</h3>
        @include('admin._alert')

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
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
                            <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td>@include('_status', ['status' => $pesanan->status])</td>
                            <td><a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pesanans->links() }}
    </div>
@endsection