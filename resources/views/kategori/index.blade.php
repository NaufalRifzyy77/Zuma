@extends('layouts.app')

@section('title', 'Kelola Kategori — Sistem Inventaris Toko Sembako')
@section('module_title', 'Pengelolaan Kategori')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Kelola Kategori</h1>
            <p class="page-desc">Kelola kategori untuk mengelompokkan barang inventaris toko Anda.</p>
        </div>

        <div class="badge-total-items">
            <i class="bi bi-tags"></i>
            <span>Total Kategori: {{ $totalKategori }}</span>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="clean-card p-3 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <form action="{{ route('kategori.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                <input type="hidden" name="per_page" value="{{ $perPage }}">

                <div class="search-input-wrap flex-grow-1" style="max-width: 360px; min-width: 220px;">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           class="form-control form-control-clean"
                           placeholder="Cari nama kategori..."
                           aria-label="Cari nama kategori">
                </div>

                <button type="submit" class="btn-outline-clean">
                    <i class="bi bi-search"></i>
                    <span>Cari</span>
                </button>

                @if ($search !== '')
                    <a href="{{ route('kategori.index', ['per_page' => $perPage]) }}"
                       class="btn-outline-clean"
                       style="color: var(--secondary-text);">
                        <i class="bi bi-x-lg"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            <div>
                <button type="button"
                        id="btnTambahKategori"
                        class="btn-emerald"
                        data-bs-toggle="modal"
                        data-bs-target="#kategoriModal"
                        data-mode="create"
                        data-action="{{ route('kategori.store') }}">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Kategori</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Kategori -->
    <div class="clean-card">
        <div class="clean-card-header">
            <div>
                <h3 class="clean-card-title">Daftar Kategori</h3>
                <p class="clean-card-subtitle">Kategori yang digunakan pada Data Barang toko Anda</p>
            </div>

            <form action="{{ route('kategori.index') }}" method="GET" class="d-flex align-items-center gap-2">
                @if ($search !== '')
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif

                <label for="perPageKategori" class="small mb-0" style="color: var(--secondary-text);">Tampilkan</label>
                <select id="perPageKategori"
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
                        <th style="width: 72px;">No.</th>
                        <th>Nama Kategori</th>
                        <th style="width: 180px;">Jumlah Barang</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $index => $kategori)
                        <tr>
                            <td style="color: var(--secondary-text); font-weight: 500;">
                                {{ $kategoris->firstItem() + $index }}
                            </td>
                            <td class="fw-medium">{{ $kategori->nama_kategori }}</td>
                            <td>
                                <a href="{{ route('barang.index', ['kategori_id' => $kategori->id_kategori]) }}"
                                   class="badge-kategori text-decoration-none"
                                   title="Lihat barang dalam kategori {{ $kategori->nama_kategori }}">
                                    {{ $kategori->barang_count }} barang
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn-icon-edit btn-edit-kategori"
                                            title="Edit kategori"
                                            aria-label="Edit kategori {{ $kategori->nama_kategori }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#kategoriModal"
                                            data-mode="edit"
                                            data-action="{{ route('kategori.update', $kategori->id_kategori) }}"
                                            data-nama="{{ $kategori->nama_kategori }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                            class="btn-icon-delete btn-hapus-kategori"
                                            title="Hapus kategori"
                                            aria-label="Hapus kategori {{ $kategori->nama_kategori }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusKategoriModal"
                                            data-action="{{ route('kategori.destroy', $kategori->id_kategori) }}"
                                            data-nama="{{ $kategori->nama_kategori }}"
                                            data-jumlah="{{ $kategori->barang_count }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5" style="color: var(--secondary-text);">
                                <i class="bi bi-tags fs-4 d-block mb-2"></i>
                                Belum ada kategori yang sesuai dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-clean-wrap">
            <div class="pagination-info">
                @if ($kategoris->total() > 0)
                    Menampilkan {{ $kategoris->firstItem() }}–{{ $kategoris->lastItem() }} dari {{ $kategoris->total() }} kategori
                @else
                    Menampilkan 0 kategori
                @endif
            </div>

            <div class="pagination-clean">
                {{ $kategoris->onEachSide(1)->links() }}
            </div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Kategori (Satu Modal Bersama) -->
    @php
        $reopenMode = session('kategori_modal_mode');
        $reopenEditId = session('edit_kategori_id');
        $initialAction = ($reopenMode === 'edit' && $reopenEditId)
            ? route('kategori.update', $reopenEditId)
            : route('kategori.store');
        $initialMethod = ($reopenMode === 'edit' && $reopenEditId) ? 'PUT' : 'POST';
        $initialTitle = ($reopenMode === 'edit' && $reopenEditId) ? 'Edit Kategori' : 'Tambah Kategori';
    @endphp
    <div class="modal fade" id="kategoriModal" tabindex="-1" aria-labelledby="kategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-clean">
                <form id="kategoriModalForm" action="{{ $initialAction }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="kategoriFormMethod" value="{{ $initialMethod }}">
                    <input type="hidden" name="source" value="kategori_page">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="hidden" name="page" value="{{ $kategoris->currentPage() }}">

                    <div class="modal-header modal-header-clean">
                        <h5 class="modal-title modal-title-clean" id="kategoriModalLabel">{{ $initialTitle }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body modal-body-clean">
                        <div class="mb-1">
                            <label for="modal_nama_kategori" class="form-label-clean">Nama Kategori</label>
                            <input type="text"
                                   id="modal_nama_kategori"
                                   name="nama_kategori"
                                   value="{{ $reopenMode ? old('nama_kategori') : '' }}"
                                   placeholder="Contoh: Minyak & Lemak"
                                   class="form-control form-control-clean @if($errors->kategoriPage->has('nama_kategori')) is-invalid @endif"
                                   required>
                            @if ($errors->kategoriPage->has('nama_kategori'))
                                <div class="invalid-feedback">{{ $errors->kategoriPage->first('nama_kategori') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer modal-footer-clean">
                        <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-emerald">
                            <i class="bi bi-check-lg"></i>
                            <span>Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Kategori -->
    <div class="modal fade" id="hapusKategoriModal" tabindex="-1" aria-labelledby="hapusKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-clean">
                <form id="hapusKategoriForm" action="#" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="source" value="kategori_page">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="hidden" name="page" value="{{ $kategoris->currentPage() }}">

                    <div class="modal-header modal-header-clean">
                        <h5 class="modal-title modal-title-clean" id="hapusKategoriModalLabel">Hapus Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body modal-body-clean">
                        <p class="mb-2" style="color: var(--primary-text);">
                            Apakah Anda yakin ingin menghapus kategori <strong id="hapusKategoriNama">-</strong>?
                        </p>
                        <p class="small mb-0 d-none" id="hapusKategoriWarning" style="color: var(--danger);">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Kategori ini masih memiliki <strong id="hapusKategoriJumlah">0</strong> barang terkait. Penghapusan akan ditolak selama masih digunakan oleh barang.
                        </p>
                    </div>

                    <div class="modal-footer modal-footer-clean">
                        <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger-clean">Ya, Hapus Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kategoriModalEl = document.getElementById('kategoriModal');
            const kategoriForm = document.getElementById('kategoriModalForm');
            const kategoriMethodInput = document.getElementById('kategoriFormMethod');
            const kategoriTitleEl = document.getElementById('kategoriModalLabel');
            const kategoriNamaInput = document.getElementById('modal_nama_kategori');

            if (kategoriModalEl) {
                kategoriModalEl.addEventListener('show.bs.modal', function (event) {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;

                    const mode = trigger.dataset.mode;
                    kategoriForm.setAttribute('action', trigger.dataset.action);

                    // Clear previous client-side validation state when opened manually
                    kategoriNamaInput.classList.remove('is-invalid');

                    if (mode === 'edit') {
                        kategoriTitleEl.textContent = 'Edit Kategori';
                        kategoriMethodInput.value = 'PUT';
                        kategoriNamaInput.value = trigger.dataset.nama || '';
                    } else {
                        kategoriTitleEl.textContent = 'Tambah Kategori';
                        kategoriMethodInput.value = 'POST';
                        kategoriNamaInput.value = '';
                    }
                });

                kategoriModalEl.addEventListener('shown.bs.modal', function () {
                    kategoriNamaInput.focus();
                });
            }

            const hapusModalEl = document.getElementById('hapusKategoriModal');
            if (hapusModalEl) {
                hapusModalEl.addEventListener('show.bs.modal', function (event) {
                    const trigger = event.relatedTarget;
                    if (!trigger) return;

                    document.getElementById('hapusKategoriForm').setAttribute('action', trigger.dataset.action);
                    document.getElementById('hapusKategoriNama').textContent = trigger.dataset.nama;

                    const jumlah = parseInt(trigger.dataset.jumlah || '0', 10);
                    const warningEl = document.getElementById('hapusKategoriWarning');
                    const jumlahEl = document.getElementById('hapusKategoriJumlah');
                    if (jumlah > 0) {
                        jumlahEl.textContent = jumlah;
                        warningEl.classList.remove('d-none');
                    } else {
                        warningEl.classList.add('d-none');
                    }
                });
            }

            @if ($reopenMode === 'create' || $reopenMode === 'edit')
                new bootstrap.Modal(kategoriModalEl).show();
            @endif
        });
    </script>
@endpush
