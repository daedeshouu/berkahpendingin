@php $habis = $produk->stok <= 0; @endphp
<div class="p-card {{ $habis ? 'out' : '' }}">
    <a href="{{ route('produk.show', $produk) }}" class="p-media">
        @if ($produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
        @elseif ($produk->ketebalan)
            <span class="ph">&Oslash; {{ number_format($produk->ketebalan, 2) }}</span>
        @else
            <span class="ph">{{ mb_strtoupper(mb_substr($produk->nama, 0, 2)) }}</span>
        @endif
    </a>

    <div class="p-body">
        <h6 class="p-name">
            <a href="{{ route('produk.show', $produk) }}" class="text-reset text-decoration-none">{{ $produk->nama }}</a>
        </h6>
        <p class="p-meta">{{ $produk->kategori->nama }}, {{ $produk->satuan }}</p>

        <div class="p-foot">
            <div>
                <span class="p-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                <span class="p-stock">
                    @if ($habis)
                        Stok habis
                    @else
                        Stok @angka($produk->stok) {{ $produk->satuan }}
                    @endif
                </span>
            </div>

            @if ($habis)
                <span class="add-btn off" aria-label="Stok habis"></span>
            @else
                @guest
                    <a href="{{ route('login') }}" class="add-btn" aria-label="Login untuk memesan">+</a>
                @else
                    @if (Auth::user()->role !== 'admin')
                        <button type="button" class="add-btn" aria-label="Tambah ke keranjang"
                            data-bs-toggle="modal" data-bs-target="#qtyModal"
                            data-action="{{ route('keranjang.tambah', $produk) }}"
                            data-nama="{{ $produk->nama }}"
                            data-harga="{{ $produk->harga }}"
                            data-stok="{{ (float) $produk->stok }}"
                            data-satuan="{{ $produk->satuan }}"
                            data-desimal="{{ $produk->boleh_desimal ? 1 : 0 }}">+</button>
                    @endif
                @endguest
            @endif
        </div>
    </div>
</div>