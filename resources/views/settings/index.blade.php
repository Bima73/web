@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<div class="px-4 py-2">
    <!-- Header -->
    <h1 class="text-xl font-bold text-white mb-4">Pengaturan</h1>

    @if(session('success'))
    <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-3 mb-4 text-green-400 text-sm text-center">
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('settings.update') }}" class="space-y-4" enctype="multipart/form-data">
        @csrf

        <!-- Online Mode -->
        <div class="bg-[#1a1f2e] rounded-xl p-4 border border-gray-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600/20 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-white">Mode Online <span class="text-[10px] text-green-400 font-bold bg-green-500/10 border border-green-500/20 px-2 py-0.5 rounded-full ml-1">AKTIF</span></p>
                    <p class="text-[11px] text-gray-500">Terakhir sinkron: 2m yang lalu</p>
                </div>
            </div>
            <button type="button" class="flex items-center gap-1.5 bg-blue-600/20 text-blue-400 text-xs font-semibold px-3 py-1.5 rounded-lg border border-blue-500/20 hover:bg-blue-600/30 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Sinkron
            </button>
        </div>

        <!-- Store & Device -->
        <div>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold mb-2 px-1">TOKO & PERANGKAT</p>
            <div class="bg-[#1a1f2e] rounded-xl border border-gray-800 divide-y divide-gray-800">
                <!-- Store Profile -->
                <div x-data="{ open: false }">
                    <button type="button" onclick="toggleSection('storeSection')"
                        class="w-full flex items-center justify-between px-4 py-3.5 hover:bg-white/[0.02] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-blue-600/20 rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-semibold text-white">Profil Toko</p>
                                <p class="text-[11px] text-gray-500">Nama, alamat, dan logo toko</p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <div id="storeSection" class="hidden px-4 pb-4 space-y-3">
                        <div>
                            <label class="text-xs text-gray-400 block mb-1">Nama Toko</label>
                            <input type="text" name="store_name" value="{{ $settings['store_name'] }}"
                                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 block mb-1">Alamat</label>
                            <input type="text" name="store_address" value="{{ $settings['store_address'] }}"
                                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="text-xs text-gray-400 block mb-1">No. Telepon</label>
                            <input type="text" name="store_phone" value="{{ $settings['store_phone'] }}"
                                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div>
                    <button type="button" onclick="toggleSection('paymentSection')"
                        class="w-full flex items-center justify-between px-4 py-3.5 hover:bg-white/[0.02] transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-blue-600/20 rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-semibold text-white">Metode Pembayaran</p>
                                <p class="text-[11px] text-gray-500">QRIS, Bank, Tunai, Split Bill</p>
                            </div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <div id="paymentSection" class="hidden px-4 pb-4 space-y-2">
                        @foreach(['payment_qris' => 'QRIS', 'payment_tunai' => 'Tunai', 'payment_transfer' => 'Transfer Bank', 'payment_split' => 'Split Bill'] as $key => $label)
                        <label class="flex items-center justify-between cursor-pointer">
                            <span class="text-sm text-white">{{ $label }}</span>
                            <div class="relative">
                                <input type="checkbox" name="{{ $key }}" value="1" class="sr-only peer" {{ $settings[$key] == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-700 peer-focus:ring-2 peer-focus:ring-blue-500 rounded-full peer peer-checked:bg-blue-600 transition"></div>
                                <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5"></div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Security -->
        <div>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold mb-2 px-1">KEAMANAN & AKSES</p>
            <div class="bg-[#1a1f2e] rounded-xl border border-gray-800 divide-y divide-gray-800">
                <label class="flex items-center justify-between px-4 py-3.5 cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gray-700/50 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Kunci PIN Aplikasi</p>
                            <p class="text-[11px] text-gray-500">Minta PIN setiap masuk aplikasi</p>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="checkbox" name="pin_lock" value="1" class="sr-only peer" {{ $settings['pin_lock'] == '1' ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-700 rounded-full peer peer-checked:bg-blue-600 transition"></div>
                        <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5"></div>
                    </div>
                </label>
                <label class="flex items-center justify-between px-4 py-3.5 cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gray-700/50 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Face Unlock</p>
                            <p class="text-[11px] text-gray-500">Akses cepat dengan biometrik</p>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="checkbox" name="face_unlock" value="1" class="sr-only peer" {{ $settings['face_unlock'] == '1' ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-700 rounded-full peer peer-checked:bg-blue-600 transition"></div>
                        <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5"></div>
                    </div>
                </label>
            </div>
        </div>

        <!-- Save Button -->
        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-blue-500/20">
            Simpan Pengaturan
        </button>
    </form>

    <!-- Employee Management -->
    <div class="mt-4">
        <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold mb-2 px-1">MANAJEMEN KARYAWAN</p>
        <div class="bg-[#1a1f2e] rounded-xl border border-gray-800 mb-3">
            @forelse($employees as $employee)
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-800 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">{{ $employee->name }}</p>
                        <p class="text-[11px] text-gray-500">{{ ucfirst($employee->role) }}</p>
                    </div>
                </div>
                <button onclick="deleteEmployee({{ $employee->id }})"
                    class="text-red-400 hover:text-red-300 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </div>
            @empty
            <p class="px-4 py-3 text-sm text-gray-500">Belum ada karyawan terdaftar.</p>
            @endforelse
        </div>
        <button onclick="document.getElementById('addEmployeeModal').classList.remove('hidden')"
            class="w-full bg-[#1a1f2e] border border-gray-700 text-blue-400 font-semibold py-3 rounded-xl text-sm hover:border-blue-500 transition">
            + Tambah Karyawan
        </button>
    </div>

    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button type="submit" class="w-full text-red-400 font-semibold py-3 text-sm hover:text-red-300 transition">
            Keluar Akun
        </button>
    </form>

    <p class="text-center text-gray-600 text-xs mt-3 mb-8">QUICKPOS V2.4.0 (BUILD 882)</p>
</div>

<!-- Add Employee Modal -->
<div id="addEmployeeModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-end justify-center">
    <div class="bg-[#1a1f2e] w-full max-w-md rounded-t-3xl pt-4 pb-8 px-6">
        <div class="w-10 h-1 bg-gray-600 rounded-full mx-auto mb-5"></div>
        <h2 class="text-xl font-bold text-white mb-4">Tambah Karyawan</h2>
        <div class="space-y-3">
            <input id="empName" type="text" placeholder="Nama karyawan"
                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
            <input id="empEmail" type="email" placeholder="Email"
                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
            <input id="empPassword" type="password" placeholder="Password (min 6 karakter)"
                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
            <select id="empRole" class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-blue-500">
                <option value="cashier">Kasir</option>
                <option value="admin">Admin</option>
            </select>
            <div class="grid grid-cols-2 gap-3 mt-4">
                <button onclick="document.getElementById('addEmployeeModal').classList.add('hidden')"
                    class="bg-gray-700 text-white py-3 rounded-xl font-semibold text-sm">Batal</button>
                <button onclick="addEmployee()" class="bg-blue-600 text-white py-3 rounded-xl font-semibold text-sm">Tambah</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleSection(id) {
    const el = document.getElementById(id);
    el.classList.toggle('hidden');
}

async function addEmployee() {
    const data = {
        name: document.getElementById('empName').value,
        email: document.getElementById('empEmail').value,
        password: document.getElementById('empPassword').value,
        role: document.getElementById('empRole').value,
    };

    const res = await fetch('{{ route("settings.addEmployee") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    });

    const result = await res.json();
    if (result.success) {
        document.getElementById('addEmployeeModal').classList.add('hidden');
        location.reload();
    } else {
        alert(result.message || 'Gagal menambahkan karyawan');
    }
}

async function deleteEmployee(id) {
    if (!confirm('Hapus karyawan ini?')) return;
    const res = await fetch(`/pengaturan/karyawan/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    const result = await res.json();
    if (result.success) location.reload();
}
</script>
@endpush
