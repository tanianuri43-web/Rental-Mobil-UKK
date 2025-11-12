<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | S4B Rent Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS untuk kontainer riwayat */
        .history-card {
            background-color: white;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <div class="max-w-4xl mx-auto pt-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center mb-10 relative">
            <a href="{{ url('/') }}" class="absolute left-0 text-gray-600 hover:text-red-600 transition duration-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900">Riwayat Pesanan Anda</h1>
        </div>

        @php
            // SIMULASI DATA RIWAYAT dari database
            $orderHistory = [
                [
                    'id' => 8765,
                    'mobil' => 'Kijang Innova',
                    'supir' => false,
                    'sewa_hari' => 3,
                    'tgl_transaksi' => '10 November 2025 15:30',
                    'pickup_date' => '15 Nov 2025 (09.00 AM)',
                    'return_date' => '18 Nov 2025 (09.00 AM)',
                    'base_price' => 3000000,
                    'status_bayar' => 'Dikonfirmasi',
                    'color' => 'text-green-600'
                ],
                [
                    'id' => 9876,
                    'mobil' => 'Toyota Camry',
                    'supir' => true,
                    'sewa_hari' => 5,
                    'tgl_transaksi' => '5 November 2025 10:15',
                    'pickup_date' => '10 Nov 2025 (11.00 AM)',
                    'return_date' => '15 Nov 2025 (13.00 PM)',
                    'base_price' => 4500000,
                    'status_bayar' => 'Menunggu Pembayaran',
                    'color' => 'text-yellow-600'
                ],
            ];
            
            function formatRupiah($number) {
                return 'Rp ' . number_format($number, 0, ',', '.');
            }
        @endphp

        @foreach($orderHistory as $order)
            @php
                $driverFee = $order['supir'] ? 100000 * $order['sewa_hari'] : 0; 
                $finalPrice = $order['base_price'] + $driverFee;
            @endphp

            <div class="history-card">
                
                <div class="flex justify-between items-center pb-4 border-b border-gray-200 mb-4">
                    <p class="text-xl font-bold text-gray-800">Booking ID: #S4B-{{ $order['id'] }}</p>
                    <p class="text-sm {{ $order['color'] }} font-semibold">{{ $order['status_bayar'] }}</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-2">
                    
                    <div class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-800 border-b pb-2 mb-4">Data Pemesan</h2>
                        <div><p class="font-bold text-gray-900">Username</p><p class="text-gray-600 text-base">Example.Person</p></div>
                        <div><p class="font-bold text-gray-900">Email</p><p class="text-gray-600 text-base">example@gmail.com</p></div>
                        <div><p class="font-bold text-gray-900">No. Telepon</p><p class="text-gray-600 text-base">+62 812xxxxxx</p></div>
                        <div><p class="font-bold text-gray-900">Tgl Transaksi</p><p class="text-gray-600 text-base">{{ $order['tgl_transaksi'] }}</p></div>
                    </div>

                    <div class="space-y-6">
                        <h2 class="text-2xl font-bold text-gray-800 border-b pb-2 mb-4">Detail Pesanan</h2>
                        
                        <div><p class="font-bold text-gray-900">Mobil Dipesan</p><p class="text-gray-600 text-base">{{ $order['mobil'] }}</p></div>
                        <div><p class="font-bold text-gray-900">Tanggal Sewa</p><p class="text-gray-600 text-base">{{ $order['pickup_date'] }}</p></div>
                        <div><p class="font-bold text-gray-900">Tanggal Kembali</p><p class="text-gray-600 text-base">{{ $order['return_date'] }}</p></div>
                        
                        <div>
                            <p class="font-bold text-gray-900">Supir</p>
                            <p class="text-base {{ $order['supir'] ? 'text-green-600' : 'text-red-600' }}">
                                {{ $order['supir'] ? 'Ya' : 'Tidak' }}
                            </p>
                        </div>
                        
                        <div class="pt-4 border-t border-gray-300 space-y-2">
                            <div class="flex justify-between text-base text-gray-700">
                                <p>Harga Sewa Dasar ({{ $order['sewa_hari'] }} Hari)</p>
                                <p>{{ formatRupiah($order['base_price']) }}</p>
                            </div>
                            <div class="flex justify-between text-base text-gray-700">
                                <p>Biaya Supir</p>
                                <p class="text-red-600 font-semibold">{{ formatRupiah($driverFee) }}</p>
                            </div>
                        </div>
                        
                        <div class="pt-2 border-t border-gray-300">
                            <p class="font-bold text-2xl text-red-600">Total Harga Akhir</p>
                            <p class="text-3xl font-extrabold text-red-700">{{ formatRupiah($finalPrice) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if(empty($orderHistory))
        <div class="text-center py-12 text-gray-500">
            <p class="text-xl">Anda belum memiliki riwayat pesanan.</p>
            <a href="{{ url('/') }}#menu-mobil" class="text-blue-600 hover:underline mt-2 inline-block">Mulai pesan sekarang!</a>
        </div>
        @endif

    </div>
</body>
</html>