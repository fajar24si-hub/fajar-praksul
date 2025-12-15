<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    /**
     * Menampilkan daftar produk
     */
    public function index()
    {
        $produk = Produk::latest()->paginate(10);
        return view('produk.index', compact('produk'));
    }

    /**
     * Menampilkan form tambah produk
     */
    public function create()
    {
        $kategori = ['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Alat Tulis', 'Kesehatan', 'Olahraga', 'Lainnya'];
        return view('produk.create', compact('kategori'));
    }

    /**
     * Menyimpan produk baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_produk' => 'required|string|max:20|unique:produk,kode_produk',
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,preorder',
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi',
            'kode_produk.unique' => 'Kode produk sudah digunakan',
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'stok.required' => 'Stok wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Produk::create($validator->validated());

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail produk
     */
    public function show(Produk $produk)
    {
        return view('produk.show', compact('produk'));
    }

    /**
     * Menampilkan form edit produk
     */
    public function edit(Produk $produk)
    {
        $kategori = ['Elektronik', 'Pakaian', 'Makanan', 'Minuman', 'Alat Tulis', 'Kesehatan', 'Olahraga', 'Lainnya'];
        return view('produk.edit', compact('produk', 'kategori'));
    }

    /**
     * Memperbarui data produk
     */
    public function update(Request $request, Produk $produk)
    {
        $validator = Validator::make($request->all(), [
            'kode_produk' => 'required|string|max:20|unique:produk,kode_produk,' . $produk->id,
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:tersedia,habis,preorder',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $produk->update($validator->validated());

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus produk
     */
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
