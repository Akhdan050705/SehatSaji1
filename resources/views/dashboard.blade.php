@extends('utama')

@section('content')
<div class="row">
    <div class="col-lg-8 d-flex align-items-strech">
        <div class="card w-100">
            <div class="card-body">
                <div class="d-sm-flex d-block align-items-center justify-content-between mb-9">
                    <div class="mb-3 mb-sm-0">
                        <h5 class="card-title fw-semibold">Sales Reports</h5>
                    </div>
                </div>
                <div id="salesReportChart"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="card overflow-hidden">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-9 fw-semibold">Analisis Penjualan</h5>
                        <div id="salesAnalysisChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold mb-4">Top Selling Products</h5>
                        
                        {{-- LOOPING DATA PRODUK TERLARIS --}}
                        <div class="d-flex flex-column gap-3">
                            @forelse($topSellingProducts as $produk)
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="fw-semibold mb-1">{{ $produk->nama }}</h6>
                                        <span class="fw-normal">{{ $produk->total_terjual }}x Terjual</span>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="fw-semibold mb-1 text-success">+ Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}</h6>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center">Belum ada data penjualan.</p>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card w-100">
    <div class="card-body p-4">
        <h5 class="card-title fw-semibold mb-4">Recent Orders</h5>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle">
                <thead class="text-dark fs-4">
                    <tr>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Kode</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Pelanggan</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Produk</h6></th>
                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Status</h6></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesananTerbaru as $item)
                        <tr>
                            <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->kode_booking }}</p></td>
                            <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->pelanggan?->nama_lengkap ?? 'N/A' }}</p></td>
                            <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->produk?->nama ?? 'N/A' }}</p></td>
                            <td class="border-bottom-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary rounded-3 fw-semibold">{{ $item->status_pemesanan }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Memberi jeda 100 milidetik untuk memastikan semua script template selesai dimuat
        setTimeout(function() {
            
            // 1. Grafik Laporan Penjualan (Line Chart)
            var salesReportChartOptions = {
                series: [{
                    name: "Sales",
                    data: {!! json_encode($salesData) !!}
                }],
                chart: { type: 'line', height: 350, toolbar: { show: false } },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: { categories: {!! json_encode($salesLabels) !!} },
                colors: ['#5D87FF']
            };

            var salesReportChart = new ApexCharts(document.querySelector("#salesReportChart"), salesReportChartOptions);
            salesReportChart.render();

            // 2. Grafik Analisis Penjualan (Radial Bar)
            var salesAnalysisChartOptions = {
                series: [{{ $penjualanPercentage }}],
                chart: { type: 'radialBar', height: 250 },
                plotOptions: {
                    radialBar: {
                        hollow: { size: '70%' },
                        dataLabels: {
                            name: { show: false },
                            value: {
                                fontSize: '24px',
                                fontWeight: '700',
                                offsetY: 10,
                                formatter: function (val) { return val + "%" }
                            }
                        }
                    },
                },
                labels: ['Penjualan'],
                colors: ['#28a745']
            };

            var salesAnalysisChart = new ApexCharts(document.querySelector("#salesAnalysisChart"), salesAnalysisChartOptions);
            salesAnalysisChart.render();

        }, 100); // <-- Jeda selama 100 milidetik
    });
</script>
@endsection