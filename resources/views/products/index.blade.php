@extends('layouts.app')
@section('title', 'Produk & Stok')

@section('content')
<div class="px-4 py-2">
    <!-- Header -->
    <div class="flex items-center justify-between mb-3">
        <h1 class="text-xl font-bold text-white">Produk & Stok</h1>
        <div class="flex gap-2">
            <button onclick="openAddModal()" class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-500 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="flex gap-2 mb-3 overflow-x-auto scrollbar-hide pb-1">
        <a href="{{ route('products.index') }}"
            class="flex-shrink-0 text-xs font-semibold px-4 py-2 rounded-full transition-all {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-[#1a1f2e] text-gray-400 border border-gray-700 hover:border-blue-500' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
            class="flex-shrink-0 text-xs font-semibold px-4 py-2 rounded-full transition-all {{ request('category') === $cat->slug ? 'bg-blue-600 text-white' : 'bg-[#1a1f2e] text-gray-400 border border-gray-700 hover:border-blue-500' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>

    <!-- Product Count -->
    <div class="flex items-center justify-between mb-3">
        <p class="text-[11px] text-gray-500 uppercase tracking-widest font-semibold">MENAMPILKAN {{ $products->count() }} PRODUK</p>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 lg:gap-4">
        @forelse($products as $product)
        <div class="bg-[#1a1f2e] rounded-xl overflow-hidden border border-gray-800 hover:border-blue-500/40 transition-all duration-200 group">
            <div class="h-28 lg:h-36 bg-gradient-to-br from-gray-700 to-gray-800 relative flex items-center justify-center">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                @else
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                @endif
                <!-- Stock badge -->
                <div class="absolute top-2 left-2 bg-black/70 rounded-full px-2 py-0.5">
                    <span class="text-[10px] font-bold {{ $product->stock < 5 ? 'text-red-400' : 'text-green-400' }}">
                        Stok: {{ $product->stock }}
                    </span>
                </div>
                <!-- Action buttons -->
                <div class="absolute top-2 right-2 hidden group-hover:flex gap-1">
                    <button onclick="editProduct({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->cost }}, {{ $product->stock }}, {{ $product->category_id ?? 'null' }})"
                        class="w-7 h-7 bg-blue-600 rounded-md flex items-center justify-center hover:bg-blue-500 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                    <button onclick="deleteProduct({{ $product->id }})"
                        class="w-7 h-7 bg-red-600 rounded-md flex items-center justify-center hover:bg-red-500 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
            <div class="p-3">
                <p class="text-sm font-bold text-white truncate">{{ $product->name }}</p>
                <p class="text-[11px] text-gray-500 font-medium">{{ $product->category->name ?? 'Lainnya' }}</p>
                <p class="text-sm font-black text-blue-400 mt-1.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-20 text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mx-auto mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <p class="text-lg font-medium">Belum ada produk terdaftar</p>
            <button onclick="openAddModal()" class="mt-4 bg-blue-600 text-white font-bold px-6 py-2.5 rounded-xl hover:bg-blue-500 transition shadow-lg shadow-blue-500/20">+ Tambah Produk Pertama</button>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Product Modal (3-step) -->
<div id="addModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-end md:items-center lg:items-center justify-center p-0 md:p-4">
    <div class="bg-[#1a1f2e] w-full max-w-md md:max-w-xl lg:max-w-2xl md:rounded-3xl lg:rounded-3xl rounded-t-3xl pt-4 pb-8 shadow-2xl overflow-hidden border border-gray-800">
        <!-- Handle -->
        <div class="w-10 h-1 bg-gray-600 rounded-full mx-auto mb-4"></div>
        <!-- Close -->
        <button onclick="closeModal()" class="absolute top-6 right-6 text-gray-400 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="px-6">
            <!-- Step Header -->
            <div class="flex items-center justify-between mb-1">
                <h2 class="text-xl font-bold text-white">Tambah Produk Baru</h2>
                <span id="stepLabel" class="text-xs text-blue-400 font-semibold">Langkah 1/3</span>
            </div>
            <p id="stepDesc" class="text-sm text-gray-400 mb-4">Lengkapi informasi produk untuk menambahkannya ke inventaris.</p>

            <!-- Progress Bar -->
            <div class="flex gap-1.5 mb-6">
                <div id="prog1" class="h-1 flex-1 rounded-full bg-blue-600 transition-all"></div>
                <div id="prog2" class="h-1 flex-1 rounded-full bg-gray-700 transition-all"></div>
                <div id="prog3" class="h-1 flex-1 rounded-full bg-gray-700 transition-all"></div>
            </div>

            <form id="addProductForm" enctype="multipart/form-data">
                @csrf
                <!-- Step 1 -->
                <div id="step1" class="space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Nama Produk</label>
                        <input type="text" name="name" placeholder="Contoh: Espresso Romano"
                            class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Harga Jual</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
                            <input type="number" name="price" value="0" min="0"
                                class="w-full bg-[#111827] border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Kategori</label>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($categories as $cat)
                            <label class="cursor-pointer">
                                <input type="radio" name="category_id" value="{{ $cat->id }}" class="sr-only peer">
                                <div class="text-center py-2.5 rounded-xl border border-gray-700 text-sm font-semibold text-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-600/20 peer-checked:text-blue-400 transition">
                                    {{ $cat->name }}
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div id="step2" class="space-y-4 hidden">
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Harga Modal (opsional)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
                            <input type="number" name="cost" value="0" min="0"
                                class="w-full bg-[#111827] border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-white focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Jumlah Stok Awal</label>
                        <input type="number" name="stock" value="0" min="0"
                            class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-white block mb-2">Foto Produk (opsional)</label>
                        <label class="w-full h-28 bg-[#111827] border-2 border-dashed border-gray-700 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 transition">
                            <input type="file" name="image" accept="image/*" class="sr-only" id="imgInput">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-600 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span id="imgLabel" class="text-xs text-gray-500">Tap untuk pilih foto</span>
                        </label>
                    </div>
                </div>

                <!-- Step 3 -->
                <div id="step3" class="space-y-3 hidden">
                    <div class="bg-[#111827] rounded-xl p-4 space-y-2">
                        <p class="text-xs text-gray-400 uppercase tracking-widest font-semibold mb-3">Konfirmasi Produk</p>
                        <div class="flex justify-between"><span class="text-gray-400 text-sm">Nama</span><span id="confName" class="text-white text-sm font-semibold"></span></div>
                        <div class="flex justify-between"><span class="text-gray-400 text-sm">Harga Jual</span><span id="confPrice" class="text-white text-sm font-semibold"></span></div>
                        <div class="flex justify-between"><span class="text-gray-400 text-sm">Harga Modal</span><span id="confCost" class="text-white text-sm font-semibold"></span></div>
                        <div class="flex justify-between"><span class="text-gray-400 text-sm">Stok</span><span id="confStock" class="text-white text-sm font-semibold"></span></div>
                    </div>
                    <p class="text-xs text-gray-500 text-center">Periksa kembali data sebelum menyimpan</p>
                </div>
            </form>

            <!-- Navigation -->
            <div class="mt-6">
                <button id="nextBtn" onclick="nextStep()"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                    Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-end justify-center">
    <div class="bg-[#1a1f2e] w-full max-w-md rounded-t-3xl pt-4 pb-8 px-6">
        <div class="w-10 h-1 bg-gray-600 rounded-full mx-auto mb-5"></div>
        <h2 class="text-xl font-bold text-white mb-4">Edit Produk</h2>
        <form id="editProductForm" class="space-y-3">
            @method('PUT')
            @csrf
            <input type="hidden" id="editProductId">
            <div>
                <label class="text-sm font-semibold text-white block mb-1">Nama Produk</label>
                <input type="text" id="editName" class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-semibold text-white block mb-1">Harga Jual</label>
                    <input type="number" id="editPrice" class="w-full bg-[#111827] border border-gray-700 rounded-xl px-3 py-2.5 text-white focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="text-sm font-semibold text-white block mb-1">Stok</label>
                    <input type="number" id="editStock" class="w-full bg-[#111827] border border-gray-700 rounded-xl px-3 py-2.5 text-white focus:outline-none focus:border-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4">
                <button type="button" onclick="closeEditModal()" class="bg-gray-700 text-white py-3 rounded-xl font-semibold">Batal</button>
                <button type="button" onclick="submitEdit()" class="bg-blue-600 text-white py-3 rounded-xl font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

@if(request('action') === 'add')
<script>window.addEventListener('load', () => openAddModal())</script>
@endif
@endsection

@push('scripts')
<script>
let currentStep = 1;

function openAddModal() {
    currentStep = 1;
    renderStep();
    document.getElementById('addModal').classList.remove('hidden');
    document.getElementById('addProductForm').reset();
}

function closeModal() {
    document.getElementById('addModal').classList.add('hidden');
}

function renderStep() {
    ['step1','step2','step3'].forEach((s, i) => {
        document.getElementById(s).classList.toggle('hidden', i + 1 !== currentStep);
        const prog = document.getElementById('prog' + (i+1));
        prog.className = 'h-1 flex-1 rounded-full transition-all ' + (i + 1 <= currentStep ? 'bg-blue-600' : 'bg-gray-700');
    });
    document.getElementById('stepLabel').textContent = `Langkah ${currentStep}/3`;
    const descs = [
        'Lengkapi informasi produk untuk menambahkannya ke inventaris.',
        'Atur stok awal dan tambahkan foto produk.',
        'Periksa kembali data sebelum menyimpan.'
    ];
    document.getElementById('stepDesc').textContent = descs[currentStep - 1];
    const btn = document.getElementById('nextBtn');
    if (currentStep === 3) {
        btn.innerHTML = 'Simpan Produk';
    } else {
        btn.innerHTML = 'Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>';
    }
}

function nextStep() {
    if (currentStep === 1) {
        const name = document.querySelector('[name=name]').value;
        if (!name.trim()) { alert('Nama produk wajib diisi!'); return; }
        currentStep = 2;
        renderStep();
    } else if (currentStep === 2) {
        currentStep = 3;
        // Fill confirmation
        document.getElementById('confName').textContent = document.querySelector('[name=name]').value;
        document.getElementById('confPrice').textContent = 'Rp ' + parseInt(document.querySelector('[name=price]').value || 0).toLocaleString('id-ID');
        document.getElementById('confCost').textContent = 'Rp ' + parseInt(document.querySelector('[name=cost]').value || 0).toLocaleString('id-ID');
        document.getElementById('confStock').textContent = document.querySelector('[name=stock]').value || '0';
        renderStep();
    } else {
        submitProduct();
    }
}

document.getElementById('imgInput')?.addEventListener('change', function() {
    document.getElementById('imgLabel').textContent = this.files[0]?.name || 'Tap untuk pilih foto';
});

async function submitProduct() {
    const form = document.getElementById('addProductForm');
    const formData = new FormData(form);

    const res = await fetch('{{ route("products.store") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData
    });

    const data = await res.json();
    if (data.success) {
        closeModal();
        location.reload();
    } else {
        alert(data.message || 'Terjadi kesalahan');
    }
}

function editProduct(id, name, price, cost, stock, catId) {
    document.getElementById('editProductId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editPrice').value = price;
    document.getElementById('editStock').value = stock;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

async function submitEdit() {
    const id = document.getElementById('editProductId').value;
    const data = {
        name: document.getElementById('editName').value,
        price: document.getElementById('editPrice').value,
        stock: document.getElementById('editStock').value,
        _method: 'PUT',
    };
    const res = await fetch(`/produk/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    });
    const result = await res.json();
    if (result.success) { location.reload(); }
    else alert(result.message || 'Terjadi kesalahan');
}

async function deleteProduct(id) {
    if (!confirm('Hapus produk ini?')) return;
    const res = await fetch(`/produk/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    const result = await res.json();
    if (result.success) location.reload();
}
</script>
@endpush
