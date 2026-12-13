<div class="modal fade" id="qtyModal" tabindex="-1" aria-labelledby="qtyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <form id="qtyForm" method="POST" action="">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="qtyModalLabel">Tambah ke keranjang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="fw-semibold" id="qtyNama"></div>
                    <div class="text-muted small mb-3">
                        <span id="qtyHarga"></span> &middot; stok <span id="qtyStok"></span>
                    </div>

                    <label class="form-label req">Jumlah</label>
                    <div class="qty-stepper">
                        <button type="button" id="qtyMinus" aria-label="Kurangi">&minus;</button>
                        <input type="number" name="jumlah" id="qtyInput" value="1" min="1" step="1">
                        <button type="button" id="qtyPlus" aria-label="Tambah">+</button>
                        <span class="text-muted small" id="qtySatuan"></span>
                    </div>
                    <div class="form-text" id="qtyBantuan"></div>
                    <div class="form-text" id="qtySubtotal"></div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('qtyModal');
        var form = document.getElementById('qtyForm');
        var input = document.getElementById('qtyInput');
        var subtotal = document.getElementById('qtySubtotal');
        var harga = 0, stok = 1, desimal = false, langkah = 1;

        function bulat(v) { return desimal ? Math.round(v * 10) / 10 : Math.round(v); }
        function teks(n) { return n.toLocaleString('id-ID', { maximumFractionDigits: 1 }); }
        function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
        function nilai() { var v = parseFloat(input.value); return isNaN(v) ? 0 : v; }

        function tampilSubtotal() {
            var v = nilai();
            subtotal.textContent = v >= langkah ? 'Subtotal: ' + rupiah(v * harga) : '';
        }

        function batasi() {
            var v = bulat(nilai());
            if (v < langkah) { v = langkah; }
            if (v > stok) {
                v = stok;
                tampilToast('Stok hanya tersisa ' + teks(stok) + '.', 'error');
            }
            input.value = v;
            tampilSubtotal();
        }

        modal.addEventListener('show.bs.modal', function (e) {
            var t = e.relatedTarget;
            form.action = t.dataset.action;
            harga = parseInt(t.dataset.harga, 10);
            stok = parseFloat(t.dataset.stok);
            desimal = t.dataset.desimal === '1';
            langkah = desimal ? 0.1 : 1;

            document.getElementById('qtyNama').textContent = t.dataset.nama;
            document.getElementById('qtyHarga').textContent = rupiah(harga) + ' / ' + t.dataset.satuan;
            document.getElementById('qtyStok').textContent = teks(stok) + ' ' + t.dataset.satuan;
            document.getElementById('qtySatuan').textContent = t.dataset.satuan;
            document.getElementById('qtyBantuan').textContent = desimal ? 'Boleh pecahan, kelipatan 0,1 (contoh: 5,2).' : '';

            input.min = langkah;
            input.step = langkah;
            input.max = stok;
            input.value = 1;
            tampilSubtotal();
        });

        modal.addEventListener('shown.bs.modal', function () {
            input.focus();
            input.select();
        });

        document.getElementById('qtyMinus').addEventListener('click', function () {
            input.value = Math.max(langkah, bulat(nilai() - langkah));
            tampilSubtotal();
        });
        document.getElementById('qtyPlus').addEventListener('click', function () {
            input.value = bulat(nilai() + langkah);
            batasi();
        });
        input.addEventListener('input', tampilSubtotal);
        input.addEventListener('change', batasi);
        form.addEventListener('submit', batasi);
    });
</script>