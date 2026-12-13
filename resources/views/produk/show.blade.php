@extends('layouts.app')

@section('content')
@php $habis = $produk->stok <= 0; @endphp
    <div class="container">
    <div class="shop-crumb mb-3">
        <a href="{{ route('katalog') }}" class="text-reset">Katalog</a> /
        <a href="{{ route('katalog', ['kategori' => $produk->kategori_id]) }}" class="text-reset">{{ $produk->kategori->nama }}</a> /
        {{ $produk->nama }}
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="detail-media">
                @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
                @elseif ($produk->ketebalan)
                <span class="ph">&Oslash; {{ number_format($produk->ketebalan, 2) }}</span>
                @else
                <span class="ph">{{ mb_strtoupper(mb_substr($produk->nama, 0, 2)) }}</span>
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <div class="panel">
                <span class="badge text-bg-secondary mb-2">{{ $produk->kategori->nama }}</span>
                <h1 class="detail-title">{{ $produk->nama }}</h1>

                <div class="detail-price">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    <small class="text-muted fs-6 fw-normal">/ {{ $produk->satuan }}</small>
                </div>

                <div class="mb-3">
                    @if ($habis)
                    <span class="badge text-bg-danger">Stok habis</span>
                    @elseif ($produk->stok <= 5)
                        <span class="badge text-bg-warning">Stok tinggal @angka($produk->stok) {{ $produk->satuan }}</span>
                        @else
                        <span class="badge text-bg-success">Tersedia: @angka($produk->stok) {{ $produk->satuan }}</span>
                        @endif
                </div>

                <dl class="info-list">
                    <dt>Kategori</dt>
                    <dd>{{ $produk->kategori->nama }}</dd>

                    @if ($produk->ketebalan)
                    <dt>Ketebalan</dt>
                    <dd>{{ number_format($produk->ketebalan, 2) }} mm</dd>
                    @endif

                    <dt>Satuan</dt>
                    <dd>{{ $produk->satuan }}</dd>

                    @if ($produk->boleh_desimal)
                    <dt>Pembelian</dt>
                    <dd>Boleh pecahan (kelipatan 0,1 {{ $produk->satuan }})</dd>
                    @endif

                    <dt>Deskripsi</dt>
                    <dd>{!! $produk->deskripsi ? nl2br(e($produk->deskripsi)) : '<span class="text-muted">Belum ada deskripsi.</span>' !!}</dd>
                </dl>

                <div class="mt-4">
                    @if ($habis)
                    <button class="btn btn-secondary" disabled>Stok habis</button>
                    @else
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-primary">Login untuk memesan</a>
                    @else
                    @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-secondary">Edit produk</a>
                    @else
                    <form action="{{ route('keranjang.tambah', $produk) }}" method="POST"
                        class="d-flex flex-wrap align-items-center gap-3">
                        @csrf
                        <div class="qty-stepper">
                            <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                            <input type="number" name="jumlah" id="detailQty" value="1"
                                min="{{ $produk->boleh_desimal ? '0.1' : '1' }}"
                                step="{{ $produk->boleh_desimal ? '0.1' : '1' }}"
                                max="{{ (float) $produk->stok }}"
                                data-harga="{{ (int) $produk->harga }}"
                                data-stok="{{ (float) $produk->stok }}"
                                data-desimal="{{ $produk->boleh_desimal ? 1 : 0 }}">
                            <button type="button" data-step="1" aria-label="Tambah">+</button>
                            <span class="text-muted small">{{ $produk->satuan }}</span>
                        </div>
                        <button class="btn btn-primary">+ Tambah ke Keranjang</button>
                    </form>
                    <div class="form-text" id="detailSubtotal"></div>
                    @endif
                    @endguest
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($terkait->isNotEmpty())
    <h3 class="mt-5 mb-3">Produk Terkait</h3>
    <div class="row g-3">
        @foreach ($terkait as $item)
        <div class="col-6 col-md-3">
            @include('_produk_card', ['produk' => $item])
        </div>
        @endforeach
    </div>
    @endif
    </div>

    @include('_qty_modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var input = document.getElementById('detailQty');
            if (!input) {
                return;
            }

            var harga = parseInt(input.dataset.harga, 10);
            var stok = parseFloat(input.dataset.stok);
            var desimal = input.dataset.desimal === '1';
            var langkah = desimal ? 0.1 : 1;
            var sub = document.getElementById('detailSubtotal');

            function bulat(v) {
                return desimal ? Math.round(v * 10) / 10 : Math.round(v);
            }

            function rupiah(n) {
                return 'Rp ' + Math.round(n).toLocaleString('id-ID');
            }

            function nilai() {
                var v = parseFloat(input.value);
                return isNaN(v) ? 0 : v;
            }

            function tampil() {
                var v = nilai();
                sub.textContent = v >= langkah ? 'Subtotal: ' + rupiah(v * harga) : '';
            }

            function batasi() {
                var v = bulat(nilai());
                if (v < langkah) {
                    v = langkah;
                }
                if (v > stok) {
                    v = stok;
                    tampilToast('Stok hanya tersisa ' + stok.toLocaleString('id-ID') + '.', 'error');
                }
                input.value = v;
                tampil();
            }

            document.querySelectorAll('[data-step]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    input.value = bulat(nilai() + parseInt(this.dataset.step, 10) * langkah);
                    batasi();
                });
            });
            input.addEventListener('input', tampil);
            input.addEventListener('change', batasi);
            tampil();
        });
    </script>
    @endsection