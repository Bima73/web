@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="px-4 py-2">
    <!-- Header -->
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold text-white">Laporan Penjualan</h1>
        <button class="w-9 h-9 bg-[#1a1f2e] border border-gray-700 rounded-xl flex items-center justify-center text-gray-400 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
        </button>
    </div>

    <!-- Store & Real-time Badge -->
    <div class="flex items-center justify-between bg-[#1a1f2e] rounded-xl px-4 py-3 border border-gray-800 mb-4">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="text-sm font-semibold text-white">{{ \App\Models\Setting::get('store_name', 'QuickPOS') }}</span>
        </div>
        <span class="text-[10px] font-bold text-green-400 bg-green-500/10 border border-green-500/20 px-2 py-0.5 rounded-full">REAL TIME</span>
    </div>

    <!-- Period Filter -->
    <div class="flex gap-2 mb-4 overflow-x-auto scrollbar-hide">
        @foreach(['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'kustom' => 'Kustom'] as $val => $label)
        <a href="{{ route('reports.index', ['period' => $val]) }}"
            class="flex-shrink-0 text-xs font-semibold px-4 py-2 rounded-full transition {{ $period === $val ? 'bg-[#1a1f2e] text-white border border-gray-600' : 'text-gray-500 hover:text-gray-300' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4 mb-4">
        <div class="bg-[#1a1f2e] rounded-xl p-4 lg:p-6 border border-gray-800 shadow-sm">
            <p class="text-[10px] lg:text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">TOTAL OMZET</p>
            <p class="text-xl lg:text-2xl font-black text-white">Rp {{ number_format($totalRevenue/1000, 0, ',', '.') }}k</p>
            <p class="text-xs text-green-400 mt-1.5 flex items-center gap-1 font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                +{{ $profitMargin }}% margin
            </p>
        </div>
        <div class="bg-[#1a1f2e] rounded-xl p-4 lg:p-6 border border-gray-800 shadow-sm">
            <p class="text-[10px] lg:text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">LABA BERSIH</p>
            <p class="text-xl lg:text-2xl font-black text-white">Rp {{ number_format($grossProfit/1000, 0, ',', '.') }}k</p>
            <p class="text-xs text-green-400 mt-1.5 font-semibold">↑ bertumbuh</p>
        </div>
        <div class="bg-[#1a1f2e] rounded-xl p-4 lg:p-6 border border-gray-800 shadow-sm">
            <p class="text-[10px] lg:text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">TRANSAKSI</p>
            <p class="text-xl lg:text-2xl font-black text-blue-400">{{ $topProducts->sum('total_qty') ?? 0 }} items</p>
            <p class="text-xs text-gray-500 mt-1.5">Volume penjualan</p>
        </div>
        <div class="bg-[#1a1f2e] rounded-xl p-4 lg:p-6 border border-gray-800 shadow-sm">
            <p class="text-[10px] lg:text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">PRODUK TERLARIS</p>
            <p class="text-xl lg:text-2xl font-black text-orange-400">{{ $topProducts->first()->product_name ?? '-' }}</p>
            <p class="text-xs text-gray-500 mt-1.5">Favorit pelanggan</p>
        </div>
    </div>

    <!-- Bar Chart -->
    <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800 mb-4">
        <p class="text-sm font-bold text-white mb-1">TREN PENJUALAN MINGGUAN</p>
        <p class="text-[10px] text-gray-500 mb-3">Data volume transaksi (7 hari terakhir)</p>
        <canvas id="barChart" height="140"></canvas>
        <div class="flex justify-between mt-2 px-1">
            @foreach($chartLabels as $label)
            <span class="text-[10px] text-gray-500">{{ $label }}</span>
            @endforeach
        </div>
    </div>

    <!-- Donut Chart - Top 5 Products -->
    <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800 mb-4">
        <p class="text-sm font-bold text-white text-center mb-4">TOP 5 PRODUK TERLARIS</p>
        @if($topProducts->count() > 0)
        <div class="relative mx-auto w-40 h-40">
            <canvas id="donutChart"></canvas>
        </div>
        <div class="flex justify-center gap-2 mt-4 flex-wrap">
            @php $colors = ['#3b82f6','#6366f1','#f59e0b','#f97316','#ec4899']; @endphp
            @foreach($topProducts as $i => $prod)
            <div class="flex items-center gap-1">
                <span class="w-3 h-3 rounded-full" style="background: {{ $colors[$i % 5] }};"></span>
                <span class="text-[10px] text-gray-400">{{ Str::limit($prod->product_name, 12) }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-gray-500 text-sm py-8">Belum ada data produk terlaris</p>
        @endif
    </div>

    <!-- Export Buttons -->
    <div class="grid grid-cols-2 gap-3 mb-3">
        <a href="{{ route('reports.index', ['period' => $period, 'export' => 'pdf']) }}"
            class="flex items-center justify-center gap-2 bg-red-600/10 border border-red-500/30 text-red-400 font-semibold py-3 rounded-xl text-sm hover:bg-red-600/20 transition">
            📄 Ekspor PDF
        </a>
        <a href="{{ route('reports.index', ['period' => $period, 'export' => 'excel']) }}"
            class="flex items-center justify-center gap-2 bg-green-600/10 border border-green-500/30 text-green-400 font-semibold py-3 rounded-xl text-sm hover:bg-green-600/20 transition">
            📊 Ekspor Excel
        </a>
    </div>
    <a href="https://wa.me/?text={{ urlencode('Laporan Penjualan QuickPOS - Total Omzet: Rp ' . number_format($totalRevenue, 0, ',', '.') . ' | Laba: Rp ' . number_format($grossProfit, 0, ',', '.') . ' | Margin: ' . $profitMargin . '%') }}" target="_blank"
        class="flex items-center justify-center gap-2 bg-green-600 text-white font-bold py-3 rounded-xl text-sm hover:bg-green-500 transition w-full mb-4">
        💬 Bagikan Laporan via WhatsApp
    </a>
</div>
@endsection

@push('scripts')
<script>
const chartLabels = @json($chartLabels);
const chartData = @json($chartData);

// Bar Chart
new Chart(document.getElementById('barChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            data: chartData,
            backgroundColor: chartData.map((_, i) => i === chartData.length - 1 ? 'rgba(59,130,246,1)' : 'rgba(59,130,246,0.5)'),
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e2436',
                borderColor: '#3b82f6',
                borderWidth: 1,
                callbacks: { label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID') }
            }
        },
        scales: {
            x: { display: false },
            y: {
                grid: { color: 'rgba(255,255,255,0.04)' },
                ticks: {
                    color: '#6b7280',
                    font: { size: 10 },
                    callback: v => v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : (v/1000).toFixed(0)+'rb'
                }
            }
        }
    }
});

// Donut Chart
@if($topProducts->count() > 0)
const topNames = @json($topProducts->pluck('product_name'));
const topQty = @json($topProducts->pluck('total_qty'));
const donutColors = ['#3b82f6','#6366f1','#f59e0b','#f97316','#ec4899'];

new Chart(document.getElementById('donutChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: topNames,
        datasets: [{
            data: topQty,
            backgroundColor: donutColors,
            borderWidth: 0,
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e2436',
                callbacks: { label: ctx => ctx.label + ': ' + ctx.raw + ' pcs' }
            }
        }
    }
});
@endif
</script>
@endpush
