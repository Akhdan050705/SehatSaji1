@extends('utama')

@section('content')
<style>
    /* Efek Hover pada baris tabel */
    .clickable-row {
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .clickable-row:hover {
        background-color: #f8f9fa !important;
    }
</style>

<div class="row g-3">
    
    {{-- BAGIAN KIRI: GRAFIK PENJUALAN --}}
    <div class="col-lg-8 d-flex align-items-stretch">
        <div class="card w-100 shadow-sm border-0">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="card-title fw-semibold">Laporan Penjualan</h5>
                        <p class="card-subtitle text-muted small">Ringkasan pendapatan</p>
                    </div>
                    
                    {{-- FILTER & DOWNLOAD BUTTON --}}
                    <div class="d-flex align-items-center gap-2">
                        <select id="filterYear" class="form-select form-select-sm shadow-none" style="width: auto; border-color: #dfe5ef;">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>

                        <select id="filterMonth" class="form-select form-select-sm shadow-none" style="width: auto; border-color: #dfe5ef;">
                            <option value="all" selected>Semua Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                        
                        <a href="{{ route('admin.report.export', ['year' => $currentYear, 'month' => 'all']) }}" 
                           id="btnDownloadReport" 
                           class="btn btn-primary btn-sm d-flex align-items-center shadow-none">
                            <i class="ti ti-download me-1"></i> CSV
                        </a>
                    </div>
                </div>
                
                {{-- Area Grafik --}}
                <div id="salesReportChart" style="min-height: 360px;"></div>
            </div>
        </div>
    </div>

    {{-- BAGIAN KANAN: TARGET & PRODUK TERLARIS --}}
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-3">
            
            <div class="card w-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-1">Target Bulanan</h5>
                    <p class="text-muted small mb-0">Progres pencapaian target</p>
                    <div id="salesAnalysisChart" class="d-flex justify-content-center mt-3"></div>
                </div>
            </div>

            <div class="card w-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-semibold mb-4">Produk Terlaris</h5>
                    <div class="d-flex flex-column gap-4">
                        @forelse($topSellingProducts as $produk)
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light-primary text-primary rounded p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="ti ti-package fs-6"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-0 text-truncate" style="max-width: 120px;" title="{{ $produk->nama }}">{{ $produk->nama }}</h6>
                                        <span class="fs-2 text-muted">{{ $produk->total_terjual }} Terjual</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <h6 class="fw-semibold mb-0 text-success fs-3">+Rp{{ number_format($produk->total_pendapatan, 0) }}</h6>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3">
                                <span class="text-muted fs-2">Belum ada data penjualan.</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- BAGIAN BAWAH: TABEL PESANAN TERBARU --}}
