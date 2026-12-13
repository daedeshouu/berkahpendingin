@extends('layouts.app')

@section('content')
<div class="container">
    <section class="page-head">
        <div class="shop-crumb">Toko / Keranjang</div>
        <h1 class="page-title">Keranjang</h1>
    </section>

    @include('admin._alert')
    <div id="cart-msg" class="alert alert-danger d-none"></div>

    @if ($items->isEmpty())
    <div class="panel text-center py-5">
        <p class="text-muted mb-3">Keranjang masih kosong.</p>
        <a href="{{ route('katalog') }}" class="btn btn-primary">Lihat katalog</a>
    </div>
    @else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                @foreach ($items as $item)
                <div class="cart-row">
                    <div class="cart-thumb">
                        @if ($item['produk']->gambar)
                        <img src="{{ asset('storage/' . $item['produk']->gambar) }}" alt="{{ $item['produk']->nama }}">
                        @elseif ($item['produk']->ketebalan)
                        &Oslash;
                        @else
                        {{ mb_strtoupper(mb_substr($item['produk']->nama, 0, 2)) }}
                        @endif
                    </div>

                    <div class="cart-info">
                        <div class="p-name">{{ $item['produk']->nama }}</div>
                        <div class="p-meta mb-0">
                            Rp {{ number_format($item['produk']->harga, 0, ',', '.') }} / {{ $item['produk']->satuan }}
                            &middot; stok @angka($item['produk']->stok)
                        </div>
                    </div>

                    <form action="{{ route('keranjang.update', $item['produk']) }}" method="POST" class="cart-qty">
                        @csrf @method('PATCH')
                        <input type="number" name="jumlah" value="{{ (float) $item['jumlah'] }}"
                            min="{{ $item['produk']->boleh_desimal ? '0.1' : '1' }}"
                            step="{{ $item['produk']->boleh_desimal ? '0.1' : '1' }}"
                            max="{{ (float) $item['produk']->stok }}"
                            class="form-control form-control-sm" aria-label="Jumlah">
                        <span class="small text-muted">{{ $item['produk']->satuan }}</span>
                    </form>

                    <div class="cart-sub">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>

                    <form action="{{ route('keranjang.hapus', $item['produk']) }}" method="POST"
                        onsubmit="return confirm('Hapus produk dari keranjang?')">
                        @csrf @method('DELETE')
                        <button class="cart-del" aria-label="Hapus">&times;</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <div class="filter-title mb-2">Ringkasan</div>
                <div class="summary-row">
                    <span class="text-muted">Jumlah jenis produk</span>
                    <span>{{ $items->count() }}</span>
                </div>
                <div class="summary-row mb-3">
                    <span class="text-muted">Total</span>
                    <span class="summary-total" id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('pesanan.store') }}" method="POST">
                    @csrf
                    <p class="form-note">Tanda <b>*</b> wajib diisi.</p>
                    <div class="mb-3">
                        <label class="form-label req">Alamat pengiriman</label>
                        <textarea name="alamat_pengiriman" rows="3"
                            class="form-control @error('alamat_pengiriman') is-invalid @enderror">{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan <span class="opt">(opsional)</span></label>
                        <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">Buat Pesanan</button>
                        <a href="{{ route('katalog') }}" class="btn btn-secondary">Lanjut Belanja</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    document.querySelectorAll('.cart-qty').forEach(function(form) {
        const input = form.querySelector('input[name="jumlah"]');
        const subEl = form.closest('.cart-row').querySelector('.cart-sub');
        const pesan = document.getElementById('cart-msg');
        let terakhir = input.value;
        let timer;

        input.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(kirim, 400);
        });

        async function kirim() {
            const nilai = parseFloat(input.value);
            if (!nilai || nilai <= 0) {
                return;
            } // tunggu sampai nilainya valid

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form),
                });
                const data = await res.json();

                if (!res.ok) {
                    pesan.textContent = data.message || 'Jumlah tidak valid.';
                    pesan.classList.remove('d-none');
                    input.value = terakhir;
                    return;
                }

                pesan.classList.add('d-none');
                terakhir = input.value;
                subEl.textContent = data.subtotal;
                document.getElementById('cart-total').textContent = data.total;
            } catch (e) {
                input.value = terakhir;
            }
        }
    });
</script>
@endsection