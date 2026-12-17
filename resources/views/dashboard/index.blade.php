@extends('layouts.app')

@section('title', 'Dashboard — Sistem Inventaris Toko Sembako')
@section('module_title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-desc">Selamat datang, Admin. Berikut ringkasan persediaan toko Anda.</p>
        </div>

        <form action="{{ route('dashboard') }}" method="GET" class="date-pill-form">
            <input type="hidden" name="periode" value="{{ $periode }}">
            <i class="bi bi-calendar3"></i>
            <input type="date"
                   name="tanggal"
                   value="{{ $selectedDate }}"
                   class="date-pill-input"
                   aria-label="Pilih tanggal ringkasan"
                   onchange="this.form.submit()">
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="clean-card stat-card">
                <div>
                    <div class="stat-label">Total Jenis Barang</div>
                    <div class="stat-value">{{ $totalJenisBarang }}</div>
                    <p class="stat-desc">Item aktif terdaftar di toko</p>
                </div>
                <div class="stat-icon-box">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="clean-card stat-card">
                <div>
                    <div class="stat-label">Stok Menipis</div>
                    <div class="stat-value {{ $jumlahStokMenipis > 0 ? 'is-danger' : '' }}">{{ $jumlahStokMenipis }}</div>
                    <p class="stat-desc">
                        {{ $jumlahStokMenipis > 0 ? 'Perlu segera diisi ulang' : 'Semua persediaan aman' }}
                    </p>
                </div>
                <div class="stat-icon-box {{ $jumlahStokMenipis > 0 ? 'is-danger' : '' }}">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="clean-card stat-card">
                <div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value">{{ $transaksiHariIni }}</div>
                    <p class="stat-desc">{{ $masukHariIni }} masuk · {{ $keluarHariIni }} keluar ({{ $formattedDate }})</p>
                </div>
                <div class="stat-icon-box">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pergerakan Stok -->
    <div class="clean-card mb-4">
        <div class="clean-card-header">
            <div>
                <h3 class="clean-card-title">Grafik Pergerakan Stok</h3>
                <p class="clean-card-subtitle">Ringkasan barang masuk dan keluar setiap bulan</p>
            </div>

            <form action="{{ route('dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
                <input type="hidden" name="tanggal" value="{{ $selectedDate }}">
                <select name="periode"
                        class="form-select form-select-clean"
                        style="min-width: 170px;"
                        aria-label="Filter periode grafik"
                        onchange="this.form.submit()">
                    <option value="6_bulan" {{ $periode === '6_bulan' ? 'selected' : '' }}>6 Bulan Terakhir</option>
                    <option value="12_bulan" {{ $periode === '12_bulan' ? 'selected' : '' }}>12 Bulan Terakhir</option>
                    <option value="tahun_ini" {{ $periode === 'tahun_ini' ? 'selected' : '' }}>Tahun Ini ({{ date('Y') }})</option>
                </select>
            </form>
        </div>

        <div class="chart-canvas-wrap">
            <canvas id="stockMovementChart"></canvas>
        </div>
    </div>

    <!-- Daftar Barang Stok Menipis -->
    <div class="clean-card">
        <div class="clean-card-header">
            <div>
                <h3 class="clean-card-title">Daftar Barang Stok Menipis</h3>
                <p class="clean-card-subtitle">Barang dengan sisa stok sama atau di bawah batas minimal</p>
            </div>

            <a href="{{ route('barang.index', ['stok_status' => 'menipis']) }}" class="btn-outline-clean">
                <span>Lihat Semua</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Sisa Stok</th>
                        <th>Batas Minimal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangStokMenipis as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="color: var(--primary-text);">{{ $item->nama_barang }}</div>
                                <div class="small" style="color: var(--secondary-text);">{{ $item->kode_barang }}</div>
                            </td>
                            <td>
                                <span class="badge-kategori">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge-stok-menipis">
                                    <i class="bi bi-exclamation-circle-fill" style="font-size: 11px;"></i>
                                    {{ $item->stok }} unit
                                </span>
                            </td>
                            <td>{{ $item->stok_minimum }} unit</td>
                            <td class="text-end">
                                <button type="button"
                                        class="btn-outline-clean py-1 px-3 btn-detail-stok"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailBarangModal"
                                        data-kode="{{ $item->kode_barang }}"
                                        data-nama="{{ $item->nama_barang }}"
                                        data-kategori="{{ $item->kategori->nama_kategori ?? '-' }}"
                                        data-beli="Rp {{ number_format((float) $item->harga_beli, 0, ',', '.') }}"
                                        data-jual="Rp {{ number_format((float) $item->harga_jual, 0, ',', '.') }}"
                                        data-stok="{{ $item->stok }}"
                                        data-min="{{ $item->stok_minimum }}"
                                        data-url="{{ route('barang.index', ['search' => $item->kode_barang]) }}">
                                    <span>Lihat Detail</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5" style="color: var(--secondary-text);">
                                <i class="bi bi-check-circle fs-4 d-block mb-2" style="color: var(--primary-green);"></i>
                                Tidak ada barang dengan stok menipis saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Detail Barang Stok Menipis -->
    <div class="modal fade" id="detailBarangModal" tabindex="-1" aria-labelledby="detailBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-clean">
                <div class="modal-header modal-header-clean">
                    <h5 class="modal-title modal-title-clean" id="detailBarangModalLabel">Detail Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body modal-body-clean">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid var(--border-color);">
                        <div>
                            <div class="fw-semibold fs-6" id="detailNama">-</div>
                            <span class="kode-barang-pill mt-1 d-inline-block" id="detailKode">-</span>
                        </div>
                        <span class="badge-stok-menipis">Stok Menipis</span>
                    </div>

                    <div class="row g-3 small">
                        <div class="col-6">
                            <div style="color: var(--secondary-text);">Kategori</div>
                            <div class="fw-medium mt-1" id="detailKategori">-</div>
                        </div>
                        <div class="col-6">
                            <div style="color: var(--secondary-text);">Sisa Stok / Batas Minimal</div>
                            <div class="fw-semibold mt-1 stok-menipis-text">
                                <span id="detailStok">0</span> / <span id="detailMin">0</span> unit
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="color: var(--secondary-text);">Harga Beli</div>
                            <div class="fw-medium mt-1" id="detailBeli">-</div>
                        </div>
                        <div class="col-6">
                            <div style="color: var(--secondary-text);">Harga Jual</div>
                            <div class="fw-medium mt-1" id="detailJual">-</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer modal-footer-clean">
                    <button type="button" class="btn-outline-clean" data-bs-dismiss="modal">Tutup</button>
                    <a href="#" id="detailManageLink" class="btn-emerald text-decoration-none">
                        <i class="bi bi-pencil-square"></i>
                        <span>Kelola di Data Barang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('stockMovementChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [
                            {
                                label: 'Barang Masuk',
                                data: @json($chartMasuk),
                                backgroundColor: '#10B981',
                                borderRadius: 6,
                                barPercentage: 0.65,
                                categoryPercentage: 0.6
                            },
                            {
                                label: 'Barang Keluar',
                                data: @json($chartKeluar),
                                backgroundColor: '#A7F3D0',
                                borderRadius: 6,
                                barPercentage: 0.65,
                                categoryPercentage: 0.6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    boxWidth: 8,
                                    boxHeight: 8,
                                    padding: 18,
                                    color: '#1B302B',
                                    font: {
                                        family: 'Inter, sans-serif',
                                        size: 12.5,
                                        weight: '500'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1B302B',
                                titleFont: { family: 'Inter, sans-serif', size: 12 },
                                bodyFont: { family: 'Inter, sans-serif', size: 12 },
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    color: '#71827C',
                                    font: {
                                        family: 'Inter, sans-serif',
                                        size: 12
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                border: {
                                    display: false
                                },
                                grid: {
                                    color: '#E2EAE6',
                                    lineWidth: 1
                                },
                                ticks: {
                                    color: '#71827C',
                                    precision: 0,
                                    font: {
                                        family: 'Inter, sans-serif',
                                        size: 12
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Populate detail modal
            document.querySelectorAll('.btn-detail-stok').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('detailNama').textContent = this.dataset.nama;
                    document.getElementById('detailKode').textContent = this.dataset.kode;
                    document.getElementById('detailKategori').textContent = this.dataset.kategori;
                    document.getElementById('detailBeli').textContent = this.dataset.beli;
                    document.getElementById('detailJual').textContent = this.dataset.jual;
                    document.getElementById('detailStok').textContent = this.dataset.stok;
                    document.getElementById('detailMin').textContent = this.dataset.min;
                    document.getElementById('detailManageLink').setAttribute('href', this.dataset.url);
                });
            });
        });
    </script>
@endpush
