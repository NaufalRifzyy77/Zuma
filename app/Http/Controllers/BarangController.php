<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $kategoriId = $request->input('kategori_id');
        $stokStatus = $request->input('stok_status');
        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [5, 10, 25, 50], true)) {
            $perPage = 10;
        }

        $query = Barang::with('kategori');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        if (! empty($kategoriId)) {
            $query->where('id_kategori', (int) $kategoriId);
        }

        if ($stokStatus === 'menipis') {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        }

        $barangList = $query->orderBy('id_barang', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $kategoris = Kategori::withCount('barang')
            ->orderBy('nama_kategori', 'asc')
            ->get();

        $totalBarang = Barang::count();

        return view('barang.index', [
            'barangList' => $barangList,
            'kategoris' => $kategoris,
            'totalBarang' => $totalBarang,
            'search' => $search,
            'kategoriId' => $kategoriId,
            'stokStatus' => $stokStatus,
            'perPage' => $perPage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'kode_barang' => ['required', 'string', 'max:30', 'unique:barang,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.max' => 'Kode barang maksimal 30 karakter.',
            'kode_barang.unique' => 'Kode barang sudah terdaftar.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max' => 'Nama barang maksimal 100 karakter.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.numeric' => 'Harga beli harus berupa angka.',
            'harga_beli.min' => 'Harga beli tidak boleh negatif.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.numeric' => 'Harga jual harus berupa angka.',
            'harga_jual.min' => 'Harga jual tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.integer' => 'Stok minimum harus berupa bilangan bulat.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator, 'barangStore')
                ->withInput()
                ->with('modal_form', 'tambah_barang');
        }

        $barang = Barang::create($validator->validated());

        return redirect()
            ->route('barang.index')
            ->with('success', "Barang \"{$barang->nama_barang}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'kode_barang' => ['required', 'string', 'max:30', 'unique:barang,kode_barang,' . $barang->id_barang . ',id_barang'],
            'nama_barang' => ['required', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan oleh barang lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_beli.min' => 'Harga beli tidak boleh negatif.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.min' => 'Harga jual tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator, 'barangUpdate')
                ->withInput()
                ->with('modal_form', 'edit_barang')
                ->with('edit_barang_id', $barang->id_barang);
        }

        $barang->update($validator->validated());

        return redirect()
            ->route('barang.index', $request->only(['search', 'kategori_id', 'stok_status', 'per_page', 'page']))
            ->with('success', "Barang \"{$barang->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Barang $barang): RedirectResponse
    {
        try {
            $nama = $barang->nama_barang;

            DB::transaction(function () use ($barang) {
                if (Schema::hasTable('keranjang')) {
                    DB::table('keranjang')->where('id_barang', $barang->id_barang)->delete();
                }
                $barang->barangMasuk()->delete();
                $barang->penjualanLangsung()->delete();
                $barang->detailPesanan()->delete();
                $barang->delete();
            });

            return redirect()
                ->route('barang.index', $request->only(['search', 'kategori_id', 'stok_status', 'per_page']))
                ->with('success', "Barang \"{$nama}\" berhasil dihapus.");
        } catch (QueryException) {
            return redirect()
                ->route('barang.index', $request->only(['search', 'kategori_id', 'stok_status', 'per_page']))
                ->with('error', 'Barang gagal dihapus karena masih terhubung dengan data lain.');
        }
    }
}
