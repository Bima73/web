@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="px-4 space-y-4">
    <!-- Live Update Bar -->
    <div class="flex items-center justify-between bg-[#1a1f2e] rounded-xl px-4 py-2.5 border border-gray-800">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
            <span class="text-xs font-semibold text-blue-400 tracking-wider">LIVE UPDATE TERDETEKSI</span>
        </div>
        <button onclick="location.reload()" class="flex items-center gap-1 text-xs text-gray-400 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Refresh
        </button>
    </div>

    <!-- Store Info -->
    <div class="flex items-center justify-between bg-[#1a1f2e] rounded-xl px-4 py-3 border border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600/20 rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-widest">TOKO SAAT INI</p>
                <p class="text-sm font-semibold text-white">{{ $storeName }}</p>
            </div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </div>

    <!-- Performance Overview -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                <h2 class="text-xs font-bold text-gray-300 uppercase tracking-widest">IKHTISAR PERFORMA</h2>
            </div>
            <a href="{{ route('reports.index') }}" class="text-xs text-blue-400 hover:text-blue-300">Lihat Detail</a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Today Sales -->
            <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">PENJUALAN HARI INI</span>
                    <span class="text-[10px] font-bold {{ $salesChange >= 0 ? 'text-green-400' : 'text-red-400' }}">
                        {{ $salesChange >= 0 ? '↑' : '↓' }} {{ abs($salesChange) }}%
                    </span>
                </div>
                <p class="text-xl font-bold text-white">Rp {{ number_format($todaySales, 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-500 mt-1">vs. kemarin</p>
            </div>
            <!-- Transaction Count -->
            <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">TOTAL TRANSAKSI</span>
                    <span class="text-[10px] font-bold {{ $countChange >= 0 ? 'text-green-400' : 'text-red-400' }}">
                        {{ $countChange >= 0 ? '↑' : '↓' }} {{ abs($countChange) }}%
                    </span>
                </div>
                <p class="text-xl lg:text-3xl font-bold text-blue-400">{{ $todayCount }}</p>
                <p class="text-[10px] text-gray-500 mt-1">vs. kemarin</p>
            </div>
            <!-- Average Transaction (Mock/Desk) -->
            <div class="hidden lg:block bg-[#1a1f2e] rounded-xl p-4 border border-gray-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">RATA-RATA TRX</span>
                </div>
                <p class="text-xl font-bold text-white">Rp {{ number_format($todayCount > 0 ? $todaySales/$todayCount : 0, 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-500 mt-1">Per transaksi hari ini</p>
            </div>
            <!-- Profit Growth (Mock/Desk) -->
            <div class="hidden lg:block bg-[#1a1f2e] rounded-xl p-4 border border-gray-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] text-gray-500 font-semibold uppercase tracking-wider">ESTIMASI LABA</span>
                </div>
                <p class="text-xl font-bold text-green-400">Rp {{ number_format($todaySales * 0.25, 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-500 mt-1">Margin estimasi 25%</p>
            </div>
        </div>
    </div>

    <!-- Weekly Chart -->
    <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-bold text-white">Tren Penjualan Mingguan</h3>
                <p class="text-[10px] text-gray-500">Data 7 hari terakhir (dalam Rp)</p>
            </div>
            @php
                $maxVal = max($weeklyData);
                $prevWeekSum = array_sum(array_slice($weeklyData, 0, 3));
                $curWeekSum = array_sum(array_slice($weeklyData, 4));
                $weekChange = $prevWeekSum > 0 ? round((($curWeekSum - $prevWeekSum) / $prevWeekSum) * 100, 1) : 0;
            @endphp
            <span class="text-xs font-bold text-blue-400">+{{ abs($weekChange) }}%</span>
        </div>
        <div class="relative">
            <canvas id="weeklyChart" height="140"></canvas>
        </div>
        <div class="flex justify-between mt-2 px-1">
            @foreach($weeklyLabels as $label)
            <span class="text-[10px] text-gray-500">{{ $label }}</span>
            @endforeach
        </div>
    </div>

    <!-- Quick Actions -->
    <div>
        <h2 class="text-xs font-bold text-gray-300 uppercase tracking-widest mb-3">AKSI CEPAT</h2>
        <div class="grid grid-cols-3 gap-3">
            <a href="{{ route('transactions.index') }}" class="bg-[#1a1f2e] rounded-xl p-4 flex flex-col items-center gap-2 border border-gray-800 hover:border-blue-500/50 hover:bg-[#1e2436] transition-all duration-200 group">
                <div class="w-10 h-10 bg-blue-600/20 rounded-lg flex items-center justify-center group-hover:bg-blue-600/40 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="text-xs font-semibold text-gray-300 text-center">Transaksi</span>
            </a>
            <a href="{{ route('products.index') }}?action=add" class="bg-[#1a1f2e] rounded-xl p-4 flex flex-col items-center gap-2 border border-gray-800 hover:border-blue-500/50 hover:bg-[#1e2436] transition-all duration-200 group">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <span class="text-xs font-semibold text-gray-300 text-center">Tambah Produk</span>
            </a>
            <a href="{{ route('reports.index') }}" class="bg-[#1a1f2e] rounded-xl p-4 flex flex-col items-center gap-2 border border-gray-800 hover:border-blue-500/50 hover:bg-[#1e2436] transition-all duration-200 group">
                <div class="w-10 h-10 bg-blue-600/20 rounded-lg flex items-center justify-center group-hover:bg-blue-600/40 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="text-xs font-semibold text-gray-300 text-center">Laporan</span>
            </a>
        </div>
    </div>

    <!-- Last Cashier Log -->
    @if($lastTransaction)
    <div class="flex items-center justify-between bg-[#1a1f2e] rounded-xl px-4 py-3 border border-gray-800 mb-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
                {{ strtoupper(substr($lastTransaction->user->name ?? 'K', 0, 1)) }}
            </div>
            <div>
                <p class="text-[10px] text-gray-500">Log Kasir Terakhir</p>
                <p class="text-sm font-semibold text-white">{{ $lastTransaction->user->name ?? 'Kasir' }}</p>
            </div>
        </div>
        <span class="text-xs font-bold text-green-400 bg-green-500/10 px-3 py-1 rounded-full border border-green-500/20">AKTIF</span>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('weeklyChart').getContext('2d');
const weeklyData = @json($weeklyData);
const weeklyLabels = @json($weeklyLabels);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: weeklyLabels,
        datasets: [{
            data: weeklyData,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.08)',
            borderWidth: 2.5,
            pointRadius: 4,
            pointBackgroundColor: '#3b82f6',
            pointBorderColor: '#1a1f2e',
            pointBorderWidth: 2,
            tension: 0.4,
            fill: true,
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
                titleColor: '#9ca3af',
                bodyColor: '#fff',
                callbacks: {
                    label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            x: { display: false },
            y: {
                display: true,
                grid: { color: 'rgba(255,255,255,0.04)' },
                ticks: {
                    color: '#6b7280',
                    font: { size: 10 },
                    callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1)+'jt' : (v/1000).toFixed(0)+'rb')
                }
            }
        }
    }
});
</script>
@endpush
