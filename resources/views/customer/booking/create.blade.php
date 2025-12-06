@extends('layouts.app')

@section('title', 'Buat Pemesanan Baru')

@section('content')
    <div class="min-h-screen py-20 px-4 sm:px-6 lg:px-8 bg-fixed bg-cover bg-center"
         style="background-image: url('https://images.unsplash.com/photo-1542038784456-1ea0e93ca64b?w=1600&q=80');">
        
        <div class="absolute inset-0 bg-darkBg/90 dark:bg-white/90 transition-colors duration-500"></div>

        <div class="relative z-10 max-w-4xl mx-auto">
            
            <div class="text-center mb-10" data-aos="fade-down">
                <h1 class="text-4xl md:text-5xl font-heading font-bold text-primaryGold mb-4">
                    Buat Pesanan Baru
                </h1>
                <p class="text-gray-300 dark:text-gray-600 text-lg font-body">
                    Isi detail pesanan Anda untuk memulai sesi foto eksklusif.
                </p>
            </div>

            <div class="bg-neutralDark dark:bg-white p-8 md:p-10 rounded-2xl shadow-goldGlow border border-primaryGold/30 relative overflow-hidden" data-aos="fade-up">
                
                <form method="POST" action="{{ route('customer.booking.store') }}" id="bookingForm">
                    @csrf

                    <!-- SECTION 1: Layanan & Tim -->
                    <div class="mb-8 border-b border-gray-700 pb-8">
                        <h3 class="text-xl font-heading text-white dark:text-gray-900 mb-6 flex items-center">
                            <span class="bg-primaryGold text-darkBg rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm font-bold">1</span>
                            Pilih Layanan & Tim
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Layanan -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Kategori Layanan</label>
                                <select id="layanan_id" name="layanan_id" required onchange="calculateTotal()"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold transition-colors dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                                    <option value="" data-price="0">-- Pilih Layanan --</option>
                                    @foreach($layanans as $layanan)
                                        <option value="{{ $layanan->id }}" data-price="{{ $layanan->harga_dasar }}" {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                            {{ $layanan->nama }} (Mulai Rp{{ number_format($layanan->harga_dasar, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Fotografer -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Fotografer</label>
                                <select id="fotografer_id" name="fotografer_id" required onchange="calculateTotal()"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold transition-colors dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                                    <option value="" data-price="0">-- Pilih Fotografer --</option>
                                    @foreach($fotografer as $p)
                                        {{-- ✅ PERBAIKAN: Hapus referensi $p->base_rate --}}
                                        <option value="{{ $p->id }}" data-price="0" {{ old('fotografer_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- MUA (Opsional) -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Makeup Artist (Opsional)</label>
                                <select id="mua_id" name="mua_id" onchange="calculateTotal()"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold transition-colors dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                                    <option value="" data-price="0">-- Tidak Perlu MUA --</option>
                                    @foreach($mua as $p)
                                        {{-- ✅ PERBAIKAN: Hapus referensi $p->base_rate --}}
                                        <option value="{{ $p->id }}" data-price="0" {{ old('mua_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: Waktu & Lokasi -->
                    <div class="mb-8 border-b border-gray-700 pb-8">
                        <h3 class="text-xl font-heading text-white dark:text-gray-900 mb-6 flex items-center">
                            <span class="bg-primaryGold text-darkBg rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm font-bold">2</span>
                            Waktu & Lokasi
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Mulai -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Tanggal & Jam Mulai</label>
                                <input type="datetime-local" name="tanggal_waktu_mulai" required value="{{ old('tanggal_waktu_mulai') }}"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                            </div>

                            <!-- Durasi -->
                            <div>
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Durasi (Jam)</label>
                                <input type="number" id="durasi_jam" name="durasi_jam" min="1" value="{{ old('durasi_jam', 1) }}" required onchange="calculateTotal()"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900">
                            </div>

                            <!-- Lokasi -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Lokasi Pemotretan</label>
                                <input type="text" name="lokasi" required value="{{ old('lokasi') }}"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900"
                                    placeholder="Alamat lengkap atau nama studio">
                            </div>

                            <!-- Catatan -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-400 dark:text-gray-600 mb-2 uppercase tracking-wide">Catatan Tambahan (Opsional)</label>
                                <textarea name="catatan" rows="3"
                                    class="w-full rounded-xl bg-darkBg border border-gray-600 text-white p-4 focus:outline-none focus:border-primaryGold focus:ring-1 focus:ring-primaryGold dark:bg-gray-50 dark:border-gray-300 dark:text-gray-900"
                                    placeholder="Tema khusus, referensi gaya, dll.">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: Voucher & Pembayaran -->
                    <div class="mb-8">
                        <h3 class="text-xl font-heading text-white dark:text-gray-900 mb-6 flex items-center">
                            <span class="bg-primaryGold text-darkBg rounded-full w-8 h-8 flex items-center justify-center mr-3 text-sm font-bold">3</span>
                            Voucher & Pembayaran
                        </h3>

                        <!-- Voucher Input -->
                        <div class="bg-darkBg dark:bg-gray-100 p-6 rounded-xl border border-gray-700 dark:border-gray-300 mb-6">
                            <label class="block text-sm font-bold text-primaryGold mb-2 uppercase tracking-wide">Kode Promo</label>
                            <div class="flex gap-3">
                                <input type="text" id="voucher_code_input" name="voucher_code" 
                                    class="flex-1 rounded-lg bg-neutralDark border border-gray-600 text-white px-4 py-3 focus:outline-none focus:border-primaryGold dark:bg-white dark:text-gray-900 dark:border-gray-300 uppercase"
                                    placeholder="Masukkan kode voucher">
                                <button type="button" onclick="checkVoucher()"
                                    class="bg-gray-700 text-white px-6 py-3 rounded-lg font-bold hover:bg-primaryGold hover:text-darkBg transition-all dark:bg-gray-300 dark:text-gray-900 dark:hover:bg-primaryGold">
                                    Apply
                                </button>
                            </div>
                            <p id="voucher_message" class="text-sm mt-2"></p>
                        </div>

                        <!-- Ringkasan Harga -->
                        <div class="text-right space-y-2">
                            <div class="flex justify-between text-gray-400 dark:text-gray-600 text-lg">
                                <span>Subtotal Estimasi:</span>
                                <span id="display_subtotal">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-green-500 text-lg" id="discount_row" style="display: none;">
                                <span>Diskon Voucher:</span>
                                <span id="display_discount">- Rp 0</span>
                            </div>
                            <div class="flex justify-between text-3xl font-heading font-bold text-white dark:text-gray-900 pt-4 border-t border-gray-700 mt-2">
                                <span>Total Bayar:</span>
                                <span id="display_total" class="text-primaryGold">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 rounded-xl font-bold text-lg uppercase tracking-widest shadow-lg transform transition-all duration-300
                                               bg-gradient-to-r from-primaryGold to-[#b89548] text-darkBg 
                                               hover:shadow-goldGlow hover:scale-[1.01] active:scale-95">
                        Lanjut ke Pembayaran
                    </button>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentSubtotal = 0;
    let currentDiscount = 0;

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function calculateTotal() {
        const layananSelect = document.getElementById('layanan_id');
        const fotograferSelect = document.getElementById('fotografer_id');
        const muaSelect = document.getElementById('mua_id');
        const durasiInput = document.getElementById('durasi_jam');

        const hargaLayanan = parseFloat(layananSelect.options[layananSelect.selectedIndex]?.dataset.price || 0);
        // Rate pekerja sekarang 0 karena tidak ada base_rate
        const rateFotografer = parseFloat(fotograferSelect.options[fotograferSelect.selectedIndex]?.dataset.price || 0);
        const rateMua = parseFloat(muaSelect.options[muaSelect.selectedIndex]?.dataset.price || 0);
        const durasi = parseFloat(durasiInput.value || 1);

        const totalRatePekerja = (rateFotografer + rateMua) * durasi;
        currentSubtotal = hargaLayanan + totalRatePekerja;

        if(currentDiscount > 0) {
             if(currentDiscount > currentSubtotal) currentDiscount = currentSubtotal;
        }

        updateDisplay();
    }

    function updateDisplay() {
        const finalTotal = Math.max(0, currentSubtotal - currentDiscount);

        document.getElementById('display_subtotal').innerText = formatRupiah(currentSubtotal);
        document.getElementById('display_discount').innerText = '- ' + formatRupiah(currentDiscount);
        document.getElementById('display_total').innerText = formatRupiah(finalTotal);

        const discountRow = document.getElementById('discount_row');
        discountRow.style.display = currentDiscount > 0 ? 'flex' : 'none';
    }

    function checkVoucher() {
        const code = document.getElementById('voucher_code_input').value;
        const messageEl = document.getElementById('voucher_message');

        if (!code) {
            messageEl.innerHTML = '<span class="text-red-500">Masukkan kode voucher terlebih dahulu.</span>';
            return;
        }

        if (currentSubtotal <= 0) {
            messageEl.innerHTML = '<span class="text-red-500">Pilih layanan dulu sebelum menggunakan voucher.</span>';
            return;
        }

        messageEl.innerHTML = '<span class="text-gray-400">Memeriksa...</span>';

        fetch('{{ route("customer.voucher.validate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: code,
                subtotal: currentSubtotal
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.valid) {
                currentDiscount = data.discount;
                messageEl.innerHTML = `<span class="text-green-500">✓ ${data.message} Hemat ${formatRupiah(currentDiscount)}</span>`;
                updateDisplay();
            } else {
                currentDiscount = 0;
                messageEl.innerHTML = `<span class="text-red-500">✕ ${data.message}</span>`;
                updateDisplay();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            messageEl.innerHTML = '<span class="text-red-500">Terjadi kesalahan sistem.</span>';
        });
    }
</script>
@endpush