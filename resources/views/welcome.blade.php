<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S4B Rent Car - Drive Your Way</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS Tambahan untuk gradien overlay dari sebelumnya */
        .hero-overlay {
            background: linear-gradient(to right, rgba(0, 0, 0, 1) 40%, rgba(0, 0, 0, 0) 100%);
        }
        
        /* Efek Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-transparent absolute w-full z-10 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            
            <a href="/" class="text-xl font-bold text-white tracking-widest flex items-center">
                <div class="bg-red-600 px-2 py-1 rounded shadow-lg">
                    <span class="text-sm font-black italic">S4B</span>
                </div>
                <span class="ml-2 text-xs text-red-600 font-semibold uppercase hidden sm:block">Rent Car Service</span>
            </a>

            <div class="flex items-center space-x-6 text-white font-medium">
                <a href="/" class="hover:text-red-500 transition duration-300">Home</a>
                <a href="#about-us" class="hover:text-red-500 transition duration-300">About Us</a>
                <a href="#vision-mission" class="hover:text-red-500 transition duration-300">Visi & Misi</a>
                <a href="#menu-mobil" class="hover:text-red-500 transition duration-300">Menu</a>
                <a href="/history" class="text-white hover:text-red-500 transition duration-300 mx-4">Riwayat</a>
                <a href="#contact" class="hover:text-red-500 transition duration-300">Contact</a>
                
                <a href="/login" class="flex items-center space-x-1 hover:text-red-500 transition duration-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    <span>Login</span>
                </a>
            </div>
        </div>
    </nav>

    <header class="relative w-full h-screen overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('URL_GAMBAR_MOBIL_ANDa');"> 
            
            <div class="absolute inset-0 bg-black bg-opacity-30"></div> 
            
            <div class="hero-overlay absolute inset-0"></div>
        </div>

        <div class="absolute top-0 left-0 w-full h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between w-full">
                
                <div class="flex flex-col justify-center h-full w-full md:w-1/2 text-white p-4">
                    <p class="text-6xl sm:text-7xl lg:text-8xl font-extrabold leading-none tracking-tight">
                        Drive Your Way
                    </p>
                    <a href="/book-now" class="mt-8 px-8 py-3 w-max bg-red-600 text-white font-semibold rounded shadow-xl hover:bg-red-700 transition duration-300 transform hover:scale-105">
                        Book Now
                    </a>
                </div>

                <div class="absolute bottom-10 right-10 hidden md:block">
                    <span class="text-5xl lg:text-7xl font-black text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">
                        TOYOTA CAMRY
                    </span>
                </div>

            </div>
        </div>
    </header>

</header> 

    <section id="about-us" class="bg-gray-100 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-blue-100">
                <div class="flex flex-col lg:flex-row">
                    
                    <div class="lg:w-1/2 p-4 lg:p-8 space-y-4">
                        
                        <div class="rounded-lg overflow-hidden border-4 border-blue-500 shadow-md">
                            <img src="URL_GAMBAR_BILLBOARD_ANDA" alt="Logo S4B Sukses Abadi Bersama di Billboard" class="w-full h-auto object-cover">
                        </div>
                        
                        <div class="flex space-x-4">
                            <div class="w-1/2 rounded-lg overflow-hidden shadow-md">
                                <img src="URL_GAMBAR_GEDUNG_ANDA" alt="Logo S4B di Gedung" class="w-full h-auto object-cover">
                            </div>
                            <div class="w-1/2 rounded-lg overflow-hidden shadow-md">
                                <img src="URL_GAMBAR_MOBIL_RENTAL_ANDA" alt="Deretan Mobil Rental S4B" class="w-full h-auto object-cover">
                            </div>
                        </div>

                    </div>
                    
                    <div class="lg:w-1/2 p-8 lg:p-12">
                        <h2 class="text-4xl font-bold text-gray-800 mb-6">Tentang PT. Sukses Abadi Bersama</h2>
                        <div class="text-gray-600 space-y-4 text-justify">
                            <p>
                                **PT. Sukses Abadi Bersama** adalah perusahaan jasa rental mobil yang berkomitmen memberikan layanan transportasi yang **aman, nyaman, dan terpercaya**. Sejak berdiri, kami terus berupaya menghadirkan armada kendaraan yang terawat, pilihan mobil yang beragam, serta pelayanan ramah dan profesional untuk memenuhi kebutuhan perjalanan pribadi, bisnis, maupun keperluan khusus lainnya.
                            </p>
                            <p>
                                Dengan dukungan tim yang berpengalaman dan sistem pemesanan yang mudah, kami ingin memastikan setiap pelanggan mendapatkan pengalaman berkendara yang menyenangkan, tepat waktu, dan sesuai anggaran. **Kepercayaan pelanggan adalah prioritas kami**, sehingga kualitas layanan dan keamanan selalu menjadi fokus utama.
                            </p>
                            <p>
                                Baik untuk perjalanan harian, liburan keluarga, perjalanan dinas, atau acara spesial, **PT. Sukses Abadi Bersama** siap menjadi partner transportasi yang dapat diandalkan.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</section>

    <section id="vision-mission" class="py-16 lg:py-24 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-red-600 text-white p-8 md:p-12 rounded-xl shadow-2xl">
                
                <div class="text-center mb-10">
                    <h2 class="text-5xl font-extrabold pb-2 inline-block relative">
                        Visi & Misi
                        <span class="absolute left-0 right-0 bottom-0 h-1 bg-blue-400"></span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                    
                    <div>
                        <h3 class="text-4xl font-bold mb-4">Visi Kami</h3>
                        <p class="text-lg leading-relaxed text-red-100">
                            Menjadi perusahaan rental mobil terpercaya yang memberikan layanan transportasi terbaik, aman, dan nyaman, serta menjadi pilihan utama pelanggan di seluruh Indonesia.
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="text-4xl font-bold mb-4">Misi Kami</h3>
                        <p class="text-lg leading-relaxed text-red-100">
                            Menyediakan armada kendaraan yang selalu bersih, terawat, dan siap digunakan dan memberikan pelayanan ramah, cepat, dan profesional demi kepuasan pelanggan.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </section>

    </section>

    <section id="menu-mobil" class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <h2 class="text-4xl lg:text-5xl font-extrabold text-center text-gray-800 mb-12">
                Pilih Kendaraan Anda
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @include('components.car-card', [
                    'name' => 'Kijang Innova',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'White',
                    'image_url' => 'URL_GAMBAR_INNOVA_PUTIH', // Ganti dengan URL gambar
                    'is-selected' => true,
                ])
                @include('components.car-card', [
                    'name' => 'Toyota Camry',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'Red',
                    'image_url' => 'URL_GAMBAR_CAMRY_MERAH', // Ganti dengan URL gambar
                    'is-selected' => true,
                ])
                @include('components.car-card', [
                    'name' => 'Avanza',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'Black',
                    'image_url' => 'URL_GAMBAR_AVANZA_HITAM', // Ganti dengan URL gambar
                    'is-selected' => true,
                ])
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @include('components.car-card', [
                    'name' => 'Kijang Innova',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'White',
                    'image_url' => 'URL_GAMBAR_INNOVA_PUTIH', // Ganti dengan URL gambar
                    'is-selected' => true,
                ])
                @include('components.car-card', [
                    'name' => 'Toyota Camry',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'Red',
                    'image_url' => 'URL_GAMBAR_CAMRY_MERAH', // Ganti dengan URL gambar
                ])
                @include('components.car-card', [
                    'name' => 'Avanza',
                    'price' => 'Rp.xxx.xxx',
                    'color' => 'Black',
                    'image_url' => 'URL_GAMBAR_AVANZA_HITAM', // Ganti dengan URL gambar
                    
                ])
            </div>

        </div>
    </section>

</section>

    <section id="contact" class="bg-gray-900 text-white py-16 lg:py-24" 
        style="background-image: url('URL_GAMBAR_BACKGROUND_GELAP'); background-size: cover; background-attachment: fixed;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <h2 class="text-4xl lg:text-5xl font-extrabold text-center mb-12">
                Contacts
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 border-t border-gray-700 pt-8">
                
                <div>
                    <h3 class="text-xl font-bold mb-6 text-red-500">Call Center</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xl font-semibold">+62 812-xxxx-xxxx</p>
                            <p class="text-sm text-gray-400">Nama panjang orang</p>
                        </div>
                        <div>
                            <p class="text-xl font-semibold">+62 812-xxxx-xxxx</p>
                            <p class="text-sm text-gray-400">Nama panjang orang</p>
                        </div>
                        <div>
                            <p class="text-xl font-semibold">+62 812-xxxx-xxxx</p>
                            <p class="text-sm text-gray-400">Nama panjang orang</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-6 text-red-500">Address</h3>
                    <div class="space-y-2">
                        <p><span class="font-semibold">Alamat :</span> Jl.Jalanin aja dulu</p>
                        <p><span class="font-semibold">Zip :</span> 50111</p>
                        <p><span class="font-semibold">Kota :</span> Semarang</p>
                    </div>
                    
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-200 text-2xl">
                            💬
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-200 text-2xl">
                            📘
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-200 text-2xl">
                            🐦
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-200 text-2xl">
                            📸
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-200 text-2xl">
                            ➕
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-6 text-red-500">Quick Links</h3>
                    <div class="space-y-2">
                        <a href="#" class="block hover:text-red-500 transition duration-200">Homepage</a>
                        <a href="#about-us" class="block hover:text-red-500 transition duration-200">Tentang Kami</a>
                        <a href="#menu-mobil" class="block hover:text-red-500 transition duration-200">Pilihan Kendaraan</a>
                        <a href="/login" class="block hover:text-red-500 transition duration-200">Login</a>
                    </div>
                </div>

            </div>
            
            <div class="text-center text-sm text-gray-500 mt-12 pt-4 border-t border-gray-800">
                &copy; {{ date('Y') }} PT. Sukses Abadi Bersama. All Rights Reserved.
            </div>

        </div>
    </section>

            </section> 
    
    <section id="admin-area" class="py-16 lg:py-24 bg-gray-100 hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-10">Admin Dashboard (Simulasi)</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Pesanan</p>
                    <p class="text-3xl font-extrabold text-gray-800 mt-1">45</p>
                    <p class="text-xs text-green-500 mt-2">+12% Bulan Lalu</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Total Pendapatan</p>
                    <p class="text-3xl font-extrabold text-gray-800 mt-1">Rp 65 Jt</p>
                    <p class="text-xs text-red-500 mt-2">-5% Bulan Lalu</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <p class="text-sm font-medium text-gray-500">Mobil Tersedia</p>
                    <p class="text-3xl font-extrabold text-gray-800 mt-1">18/20</p>
                    <p class="text-xs text-blue-500 mt-2">2 unit disewa</p>
                </div>
            </div>

            </div>
    </section>

</body>
</html>

</body>
</html>

    </body>
</html>

    </body>
</html>

    </body>
</html>

</body>
</html>