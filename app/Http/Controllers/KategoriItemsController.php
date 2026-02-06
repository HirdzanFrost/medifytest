<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem; // Model untuk tabel kategoris
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index()
    {
        // Menampilkan halaman utama daftar kategori
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        // Filter hanya untuk Nama dan Kode Kategori
        $kode = $request->kode;
        $nama = $request->nama;

        $query = KategoriItem::query();

        if (!empty($kode)) $query->where('kode', $kode);
        if (!empty($nama)) $query->where('nama', 'LIKE', '%' . $nama . '%');

        $data = $query->select('id', 'kode', 'nama')->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => 200,
            'data' => $data
        ]);
    }

    public function formView($method, $id = 0)
    {
        // Logika form tambah atau edit kategori
        if ($method == 'new') {
            $kategori = new KategoriItem;
        } else {
            $kategori = KategoriItem::findOrFail($id);
        }
        
        $data['item'] = $kategori;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($id)
    {
        // Dan menampilkan LIST ITEM yang masuk dalam kategori ini
        $data['data'] = KategoriItem::with('items')->findOrFail($id);
        
        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        // Validasi: Nama dan Kode wajib diisi
        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:kategoris,kode,' . $id
        ]);

        if ($method == 'new') {
            $kategori = new KategoriItem;
        } else {
            $kategori = KategoriItem::findOrFail($id);
        }

        $kategori->nama = $request->nama;
        $kategori->kode = $request->kode;
        $kategori->save();

        return redirect('kategori-items')->with('success', 'Kategori berhasil disimpan');
    }

    public function delete($id)
    {
        $kategori = KategoriItem::findOrFail($id);

        if ($kategori->items()->count() > 0) {
            return redirect('kategori-items')->with('error', 'Gagal menghapus! Kategori ini masih terhubung dengan ' . $kategori->items()->count() . ' Master Item.');
        }

        $kategori->delete(); 
        return redirect('kategori-items')->with('success', 'Kategori berhasil dihapus.');
    }
}