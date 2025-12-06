<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $payment->order_id }} - PhotoSoed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; margin: 0; }
            @page { margin: 0; size: auto; }
            .print-container { box-shadow: none; border: none; margin: 0; padding: 20px; max-width: 100%; }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    {{-- Toolbar (Hilang saat diprint) --}}
    <div class="no-print bg-gray-800 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <a href="{{ route('admin.payments.index') }}" class="text-gray-300 hover:text-white flex items-center gap-2 transition">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <div class="flex gap-3">
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    {{-- Kertas Invoice --}}
    <div class="print-container max-w-3xl mx-auto bg-white p-12 my-8 rounded-xl shadow-2xl border border-gray-200">
        
        {{-- Header --}}
        <div class="flex justify-between items-start border-b-2 border-gray-100 pb-8 mb-8">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">INVOICE</h1>
                <p class="text-gray-500 mt-1">Original Receipt</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-gray-800">PhotoSoed Studio</h2>
                <p class="text-sm text-gray-500">Jln. Kampus No. 12, Purwokerto</p>
                <p class="text-sm text-gray-500">support@photosoed.com</p>
                <p class="text-sm text-gray-500">+62 812 3456 7890</p>
            </div>
        </div>

        {{-- Info Tagihan --}}
        <div class="flex justify-between mb-10">
            <div class="w-1/2">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">DITAGIHKAN KEPADA</h3>
                <p class="font-bold text-lg text-gray-900">{{ $payment->booking->user->name ?? 'User Terhapus' }}</p>
                <p class="text-gray-600">{{ $payment->booking->user->email ?? '-' }}</p>
            </div>
            <div class="w-1/2 text-right">
                <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-right justify-end content-end">
                    <div class="text-xs font-bold text-gray-400 uppercase">ORDER ID</div>
                    <div class="font-mono font-bold text-gray-800">{{ $payment->order_id }}</div>
                    
                    <div class="text-xs font-bold text-gray-400 uppercase">TANGGAL</div>
                    <div class="font-bold text-gray-800">{{ $payment->created_at->format('d M Y') }}</div>

                    <div class="text-xs font-bold text-gray-400 uppercase self-center">STATUS</div>
                    <div>
                        @if(in_array($payment->status, ['success', 'settlement', 'capture']))
                            <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-bold uppercase border border-green-200">LUNAS</span>
                        @elseif($payment->status == 'pending')
                            <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-xs font-bold uppercase border border-yellow-200">PENDING</span>
                        @else
                            <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded text-xs font-bold uppercase border border-red-200">{{ strtoupper($payment->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Layanan --}}
        <div class="mb-8">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-800">
                        <th class="py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Layanan / Deskripsi</th>
                        <th class="py-3 text-right text-xs font-bold text-gray-800 uppercase tracking-wider">Harga</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <tr class="border-b border-gray-200">
                        <td class="py-4">
                            <p class="font-bold text-gray-900">{{ $payment->booking->layanan->nama ?? 'Layanan Tidak Ditemukan' }}</p>
                            <div class="text-sm text-gray-500 mt-1">
                                Jadwal: {{ $payment->booking->tanggal_waktu_mulai ? \Carbon\Carbon::parse($payment->booking->tanggal_waktu_mulai)->translatedFormat('d F Y, H:i') : '-' }} <br>
                                Fotografer: {{ $payment->booking->fotografer->user->name ?? '-' }} | MUA: {{ $payment->booking->mua->user->name ?? '-' }}
                            </div>
                        </td>
                        <td class="py-4 text-right font-bold align-top">
                            Rp{{ number_format($payment->booking->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Ringkasan Harga --}}
        <div class="flex justify-end mb-12">
            <div class="w-1/2 space-y-3">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal Layanan</span>
                    <span>Rp{{ number_format($payment->booking->total_harga + ($payment->booking->discount_amount ?? 0), 0, ',', '.') }}</span>
                </div>
                @if($payment->booking->discount_amount > 0)
                <div class="flex justify-between text-red-600">
                    <span>Diskon ({{ $payment->booking->voucher_code }})</span>
                    <span>- Rp{{ number_format($payment->booking->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between border-t-2 border-gray-800 pt-3">
                    <span class="text-lg font-bold text-gray-900">TOTAL BAYAR</span>
                    <span class="text-lg font-bold text-gray-900">Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="text-center text-xs text-gray-400 pt-8 border-t border-gray-100">
            <p>Terima kasih atas kepercayaan Anda.</p>
            <p>Dokumen ini adalah bukti pembayaran yang sah yang diterbitkan oleh sistem PhotoSoed.</p>
        </div>

    </div>

</body>
</html>