<div class="row mt-3">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Pesanan Terbaru</h5>
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle table-hover">
                        <thead class="text-dark fs-4 bg-light">
                            <tr>
                                <th class="border-bottom-0 ps-4 rounded-start"><h6 class="fw-semibold mb-0">Kode</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelanggan</h6></th>
                                <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Produk</h6></th>
                                <th class="border-bottom-0 rounded-end text-center"><h6 class="fw-semibold mb-0">Status</h6></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pemesananTerbaru as $item)
                                <tr class="clickable-row" data-id="{{ $item->id }}" data-kode="{{ $item->kode_booking }}">
                                    <td class="border-bottom-0 ps-4">
                                        <div class="d-flex align-items-center">
                                            @if(str_starts_with($item->kode_booking, 'CUSTOM'))
                                                <span class="badge bg-light-info text-info rounded-1 me-2 px-2">C</span>
                                            @endif
                                            <span class="fw-semibold text-dark">{{ $item->kode_booking }}</span>
                                        </div>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal text-dark">{{ $item->pelanggan?->nama_lengkap ?? 'Guest' }}</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">{{ $item->produk?->nama ?? 'Custom Order' }}</p>
                                    </td>
                                    <td class="border-bottom-0 text-center">
                                        @php
                                            $statusColor = match($item->status_pemesanan) {
                                                'Lunas', 'Selesai' => 'success',
                                                'Pending', 'Sedang Diproses' => 'warning',
                                                'Batal' => 'danger',
                                                default => 'primary'
                                            };
                                        @endphp
                                        <span class="badge bg-light-{{ $statusColor }} text-{{ $statusColor }} rounded-3 fw-semibold px-3 py-2">
                                            {{ $item->status_pemesanan }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada pesanan terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- MODAL DETAIL PESANAN (POPUP) --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="orderDetailModalLabel">Detail Pesanan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="modalLoading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div id="modalContent" style="display: none;">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1" id="d-kode">CODE</h4>
                        <span class="badge bg-light-primary text-primary" id="d-status">Status</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <small class="text-muted d-block">Pelanggan</small>
                            <span class="fw-semibold text-dark" id="d-pelanggan">-</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal</small>
                            <span class="fw-semibold text-dark" id="d-tanggal">-</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Total Harga</small>
                            <span class="fw-semibold text-success" id="d-harga">-</span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Jumlah</small>
                            <span class="fw-semibold text-dark" id="d-jumlah">-</span>
                        </div>
                    </div>

                    <hr>

                    {{-- BAGIAN RINCIAN MENU --}}
                    <div class="bg-light rounded p-3 mt-3">
                        <h6 class="fw-semibold mb-3"><i class="ti ti-list-details me-1"></i> Rincian Menu</h6>
                        
                        {{-- Container untuk List Item (Custom) --}}
                        <ul id="d-items-list" class="list-group list-group-flush bg-transparent">
                            {{-- Item akan di-inject lewat Javascript --}}
                        </ul>

                        {{-- Fallback jika bukan custom order --}}
                        <p id="d-deskripsi" class="mb-0 text-muted small"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary w-100" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(function() {
            // ==========================================
            // 1. CHART: LAPORAN PENJUALAN (Area Chart)
            // ==========================================
            var salesReportChartOptions = {
                series: [{
                    name: "Pendapatan",
                    data: {!! json_encode($salesData) !!}
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2, colors: ['#5D87FF'] },
                xaxis: {
                    categories: {!! json_encode($salesLabels) !!},
                    labels: { style: { colors: '#5a6a85', fontSize: '12px' } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#5a6a85', fontSize: '12px' },
                        formatter: function (value) {
                            return "Rp " + (value / 10000).toFixed(0);
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.4,
                        opacityTo: 0.05,
                        stops: [0, 100]
                    }
                },
                grid: {
                    borderColor: '#ebf1f6',
                    strokeDashArray: 4,
                    yaxis: { lines: { show: true } },
                    xaxis: { lines: { show: false } },
                },
                colors: ['#5D87FF'],
                tooltip: {
                    theme: 'dark',
                    y: {
                        formatter: function (val) {
                            return "Rp " + new Intl.NumberFormat('id-ID').format(val);
                        }
                    }
                }
            };

            var salesReportChart = new ApexCharts(document.querySelector("#salesReportChart"), salesReportChartOptions);
            salesReportChart.render();

            // ==========================================
            // 2. LOGIKA FILTER (TAHUN & BULAN)
            // ==========================================
            const filterYear = document.getElementById('filterYear');
            const filterMonth = document.getElementById('filterMonth');
            const downloadBtn = document.getElementById('btnDownloadReport');

            function updateChart() {
                const year = filterYear.value;
                const month = filterMonth.value;
                const downloadUrl = `{{ route('admin.report.export') }}?year=${year}&month=${month}`;
                downloadBtn.setAttribute('href', downloadUrl);

                fetch(`{{ route('admin.chart.data') }}?year=${year}&month=${month}`)
                    .then(response => response.json())
                    .then(data => {
                        salesReportChart.updateOptions({ xaxis: { categories: data.labels } });
                        salesReportChart.updateSeries([{ data: data.data }]);
                    })
                    .catch(error => console.error('Error fetching data:', error));
            }

            filterYear.addEventListener('change', updateChart);
            filterMonth.addEventListener('change', updateChart);

            // ==========================================
            // 3. CHART: TARGET PENJUALAN (Radial Bar)
            // ==========================================
            var salesAnalysisChartOptions = {
                series: [{{ $penjualanPercentage ?? 0 }}],
                chart: {
                    type: 'radialBar',
                    height: 280,
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                },
                plotOptions: {
                    radialBar: {
                        hollow: { size: '65%' },
                        track: { background: '#ebf1f6' },
                        dataLabels: {
                            show: true,
                            name: { show: false },
                            value: {
                                fontSize: '24px',
                                fontWeight: '700',
                                color: '#2A3547',
                                offsetY: 10,
                                formatter: function (val) { return val + "%" }
                            }
                        }
                    },
                },
                stroke: { lineCap: "round" },
                colors: ['#13DEB9'],
                labels: ['Pencapaian'],
            };

            var salesAnalysisChart = new ApexCharts(document.querySelector("#salesAnalysisChart"), salesAnalysisChartOptions);
            salesAnalysisChart.render();

        }, 200); 
    });

    // ==========================================
    // 4. LOGIKA POPUP DETAIL PESANAN (YANG DIPERBAIKI)
    // ==========================================
    const orderModal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
    const rows = document.querySelectorAll('.clickable-row');

    rows.forEach(row => {
        row.addEventListener('click', function() {
            const orderId = this.dataset.id;
            
            // Reset Tampilan Modal
            document.getElementById('modalLoading').style.display = 'block';
            document.getElementById('modalContent').style.display = 'none';
            document.getElementById('d-items-list').innerHTML = ''; // Kosongkan list
            document.getElementById('d-deskripsi').innerText = '';  // Kosongkan deskripsi
            
            orderModal.show();

            // Fetch Data via AJAX
            fetch(`/admin/dashboard/order/${orderId}`)
                .then(response => response.json())
                .then(data => {
                    // Isi Header Modal
                    document.getElementById('d-kode').innerText = data.kode;
                    document.getElementById('d-pelanggan').innerText = data.pelanggan;
                    document.getElementById('d-tanggal').innerText = data.tanggal;
                    document.getElementById('d-harga').innerText = data.harga;
                    document.getElementById('d-jumlah').innerText = data.jumlah;
                    document.getElementById('d-status').innerText = data.status;
                    
                    // --- LOGIKA MENAMPILKAN DETAIL ITEM ---
                    const listContainer = document.getElementById('d-items-list');
                    const descContainer = document.getElementById('d-deskripsi');

                    // Cek apakah ada data 'details' (array) yang dikirim dari controller
                    if (data.details && data.details.length > 0) {
                        let html = '';
                        data.details.forEach(item => {
                            html += `
                                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center ps-0 pe-0 border-bottom">
                                    <div>
                                        <span class="fw-bold text-dark">${item.nama_item}</span>
                                        ${item.catatan ? `<br><small class="text-danger fst-italic">Note: ${item.catatan}</small>` : ''}
                                    </div>
                                    <span class="badge bg-primary rounded-pill">${item.jumlah} Porsi</span>
                                </li>
                            `;
                        });
                        listContainer.innerHTML = html;
                    } else {
                        // Fallback jika tidak ada details (misal produk biasa)
                        descContainer.innerText = data.produk + (data.deskripsi ? " (" + data.deskripsi + ")" : "");
                    }

                    // Tampilkan Konten
                    document.getElementById('modalLoading').style.display = 'none';
                    document.getElementById('modalContent').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal mengambil data pesanan.');
                    orderModal.hide();
                });
        });
    });
</script>
@endsection