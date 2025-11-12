<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Edit Mobil</title>
    @vite('resources/css/app.css') 
</head>
<body>

<div class="flex min-h-screen">
    
    <aside class="w-64 bg-red-600 text-white shadow-xl flex flex-col">
        <div class="p-6 border-b border-red-700">
            <div class="flex items-center space-x-3">
                <svg class="w-12 h-12 text-white bg-red-800 rounded-full p-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <div>
                    <p class="text-sm">Nama Panjang Orang</p>
                    <h2 class="text-xl font-bold">ADMIN 1</h2>
                </div>
            </div>
        </div>

        <nav class="flex-grow p-4 space-y-2">
            <a href="#" class="block p-3 hover:bg-red-700 rounded-lg text-lg">General Report</a>
            <a href="#" class="block p-3 hover:bg-red-700 rounded-lg text-lg">Add New Car</a>
            <a href="#" class="block p-3 bg-red-700 rounded-lg text-lg font-bold shadow-inner">Edit Existing Car</a>
        </nav>
    </aside>

    <main class="flex-1 p-10 bg-gray-50">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-8 border-b pb-4">Edit Existing Car for Rental</h1>

        <div class="flex space-x-10">
            
            <div class="flex-1 space-y-8">
                
                <div class="space-y-2">
                    <label class="text-2xl font-bold text-gray-700">Car Name</label>
                    <input type="text" value="Toyota Camry" class="w-full p-3 border border-gray-300 rounded-lg text-lg shadow-sm focus:border-red-500 focus:ring-red-500">
                </div>
                
                <div class="space-y-2">
                    <label class="text-2xl font-bold text-gray-700">Price</label>
                    <div class="flex items-center">
                        <input type="text" value="xxx.xxx" class="w-48 p-3 border border-gray-300 rounded-l-lg text-lg shadow-sm focus:border-red-500 focus:ring-red-500 text-right">
                        <span class="p-3 bg-gray-200 border border-gray-300 border-l-0 rounded-r-lg text-lg text-gray-600">Rp. Per hari</span>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h2 class="text-2xl font-bold text-gray-700">Spesifikasi</h2>
                    
                    <div class="grid grid-cols-2 gap-x-10 gap-y-6">
                        
                        @php
                            $specs = [
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>', 'label' => 'Transmisi', 'input' => '<span class="bg-green-500 text-white font-semibold py-1 px-3 rounded-full text-sm">Automatic</span>'],
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21 17h-1.5L18 10h-2V5h-2V3h-2v2H7.5L6 10H4v7H2v2h2v-2h1.5l1.5-7h9L19 17h2v-2h-2v-2h2v-2zM12 5h2v2h-2V5z"/></svg>', 'label' => 'Tempat duduk', 'input' => '<input type="number" value="4" class="w-16 p-1 border border-red-600 rounded text-center text-lg focus:ring-red-500 focus:border-red-500">'],
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zM12 6c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6z"/> </svg>', 'label' => 'Warna', 'input' => '<input type="text" value="Red" class="w-24 p-1 border border-red-600 rounded text-center text-lg focus:ring-red-500 focus:border-red-500">'],
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 9H4c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-6c0-1.1-.9-2-2-2zm-1 9H5v-4h14v4zm0-6H5V7h14v5zM5 5h14v2H5z"/></svg>', 'label' => 'Bagasi', 'input' => '<input type="number" value="1" class="w-16 p-1 border border-red-600 rounded text-center text-lg focus:ring-red-500 focus:border-red-500">'],
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>', 'label' => 'Bahan Bakar', 'input' => '<input type="text" value="Gas" class="w-24 p-1 border border-red-600 rounded text-center text-lg focus:ring-red-500 focus:border-red-500">'],
                                ['icon' => '<svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.38 0 2.5 1.12 2.5 2.5S13.38 10 12 10 9.5 8.88 9.5 7.5 10.62 5 12 5zm0 14c-2.73 0-5.59-1.29-8-3.44C4.34 13.9 8.04 12 12 12s7.66 1.9 8 3.56c-2.41 2.15-5.27 3.44-8 3.44z"/></svg>', 'label' => 'Pengemudi', 'input' => '<span class="bg-green-500 text-white font-semibold py-1 px-3 rounded-full text-sm">Yes</span>'],
                            ];
                        @endphp

                        @foreach ($specs as $spec)
                        <div class="flex items-center space-x-3">
                            {!! $spec['icon'] !!}
                            <label class="text-lg text-gray-700 font-medium">{{ $spec['label'] }}</label>
                            <div class="flex-grow flex justify-end">
                                {!! $spec['input'] !!}
                            </div>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
                
                <button class="mt-8 bg-red-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:bg-red-700 transition duration-150">
                    Simpan Perubahan
                </button>
                
            </div>
            
            <div class="w-64 space-y-4">
                <div class="bg-white p-2 rounded-lg shadow-md border-2 border-red-600">
                    {{--  --}}
                    <img src="https://images.unsplash.com/photo-1594954002636-613d94060b94" alt="Car Image 1" class="w-full h-auto rounded">
                </div>
                <div class="bg-white p-2 rounded-lg shadow-md">
                    {{--  --}}
                    <img src="https://images.unsplash.com/photo-1555029094-1b151121d157" alt="Car Image 2" class="w-full h-auto rounded">
                </div>
                <div class="bg-white p-2 rounded-lg shadow-md">
                    {{--  --}}
                    <img src="https://images.unsplash.com/photo-1549927944-118831f51086" alt="Car Image 3" class="w-full h-auto rounded">
                </div>
            </div>
            
        </div>
    </main>
</div>

</body>
</html>