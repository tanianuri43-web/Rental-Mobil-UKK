<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pemesanan | S4B Rent Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS Tambahan (Menggantikan @apply) */
        .btn-disabled {
            background-color: #9ca3af; /* bg-gray-400 */
            cursor: not-allowed;
            /* Pastikan hover juga dinonaktifkan di sini */
        }
        .btn-disabled:hover {
            background-color: #9ca3af; /* hover:bg-gray-400 */
        }
        #receipt-content {
            background-color: white;
            padding: 2rem; /* p-8 */
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); /* shadow-lg */
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <div class="max-w-4xl mx-auto pt-8 px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-center mb-10 relative">
        <a href="{{ url('/') }}#menu-mobil" class="absolute left-0 text-gray-600 hover:text-red-600 transition duration-200">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-4xl font-extrabold text-gray-900">Struk Pemesanan</h1>
    </div>
    </div>

        <div id="receipt-content" class="mb-8">
            
            <div class="text-center mb-8">
                <p class="text-xl font-semibold text-gray-800">Booking ID: #S4B-{{ rand(1000, 9999) }}</p>
                <p class="text-sm text-gray-500">Tanggal Transaksi: {{ date('d F Y H:i') }}</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 border-t border-gray-200 pt-6">
                
                <div class="space-y-6">
                    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2 mb-4">Data Pemesan</h2>
                    
                    @php
                        // Contoh Data Statis. Di Back-end, ini harus diisi dari database.
                        $userData = [
                            'Username' => 'Example.Person',
                            'Email' => 'example@gmail.com',
                            'No. Telepon' => '+62 812xxxxxx',
                            'Password' => '*********', 
                        ];
                    @endphp

                    @foreach($userData as $label => $value)
                        <div>
                            <p class="font-bold text-gray-900">{{ $label }}</p>
                            <p class="text-gray-600 text-base">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800 border-b pb-2 mb-4">Spesifikasi Pesanan</h2>
    
    @php
        // Contoh Data Statis Pesanan.
        $orderData = [
            'Mobil Dipesan' => 'Toyota Camry',
            'Lokasi Pick-up' => 'Bandara Ahmad Yani, Kota Semarang',
            'Tanggal Sewa' => '5 October 2025 (11.00 AM)',
            'Tanggal Kembali' => '10 October 2025 (13.00 PM)',
            'Durasi Sewa' => '5 Hari',
            // Tambahkan data supir di sini
            'Menggunakan Supir' => true, // Contoh: set ke true atau false
        ];

        // --- Logika Penambahan Harga Supir (FRONT-END SIMULASI) ---
        $basePrice = 4500000; // Harga dasar sewa mobil
        $driverFee = $orderData['Menggunakan Supir'] ? 100000 * $orderData['Durasi Sewa'][0] : 0; // Rp 100.000 per hari
        $finalPrice = $basePrice + $driverFee;

        // Fungsi untuk format angka ke Rupiah
        function formatRupiah($number) {
            return 'Rp ' . number_format($number, 0, ',', '.');
        }
    @endphp

    @foreach($orderData as $label => $value)
        @if ($label !== 'Menggunakan Supir' && $label !== 'Durasi Sewa') 
        <div>
            <p class="font-bold text-gray-900">{{ $label }}</p>
            <p class="text-gray-600 text-base">{{ $value }}</p>
        </div>
        @endif
    @endforeach
    
    <div>
        <p class="font-bold text-gray-900">Supir</p>
        <p class="text-base {{ $orderData['Menggunakan Supir'] ? 'text-green-600' : 'text-red-600' }}">
            {{ $orderData['Menggunakan Supir'] ? 'Ya (Tambahan biaya per hari)' : 'Tidak' }}
        </p>
    </div>

    <div class="pt-4 border-t border-gray-300 space-y-2">
        <div class="flex justify-between text-base text-gray-700">
            <p>Harga Sewa Dasar ({{ $orderData['Durasi Sewa'] }})</p>
            <p>{{ formatRupiah($basePrice) }}</p>
        </div>
        <div class="flex justify-between text-base text-gray-700">
            <p>Biaya Supir</p>
            <p class="text-red-600 font-semibold">{{ formatRupiah($driverFee) }}</p>
        </div>
    </div>
    
    <div class="pt-4 border-t border-gray-300">
        <p class="font-bold text-2xl text-red-600">Total Harga Akhir</p>
        <p class="text-3xl font-extrabold text-red-700">{{ formatRupiah($finalPrice) }}</p>
    </div>
</div>

        @php
            $is_admin = false; // ASUMSI: User bukan Admin
            $is_paid = false;  // ASUMSI: Pembayaran belum dikonfirmasi
        @endphp
        
        <div class="flex flex-col md:flex-row justify-center gap-4 mt-8">
            
            <button class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-300 shadow-md">
                Download Struk (PDF)
            </button>
            
            @if($is_admin)
                <button 
                    class="px-8 py-3 font-semibold rounded-lg shadow-md transition duration-300 
                    {{ $is_paid ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-400 hover:bg-gray-500' }} text-white"
                >
                    {{ $is_paid ? 'Pembayaran Dikonfirmasi' : 'Konfirmasi Pembayaran' }}
                </button>
            @else
                <button 
                    disabled
                    class="px-8 py-3 btn-disabled text-white font-semibold rounded-lg shadow-md"
                >
                    Menunggu Konfirmasi Admin
                </button>
            @endif

        </div>
        
    </div>

</body>
</html>