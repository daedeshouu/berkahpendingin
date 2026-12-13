@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Admin / Pesanan / Detail</div>
            <h1 class="page-title">{{ $pesanan->kode }}</h1>
        </section>

        @include('admin._alert')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->details as $detail)
                                <tr>
                                    <td>{{ $detail->produk->nama }}</td>
                                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td>@angka($detail->jumlah) {{ $detail->produk->satuan }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel mb-3">
                    <div>@include('_status', ['status' => $pesanan->status])</div>
                    <dl class="info-list mb-0">
                        <dt>Pelanggan</dt>
                        <dd>{{ $pesanan->user->name }}<br><small class="text-muted">{{ $pesanan->user->email }}</small></dd>
                        <dt>Tanggal</dt>
                        <dd>{{ $pesanan->created_at->format('d/m/Y H:i') }}</dd>
                        <dt>Alamat pengiriman</dt>
                        <dd>{{ $pesanan->alamat_pengiriman }}</dd>
                        <dt>Catatan</dt>
                        <dd>{{ $pesanan->catatan ?? '-' }}</dd>
                        <dt>Total</dt>
                        <dd class="summary-total">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</dd>
                    </dl>
                </div>

                @if ($pesanan->status !== 'dibatalkan')
                    <div class="panel mb-3">
                        <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST"
                            onsubmit="return confirm('Yakin mengubah status pesanan?')">
                            @csrf @method('PUT')
                            <label class="form-label">Ubah status</label>
                            <select name="status" class="form-select mb-3">
                                @foreach (['diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                                    <option value="{{ $s }}" @selected($pesanan->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-primary w-100">Update Status</button>
                        </form>
                    </div>
                @endif

                <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection