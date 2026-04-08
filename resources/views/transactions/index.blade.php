@extends('layouts.app')
@section('title', 'Transaksi Baru')

@section('content')
<div class="flex h-[calc(100vh-12rem)] lg:h-[calc(100vh-6rem)]">
    <!-- Left: Product Grid -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Search -->
        <div class="px-3 pt-2 pb-2">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input id="searchInput" type="text" placeholder="Cari produk..."
                    class="w-full bg-[#1a1f2e] border border-gray-700 rounded-xl pl-9 pr-4 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <!-- Category Tabs -->
        <div class="flex gap-2 px-3 pb-2 overflow-x-auto scrollbar-hide">
            <button onclick="filterCategory('semua')" data-cat="semua"
                class="category-btn flex-shrink-0 text-xs font-semibold px-3 py-1.5 rounded-full transition-all bg-blue-600 text-white">
                Semua
            </button>
            @foreach($categories as $cat)
            <button onclick="filterCategory('{{ $cat->slug }}')" data-cat="{{ $cat->slug }}"
                class="category-btn flex-shrink-0 text-xs font-semibold px-3 py-1.5 rounded-full transition-all bg-[#1a1f2e] text-gray-400 border border-gray-700 hover:border-blue-500 hover:text-white">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        <!-- Product Grid -->
        <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-2 px-3 overflow-y-auto flex-1 pb-2">
            @foreach($products as $product)
            <div class="product-card bg-[#1a1f2e] rounded-xl overflow-hidden border border-gray-800 hover:border-blue-500/50 cursor-pointer transition-all duration-200 hover:scale-[1.02]"
                data-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-stock="{{ $product->stock }}"
                data-category="{{ $product->category->slug ?? 'lainnya' }}"
                onclick="addToCart(this)">
                <div class="relative h-24 bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    @endif
                    <div class="absolute top-1 right-1 bg-black/60 rounded-full px-2 py-0.5">
                        <span class="text-[9px] text-yellow-400 font-semibold">Stok: {{ $product->stock }}</span>
                    </div>
                </div>
                <div class="p-2">
                    <p class="text-xs font-semibold text-white truncate">{{ $product->name }}</p>
                    <p class="text-[11px] text-blue-400 font-bold mt-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="w-44 lg:w-72 bg-[#171b24] border-l border-gray-800 flex flex-col">
        <div class="p-3 border-b border-gray-800 flex items-center justify-between">
            <span class="text-sm font-bold text-white">KERANJANG</span>
            <span id="cartCount" class="w-5 h-5 bg-blue-600 rounded-full text-[10px] font-bold text-white flex items-center justify-center">0</span>
        </div>
        <div id="cartItems" class="flex-1 overflow-y-auto p-2 space-y-2"></div>
    </div>
</div>

<!-- Bottom Total & Payment -->
<div class="fixed bottom-16 lg:bottom-0 left-0 lg:left-64 right-0 bg-[#171b24] border-t border-gray-800 z-40">
    <div class="lg:max-w-7xl mx-auto px-4 py-3">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center justify-between lg:justify-start lg:gap-8 mb-1">
                    <span class="text-sm text-gray-400">Total Pembayaran</span>
                    <a href="#" onclick="toggleDiscount()" class="text-xs text-blue-400">Diskon/Promo ⇄</a>
                </div>
                <div id="discountRow" class="hidden items-center gap-2 mb-2 lg:mb-0 lg:mt-2">
                    <input id="discountInput" type="number" placeholder="Nominal diskon" min="0"
                        class="max-w-xs bg-[#1a1f2e] border border-gray-700 rounded-lg px-3 py-1.5 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>
                <p id="totalAmount" class="text-2xl lg:text-3xl font-bold text-white">Rp 0</p>
            </div>

            <div class="flex flex-col gap-3 lg:flex-row-reverse">
                <button id="checkoutBtn" onclick="checkout()"
                    class="w-full lg:w-64 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 lg:py-4 rounded-xl text-sm hover:from-blue-500 hover:to-indigo-500 transition-all duration-200 shadow-lg shadow-blue-500/20 disabled:opacity-50">
                    BAYAR SEKARANG
                </button>

                <!-- Payment Methods (Adjusted for Desktop) -->
                <div class="grid grid-cols-4 lg:flex gap-2">
                    @foreach([['qris','QRIS'], ['tunai','TUNAI'], ['transfer','BANK'], ['split','SPLIT']] as [$val, $label])
                    <button onclick="selectPayment('{{ $val }}')" data-pay="{{ $val }}"
                        class="payment-btn bg-[#1a1f2e] border border-gray-800 lg:px-4 rounded-xl py-2 flex flex-col items-center gap-1 transition">
                        <span class="text-lg">{{ $val === 'qris' ? '📲' : ($val === 'tunai' ? '💵' : ($val === 'transfer' ? '🏦' : '✂️')) }}</span>
                        <span class="text-[9px] font-bold text-gray-400">{{ $label }}</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="paymentModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-end justify-center">
    <div class="bg-[#1a1f2e] w-full max-w-md rounded-t-3xl p-6">
        <h3 class="text-lg font-bold text-white mb-4">Konfirmasi Pembayaran</h3>
        <div class="space-y-3 mb-4">
            <div class="flex justify-between"><span class="text-gray-400">Total</span><span id="modalTotal" class="text-white font-bold"></span></div>
            <div class="flex justify-between"><span class="text-gray-400">Metode</span><span id="modalMethod" class="text-white font-bold"></span></div>
        </div>
        <div id="cashInput" class="mb-4 hidden">
            <label class="text-xs text-gray-400 block mb-1">Uang Diterima</label>
            <input id="amountPaidInput" type="number" placeholder="Masukkan nominal" min="0"
                class="w-full bg-[#111827] border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-blue-500">
            <p class="text-xs text-gray-400 mt-2">Kembalian: <span id="changeAmount" class="text-green-400 font-bold">Rp 0</span></p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <button onclick="closeModal()" class="bg-gray-700 text-white py-3 rounded-xl font-semibold">Batal</button>
            <button onclick="processPayment()" class="bg-blue-600 text-white py-3 rounded-xl font-semibold">Proses</button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">
    <div class="bg-[#1a1f2e] w-full max-w-sm mx-4 rounded-2xl p-6 text-center">
        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">Transaksi Berhasil!</h3>
        <p id="successCode" class="text-gray-400 text-sm mb-2"></p>
        <p id="successChange" class="text-green-400 font-bold text-lg mb-6"></p>
        <button onclick="resetTransaction()" class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold">Transaksi Baru</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = {};
let selectedPayment = 'tunai';
let totalAmount = 0;

function addToCart(el) {
    const id = el.dataset.id;
    const name = el.dataset.name;
    const price = parseFloat(el.dataset.price);
    const stock = parseInt(el.dataset.stock);
    if (cart[id] && cart[id].qty >= stock) {
        alert('Stok tidak mencukupi!'); return;
    }
    if (!cart[id]) cart[id] = { id, name, price, qty: 0 };
    cart[id].qty++;
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const countEl = document.getElementById('cartCount');
    let html = '';
    let total = 0;
    let count = 0;
    for (const id in cart) {
        const item = cart[id];
        const sub = item.price * item.qty;
        total += sub;
        count += item.qty;
        html += `<div class="bg-[#111827] rounded-lg p-2">
            <p class="text-[11px] text-white font-semibold leading-tight mb-1">${item.name}</p>
            <p class="text-[10px] text-blue-400">Rp ${item.price.toLocaleString('id-ID')}</p>
            <div class="flex items-center justify-between mt-1.5">
                <button onclick="changeQty('${id}', -1)" class="w-5 h-5 bg-gray-700 rounded text-white text-xs font-bold">−</button>
                <span class="text-xs text-white font-bold">${item.qty}</span>
                <button onclick="changeQty('${id}', 1)" class="w-5 h-5 bg-blue-600 rounded text-white text-xs font-bold">+</button>
            </div>
            <p class="text-[11px] text-white font-bold mt-1 text-right">Rp ${sub.toLocaleString('id-ID')}</p>
        </div>`;
    }
    container.innerHTML = html;
    countEl.textContent = count;
    const disc = parseInt(document.getElementById('discountInput')?.value || 0);
    totalAmount = Math.max(0, total - disc);
    document.getElementById('totalAmount').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID');
}

function changeQty(id, delta) {
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
}

function filterCategory(cat) {
    document.querySelectorAll('.category-btn').forEach(b => {
        if (b.dataset.cat === cat) {
            b.className = 'category-btn flex-shrink-0 text-xs font-semibold px-3 py-1.5 rounded-full transition-all bg-blue-600 text-white';
        } else {
            b.className = 'category-btn flex-shrink-0 text-xs font-semibold px-3 py-1.5 rounded-full transition-all bg-[#1a1f2e] text-gray-400 border border-gray-700 hover:border-blue-500 hover:text-white';
        }
    });
    document.querySelectorAll('.product-card').forEach(c => {
        c.style.display = (cat === 'semua' || c.dataset.category === cat) ? 'block' : 'none';
    });
}

document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(c => {
        c.style.display = c.dataset.name.toLowerCase().includes(q) ? 'block' : 'none';
    });
});

function selectPayment(method) {
    selectedPayment = method;
    document.querySelectorAll('.payment-btn').forEach(b => {
        b.classList.toggle('border-blue-500', b.dataset.pay === method);
        b.classList.toggle('ring-1', b.dataset.pay === method);
        b.classList.toggle('ring-blue-500', b.dataset.pay === method);
    });
}
selectPayment('tunai');

function toggleDiscount() {
    const el = document.getElementById('discountRow');
    el.classList.toggle('hidden');
}

document.getElementById('discountInput')?.addEventListener('input', renderCart);

function checkout() {
    if (Object.keys(cart).length === 0) { alert('Keranjang kosong!'); return; }
    document.getElementById('modalTotal').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID');
    document.getElementById('modalMethod').textContent = selectedPayment.toUpperCase();
    const cashEl = document.getElementById('cashInput');
    cashEl.classList.toggle('hidden', selectedPayment !== 'tunai');
    document.getElementById('paymentModal').classList.remove('hidden');
}

document.getElementById('amountPaidInput')?.addEventListener('input', function() {
    const paid = parseFloat(this.value) || 0;
    const change = Math.max(0, paid - totalAmount);
    document.getElementById('changeAmount').textContent = 'Rp ' + change.toLocaleString('id-ID');
});

function closeModal() {
    document.getElementById('paymentModal').classList.add('hidden');
}

async function processPayment() {
    const amountPaid = selectedPayment === 'tunai'
        ? parseFloat(document.getElementById('amountPaidInput').value) || totalAmount
        : totalAmount;

    const items = Object.values(cart).map(i => ({ product_id: i.id, qty: i.qty }));
    const discount = parseInt(document.getElementById('discountInput')?.value || 0);

    const res = await fetch('{{ route("transactions.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ items, payment_method: selectedPayment, amount_paid: amountPaid, discount })
    });

    const data = await res.json();
    if (data.success) {
        closeModal();
        document.getElementById('successCode').textContent = data.transaction_code;
        document.getElementById('successChange').textContent = data.change > 0 ? 'Kembalian: Rp ' + data.change.toLocaleString('id-ID') : '';
        document.getElementById('successModal').classList.remove('hidden');
    } else {
        alert(data.message || 'Terjadi kesalahan.');
    }
}

function resetTransaction() {
    cart = {};
    renderCart();
    document.getElementById('successModal').classList.add('hidden');
    document.getElementById('amountPaidInput').value = '';
}
</script>
@endpush
