@extends('layouts.app')

@section('title', 'Data Barang & Kategori — Sistem Inventaris Toko Sembako')
@section('module_title', 'Data Barang & Kategori')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Data Barang &amp; Kategori</h1>
            <p class="page-desc">Kelola informasi, harga, dan kategori seluruh barang toko Anda.</p>
        </div>

        <div class="badge-total-items">
            <i class="bi bi-box-seam"></i>
            <span>Total Barang: {{ $totalBarang }}</span>
        </div>
    </div>

    <!-- Horizontal Toolbar -->
    <div class="clean-card p-3 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <form action="{{ route('barang.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                @if ($stokStatus)
                    <input type="hidden" name="stok_status" value="{{ $stokStatus }}">
                @endif

                <div class="search-input-wrap flex-grow-1" style="max-width: 340px; min-width: 220px;">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control form-control-clean"
                           placeholder="Cari kode atau nama barang..."
                           aria-label="Cari barang">
                </div>

                <select name="kategori_id"
                        class="form-select form-select-clean"
                        style="width: auto; min-width: 190px;"
                        aria-label="Filter kategori"
                        onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id_kategori }}"
                            {{ (string) $kategoriId === (string) $kategori->id_kategori ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-outline-clean">
                    <i class="bi bi-funnel"></i>
                    <span>Cari</span>
                </button>

                @if ($search !== '' || ! empty($kategoriId) || $stokStatus === 'menipis')
                    <a href="{{ route('barang.index') }}" class="btn-outline-clean" style="color: var(--secondary-text);">
                        <i class="bi bi-x-lg"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button"
                        class="btn-outline-clean"
                        data-bs-toggle="modal"
                        data-bs-target="#kelolaKategoriModal">
                    <i class="bi bi-tags"></i>
                    <span>Kelola Kategori</span>
                </button>

                <button type="button"
                        class="btn-emerald"
                        data-bs-toggle="modal"
                        data-bs-target="#tambahBarangModal">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Barang</span>
                </button>
            </div>
        </div>

        @if ($stokStatus === 'menipis')
            <div class="mt-3 pt-2 d-flex align-items-center gap-2" style="border-top: 1px solid var(--border-color);">
                <span class="badge-stok-menipis">
                    <i class="bi bi-exclamation-circle"></i>
                    Filter aktif: Hanya menampilkan barang stok menipis
                </span>
                <a href="{{ route('barang.index', array_filter(['search' => $search, 'kategori_id' => $kategoriId, 'per_page' => $perPage])) }}"
                   class="small text-decoration-none"
                   style="color: var(--dark-green); font-weight: 500;">
                    Tampilkan semua barang
                </a>
            </div>
        @endif
    </div>

    <!-- Data Table Card -->
    <div class="clean-card">
        <div class="clean-card-header">
            <div>
                <h3 class="clean-card-title">Daftar Barang</h3>
                <p class="clean-card-subtitle">Seluruh data barang yang terdaftar di toko</p>
            </div>

            <form action="{{ route('barang.index') }}" method="GET" class="d-flex align-items-center gap-2">
                @if ($search !== '')
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @if (! empty($kategoriId))
                    <input type="hidden" name="kategori_id" value="{{ $kategoriId }}">
                @endif
                @if ($stokStatus)
                    <input type="hidden" name="stok_status" value="{{ $stokStatus }}">
                @endif

                <label for="perPageSelect" class="small mb-0" style="color: var(--secondary-text);">Tampilkan</label>
                <select id="perPageSelect"
                        name="per_page"
                        class="form-select form-select-clean py-1"
                        style="width: auto;"
                        onchange="this.form.submit()">
                    @foreach ([5, 10, 25, 50] as $size)
                        <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }} baris</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangList as $barang)
                        <tr>
                            <td>
                                <span class="kode-barang-pill">{{ $barang->kode_barang }}</span>
                            </td>
                            <td class="fw-medium">{{ $barang->nama_barang }}</td>
                            <td>
                                <span class="badge-kategori">{{ $barang->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td>Rp {{ number_format((float) $barang->harga_beli, 0, ',', '.') }}</td>
                            <td class="fw-medium">Rp {{ number_format((float) $barang->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                @if ($barang->isStokMenipis())
                                    <span class="stok-menipis-text">
                                        {{ $barang->stok }}
                                        <span class="fw-normal small">(Min: {{ $barang->stok_minimum }})</span>
                                    </span>
                                @else
                                    <span class="stok-aman-text">{{ $barang->stok }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn-icon-edit btn-edit-barang"
                                            title="Edit barang"
                                            aria-label="Edit {{ $barang->nama_barang }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBarangModal"
                                            data-action="{{ route('barang.update', $barang->id_barang) }}"
                                            data-id="{{ $barang->id_barang }}"
                                            data-kategori="{{ $barang->id_kategori }}"
                                            data-kode="{{ $barang->kode_barang }}"
                                            data-nama="{{ $barang->nama_barang }}"
                                            data-beli="{{ rtrim(rtrim(number_format((float) $barang->harga_beli, 2, '.', ''), '0'), '.') }}"
                                            data-jual="{{ rtrim(rtrim(number_format((float) $barang->harga_jual, 2, '.', ''), '0'), '.') }}"
                                            data-stok="{{ $barang->stok }}"
                                            data-min="{{ $barang->stok_minimum }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                            class="btn-icon-delete btn-hapus-barang"
                                            title="Hapus barang"
                                            aria-label="Hapus {{ $barang->nama_barang }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusBarangModal"
                                            data-action="{{ route('barang.destroy', $barang->id_barang) }}"
                                            data-nama="{{ $barang->nama_barang }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5" style="color: var(--secondary-text);">
                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                Belum ada data barang yang sesuai dengan pencarian atau filter Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-clean-wrap">
            <div class="pagination-info">
                @if ($barangList->total() > 0)
                    Menampilkan {{ $barangList->firstItem() }}–{{ $barangList->lastItem() }} dari {{ $barangList->total() }} barang
                @else
                    Menampilkan 0 barang
                @endif
            </div>

            <div class="pagination-clean">
                {{ $barangList->onEachSide(1)->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Tambah Barang -->
    <div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-labelledby="tambahBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-clean">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    <div class="modal-header modal-header-clean">
                        <h5 class="modal-title modal-title-clean" id="tambahBarangModalLabel">Tambah Barang Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body modal-body-clean">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="add_kode_barang" class="form-label-clean">Kode Barang</label>
                                <input type="text"
                                       id="add_kode_barang"
                                       name="kode_barang"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('kode_barang') : '' }}"
                                       placeholder="Contoh: BRS-003"
                                       class="form-control form-control-clean @if($errors->barangStore->has('kode_barang')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('kode_barang'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('kode_barang') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="add_id_kategori" class="form-label-clean">Kategori</label>
                                <select id="add_id_kategori"
                                        name="id_kategori"
                                        class="form-select form-select-clean @if($errors->barangStore->has('id_kategori')) is-invalid @endif"
                                        required>
                                    <option value="">Pilih kategori...</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id_kategori }}"
                                            {{ session('modal_form') === 'tambah_barang' && (string) old('id_kategori') === (string) $kategori->id_kategori ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->barangStore->has('id_kategori'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('id_kategori') }}</div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="add_nama_barang" class="form-label-clean">Nama Barang</label>
                                <input type="text"
                                       id="add_nama_barang"
                                       name="nama_barang"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('nama_barang') : '' }}"
                                       placeholder="Contoh: Beras Pulen Premium 5kg"
                                       class="form-control form-control-clean @if($errors->barangStore->has('nama_barang')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('nama_barang'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('nama_barang') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="add_harga_beli" class="form-label-clean">Harga Beli (Rp)</label>
                                <input type="number"
                                       id="add_harga_beli"
                                       name="harga_beli"
                                       min="0"
                                       step="any"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('harga_beli') : '' }}"
                                       placeholder="0"
                                       class="form-control form-control-clean @if($errors->barangStore->has('harga_beli')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('harga_beli'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('harga_beli') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="add_harga_jual" class="form-label-clean">Harga Jual (Rp)</label>
                                <input type="number"
                                       id="add_harga_jual"
                                       name="harga_jual"
                                       min="0"
                                       step="any"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('harga_jual') : '' }}"
                                       placeholder="0"
                                       class="form-control form-control-clean @if($errors->barangStore->has('harga_jual')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('harga_jual'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('harga_jual') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="add_stok" class="form-label-clean">Stok Saat Ini</label>
                                <input type="number"
                                       id="add_stok"
                                       name="stok"
                                       min="0"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('stok') : '0' }}"
                                       class="form-control form-control-clean @if($errors->barangStore->has('stok')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('stok'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('stok') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="add_stok_minimum" class="form-label-clean">Stok Minimum</label>
                                <input type="number"
                                       id="add_stok_minimum"
                                       name="stok_minimum"
                                       min="0"
                                       value="{{ session('modal_form') === 'tambah_barang' ? old('stok_minimum') : '5' }}"
                                       class="form-control form-control-clean @if($errors->barangStore->has('stok_minimum')) is-invalid @endif"
                                       required>
                                @if ($errors->barangStore->has('stok_minimum'))
                                    <div class="invalid-feedback">{{ $errors->barangStore->first('stok_minimum') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer modal-footer-clean">
                        <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-emerald">
                            <i class="bi bi-check-lg"></i>
                            <span>Simpan Barang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Barang -->
    @php
        $editBarangId = session('edit_barang_id');
        $editAction = $editBarangId ? route('barang.update', $editBarangId) : '#';
    @endphp
    <div class="modal fade" id="editBarangModal" tabindex="-1" aria-labelledby="editBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-clean">
                <form id="editBarangForm" action="{{ $editAction }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="kategori_id" value="{{ $kategoriId }}">
                    <input type="hidden" name="stok_status" value="{{ $stokStatus }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="hidden" name="page" value="{{ $barangList->currentPage() }}">

                    <div class="modal-header modal-header-clean">
                        <h5 class="modal-title modal-title-clean" id="editBarangModalLabel">Edit Data Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body modal-body-clean">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_kode_barang" class="form-label-clean">Kode Barang</label>
                                <input type="text"
                                       id="edit_kode_barang"
                                       name="kode_barang"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('kode_barang') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('kode_barang')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('kode_barang'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('kode_barang') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="edit_id_kategori" class="form-label-clean">Kategori</label>
                                <select id="edit_id_kategori"
                                        name="id_kategori"
                                        class="form-select form-select-clean @if($errors->barangUpdate->has('id_kategori')) is-invalid @endif"
                                        required>
                                    <option value="">Pilih kategori...</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id_kategori }}"
                                            {{ session('modal_form') === 'edit_barang' && (string) old('id_kategori') === (string) $kategori->id_kategori ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->barangUpdate->has('id_kategori'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('id_kategori') }}</div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="edit_nama_barang" class="form-label-clean">Nama Barang</label>
                                <input type="text"
                                       id="edit_nama_barang"
                                       name="nama_barang"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('nama_barang') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('nama_barang')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('nama_barang'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('nama_barang') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="edit_harga_beli" class="form-label-clean">Harga Beli (Rp)</label>
                                <input type="number"
                                       id="edit_harga_beli"
                                       name="harga_beli"
                                       min="0"
                                       step="any"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('harga_beli') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('harga_beli')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('harga_beli'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('harga_beli') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="edit_harga_jual" class="form-label-clean">Harga Jual (Rp)</label>
                                <input type="number"
                                       id="edit_harga_jual"
                                       name="harga_jual"
                                       min="0"
                                       step="any"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('harga_jual') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('harga_jual')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('harga_jual'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('harga_jual') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="edit_stok" class="form-label-clean">Stok Saat Ini</label>
                                <input type="number"
                                       id="edit_stok"
                                       name="stok"
                                       min="0"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('stok') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('stok')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('stok'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('stok') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="edit_stok_minimum" class="form-label-clean">Stok Minimum</label>
                                <input type="number"
                                       id="edit_stok_minimum"
                                       name="stok_minimum"
                                       min="0"
                                       value="{{ session('modal_form') === 'edit_barang' ? old('stok_minimum') : '' }}"
                                       class="form-control form-control-clean @if($errors->barangUpdate->has('stok_minimum')) is-invalid @endif"
                                       required>
                                @if ($errors->barangUpdate->has('stok_minimum'))
                                    <div class="invalid-feedback">{{ $errors->barangUpdate->first('stok_minimum') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer modal-footer-clean">
                        <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-emerald">
                            <i class="bi bi-check-lg"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Barang -->
    <div class="modal fade" id="hapusBarangModal" tabindex="-1" aria-labelledby="hapusBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-clean">
                <form id="hapusBarangForm" action="#" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="kategori_id" value="{{ $kategoriId }}">
                    <input type="hidden" name="stok_status" value="{{ $stokStatus }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">

                    <div class="modal-header modal-header-clean">
                        <h5 class="modal-title modal-title-clean" id="hapusBarangModalLabel">Hapus Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body modal-body-clean">
                        <p class="mb-0" style="color: var(--primary-text);">
                            Apakah Anda yakin ingin menghapus barang <strong id="hapusBarangNama">-</strong>?
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                    <div class="modal-footer modal-footer-clean">
                        <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger-clean">Ya, Hapus Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Kelola Kategori -->
    <div class="modal fade" id="kelolaKategoriModal" tabindex="-1" aria-labelledby="kelolaKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-clean">
                <div class="modal-header modal-header-clean">
                    <div>
                        <h5 class="modal-title modal-title-clean" id="kelolaKategoriModalLabel">Kelola Kategori</h5>
                        <p class="small mb-0" style="color: var(--secondary-text);">Tambah, ubah, atau hapus kategori barang sembako.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body modal-body-clean">
                    @if (session('open_kategori_modal') && session('success'))
                        <div class="alert-clean alert-clean-success mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    @if (session('open_kategori_modal') && session('error'))
                        <div class="alert-clean alert-clean-danger mb-3" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Form Tambah Kategori -->
                    <form action="{{ route('kategori.store') }}" method="POST" class="mb-4">
                        @csrf
                        <label for="nama_kategori_baru" class="form-label-clean">Tambah Kategori Baru</label>
                        <div class="d-flex gap-2">
                            <input type="text"
                                   id="nama_kategori_baru"
                                   name="nama_kategori"
                                   value="{{ $errors->kategoriStore->any() ? old('nama_kategori') : '' }}"
                                   placeholder="Contoh: Bumbu Dapur"
                                   class="form-control form-control-clean @if($errors->kategoriStore->has('nama_kategori')) is-invalid @endif"
                                   required>
                            <button type="submit" class="btn-emerald text-nowrap">
                                <i class="bi bi-plus-lg"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                        @if ($errors->kategoriStore->has('nama_kategori'))
                            <div class="text-danger small mt-1">{{ $errors->kategoriStore->first('nama_kategori') }}</div>
                        @endif
                    </form>

                    @if ($errors->kategoriUpdate->has('nama_kategori'))
                        <div class="alert-clean alert-clean-danger mb-3">
                            <span>{{ $errors->kategoriUpdate->first('nama_kategori') }}</span>
                        </div>
                    @endif

                    <!-- Daftar Kategori -->
                    <div class="table-responsive" style="border: 1px solid var(--border-color); border-radius: 10px;">
                        <table class="table-clean">
                            <thead>
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th class="text-center">Jumlah Barang</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategoris as $kategori)
                                    <tr>
                                        <td>
                                            <span class="kategori-display-{{ $kategori->id_kategori }} fw-medium">
                                                {{ $kategori->nama_kategori }}
                                            </span>

                                            <form action="{{ route('kategori.update', $kategori->id_kategori) }}"
                                                  method="POST"
                                                  class="kategori-edit-form-{{ $kategori->id_kategori }} d-none align-items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="text"
                                                       name="nama_kategori"
                                                       value="{{ (int) session('edit_kategori_id') === $kategori->id_kategori ? old('nama_kategori', $kategori->nama_kategori) : $kategori->nama_kategori }}"
                                                       class="form-control form-control-clean py-1"
                                                       required>
                                                <button type="submit" class="btn-emerald py-1 px-2">Simpan</button>
                                                <button type="button"
                                                        class="btn-outline-clean py-1 px-2 btn-cancel-edit-kategori"
                                                        data-id="{{ $kategori->id_kategori }}">
                                                    Batal
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge-kategori">{{ $kategori->barang_count }} barang</span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <button type="button"
                                                        class="btn-icon-edit btn-toggle-edit-kategori"
                                                        title="Edit kategori"
                                                        data-id="{{ $kategori->id_kategori }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn-icon-delete"
                                                            title="Hapus kategori"
                                                            aria-label="Hapus kategori {{ $kategori->nama_kategori }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4" style="color: var(--secondary-text);">
                                            Belum ada kategori terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer modal-footer-clean">
                    <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Populate Edit Barang Modal via Bootstrap show.bs.modal
            const editModalEl = document.getElementById('editBarangModal');
            if (editModalEl) {
                editModalEl.addEventListener('show.bs.modal', function (event) {
                    const btn = event.relatedTarget;
                    if (!btn) return;
                    const form = document.getElementById('editBarangForm');
                    form.setAttribute('action', btn.dataset.action);
                    document.getElementById('edit_kode_barang').value = btn.dataset.kode;
                    document.getElementById('edit_id_kategori').value = btn.dataset.kategori;
                    document.getElementById('edit_nama_barang').value = btn.dataset.nama;
                    document.getElementById('edit_harga_beli').value = btn.dataset.beli;
                    document.getElementById('edit_harga_jual').value = btn.dataset.jual;
                    document.getElementById('edit_stok').value = btn.dataset.stok;
                    document.getElementById('edit_stok_minimum').value = btn.dataset.min;
                });
            }

            // Populate Delete Barang Modal via Bootstrap show.bs.modal
            const hapusModalEl = document.getElementById('hapusBarangModal');
            if (hapusModalEl) {
                hapusModalEl.addEventListener('show.bs.modal', function (event) {
                    const btn = event.relatedTarget;
                    if (!btn) return;
                    document.getElementById('hapusBarangForm').setAttribute('action', btn.dataset.action);
                    document.getElementById('hapusBarangNama').textContent = btn.dataset.nama;
                });
            }

            // Toggle inline edit on Kategori modal
            function showEditKategori(id) {
                const display = document.querySelector('.kategori-display-' + id);
                const form = document.querySelector('.kategori-edit-form-' + id);
                if (display && form) {
                    display.classList.add('d-none');
                    form.classList.remove('d-none');
                    form.classList.add('d-flex');
                }
            }

            document.querySelectorAll('.btn-toggle-edit-kategori').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    showEditKategori(this.dataset.id);
                });
            });

            document.querySelectorAll('.btn-cancel-edit-kategori').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    const display = document.querySelector('.kategori-display-' + id);
                    const form = document.querySelector('.kategori-edit-form-' + id);
                    if (display && form) {
                        form.classList.add('d-none');
                        form.classList.remove('d-flex');
                        display.classList.remove('d-none');
                    }
                });
            });

            // Re-open appropriate modal on validation error or category action
            @if (session('modal_form') === 'tambah_barang')
                new bootstrap.Modal(document.getElementById('tambahBarangModal')).show();
            @elseif (session('modal_form') === 'edit_barang')
                new bootstrap.Modal(document.getElementById('editBarangModal')).show();
            @elseif (session('open_kategori_modal'))
                new bootstrap.Modal(document.getElementById('kelolaKategoriModal')).show();
                @if (session('edit_kategori_id'))
                    showEditKategori({{ (int) session('edit_kategori_id') }});
                @endif
            @endif
        });
    </script>
@endpush
