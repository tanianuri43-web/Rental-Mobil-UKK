@props(['name', 'price', 'color', 'image_url', 'is_selected' => false])

<div class="bg-white rounded-lg p-4 border border-gray-200 shadow-md 
            transition duration-300 transform 
            hover:border-blue-500 hover:border-4 hover:shadow-xl hover:scale-[1.01]">
    <div class="bg-white rounded-lg p-4">
    
    <h3 class="text-xl font-bold mb-4 text-center">{{ $name }}</h3>

    <div class="flex space-x-4 mb-4 items-center">
        <div class="w-1/2">
            <img src="{{ $image_url }}" alt="{{ $name }}" class="w-full h-auto object-cover rounded">
        </div>

        <div class="w-1/2 text-right">
            <p class="text-sm text-gray-800 font-semibold">{{ $price }}</p>
            <p class="text-sm text-gray-500 mb-2">Per hari</p>
            <p class="text-sm text-green-600 font-medium">Pembatalan Gratis</p>
            
            <a href="{{ url('/car/1') }}" class="mt-2 w-full bg-red-600 text-white py-1.5 text-sm font-semibold rounded hover:bg-red-700 transition block text-center">
    Lihat Tawaran
</a>
        </div>
    </div>

    <hr class="my-4">

    <div class="grid grid-cols-2 gap-4 text-sm">
        @php
            $specs = [
                ['icon' => 'transmisi.svg', 'label' => 'Transmisi', 'value' => 'Automatic'],
                ['icon' => 'bagasi.svg', 'label' => 'Bagasi', 'value' => '1'],
                ['icon' => 'kursi.svg', 'label' => 'Tempat duduk', 'value' => '4'],
                ['icon' => 'bensin.svg', 'label' => 'Bahan Bakar', 'value' => 'Bensin'],
                ['icon' => 'warna.svg', 'label' => 'Warna', 'value' => $color],
                ['icon' => 'sopir.svg', 'label' => 'Pengemudi', 'value' => 'Ya'],
            ];
        @endphp
        
        @foreach($specs as $spec)
            <div class="flex items-center space-x-2">
                <div class="bg-red-600 p-1 rounded-full text-white">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.69C17.176 19.29 21 14.59 21 9c0-1.748-.5-3.45-1.382-4.966z"></path></svg>
                </div>
                <div class="leading-none">
                    <p class="font-medium">{{ $spec['label'] }}</p>
                    <p class="text-xs text-gray-500">{{ $spec['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
</div>