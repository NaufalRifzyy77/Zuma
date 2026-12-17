<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [5, 10, 25, 50], true)) {
            $perPage = 10;
        }

        $query = Kategori::withCount('barang');

        if ($search !== '') {
            $query->where('nama_kategori', 'like', "%{$search}%");
        }

        $kategoris = $query->orderBy('nama_kategori', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        $totalKategori = Kategori::count();

        return view('kategori.index', [
            'kategoris' => $kategoris,
            'totalKategori' => $totalKategori,
            'search' => $search,
            'perPage' => $perPage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $fromKategoriPage = $request->input('source') === 'kategori_page';

        $validator = Validator::make($request->all(), [
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        if ($validator->fails()) {
            if ($fromKategoriPage) {
                return redirect()
                    ->route('kategori.index', $request->only(['search', 'per_page', 'page']))
                    ->withErrors($validator, 'kategoriPage')
                    ->withInput()
                    ->with('kategori_modal_mode', 'create');
            }

            return redirect()
                ->route('barang.index')
                ->withErrors($validator, 'kategoriStore')
                ->withInput()
                ->with('open_kategori_modal', true);
        }

        $kategori = Kategori::create($validator->validated());

        if ($fromKategoriPage) {
            return redirect()
                ->route('kategori.index', $request->only(['search', 'per_page']))
                ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.");
        }

        return redirect()
            ->route('barang.index')
            ->with('open_kategori_modal', true)
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $fromKategoriPage = $request->input('source') === 'kategori_page';

        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                'unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        if ($validator->fails()) {
            if ($fromKategoriPage) {
                return redirect()
                    ->route('kategori.index', $request->only(['search', 'per_page', 'page']))
                    ->withErrors($validator, 'kategoriPage')
                    ->withInput()
                    ->with('kategori_modal_mode', 'edit')
                    ->with('edit_kategori_id', $kategori->id_kategori);
            }

            return redirect()
                ->route('barang.index')
                ->withErrors($validator, 'kategoriUpdate')
                ->withInput()
                ->with('edit_kategori_id', $kategori->id_kategori)
                ->with('open_kategori_modal', true);
        }

        $kategori->update($validator->validated());

        if ($fromKategoriPage) {
            return redirect()
                ->route('kategori.index', $request->only(['search', 'per_page', 'page']))
                ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.");
        }

        return redirect()
            ->route('barang.index')
            ->with('open_kategori_modal', true)
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Kategori $kategori): RedirectResponse
    {
        $fromKategoriPage = $request->input('source') === 'kategori_page';
        $redirectParams = $fromKategoriPage
            ? $request->only(['search', 'per_page', 'page'])
            : [];

        if ($kategori->barang()->exists()) {
            $message = "Kategori \"{$kategori->nama_kategori}\" tidak dapat dihapus karena masih memiliki barang terkait.";

            return $fromKategoriPage
                ? redirect()->route('kategori.index', $redirectParams)->with('error', $message)
                : redirect()->route('barang.index')->with('open_kategori_modal', true)->with('error', $message);
        }

        try {
            $nama = $kategori->nama_kategori;
            $kategori->delete();

            $message = "Kategori \"{$nama}\" berhasil dihapus.";

            return $fromKategoriPage
                ? redirect()->route('kategori.index', $redirectParams)->with('success', $message)
                : redirect()->route('barang.index')->with('open_kategori_modal', true)->with('success', $message);
        } catch (QueryException) {
            $message = 'Kategori tidak dapat dihapus karena masih memiliki barang terkait.';

            return $fromKategoriPage
                ? redirect()->route('kategori.index', $redirectParams)->with('error', $message)
                : redirect()->route('barang.index')->with('open_kategori_modal', true)->with('error', $message);
        }
    }
}
