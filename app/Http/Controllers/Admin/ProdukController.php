<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function rules(Request $request): array
    {
        $desimal = $request->boolean('boleh_desimal');

        return [
            'kategori_id' => 'required|exists:kategoris,id',
            'nama'        => 'required|string|max:150',
            'ketebalan'   => 'nullable|numeric|min:0.15|max:1.60',
            'satuan'      => 'required|string|max:30',
            'harga'       => 'required|integer|min:0',
            'stok'        => ['required', 'numeric', 'min:0', $desimal ? 'decimal:0,1' : 'integer'],
            'deskripsi'   => 'nullable|string|max:1000',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $produks = Produk::with('kategori')
            ->when($request->q, fn ($query, $q) => $query->where('nama', 'like', "%{$q}%"))
            ->when($request->kategori, fn ($query, $k) => $query->where('kategori_id', $k))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama')->get();

        return view('admin.produk.index', compact('produks', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));
        $data['boleh_desimal'] = $request->boolean('boleh_desimal');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules($request));
        $data['boleh_desimal'] = $request->boolean('boleh_desimal');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->detailPesanans()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena sudah ada di data pesanan.');
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}