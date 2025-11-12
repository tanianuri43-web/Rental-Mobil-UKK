<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan | S4B Rent Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    
    <div class="max-w-4xl mx-auto pt-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <a href="javascript:history.back()" class="text-gray-600 hover:text-red-600 transition duration-200">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-4xl font-extrabold text-gray-900 absolute left-1/2 transform -translate-x-1/2">Pesanan</h1>
            <div class="w-8 h-8"></div>
        </div>

        <form method="POST" action="/process-order" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @csrf <div class="space-y-8">
                
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Data Pribadi</h2>
                    
                    <div class="space-y-4 text-lg">
                        
                        <div>
                            <label for="username" class="font-bold text-gray-900 block">Username</label>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                value="Example.Person" 
                                required
                                class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                            >
                        </div>
                        
                        <div>
                            <label for="email" class="font-bold text-gray-900 block">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="Example.Email@gmail.com" 
                                required
                                class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                            >
                        </div>
                        
                        <div>
                            <label for="whatsapp" class="font-bold text-gray-900 block">No. Whatsapp</label>
                            <input 
                                type="tel" 
                                id="whatsapp" 
                                name="whatsapp" 
                                value="+62 812xxxxxxxx" 
                                required
                                class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                            >
                        </div>

                        <div>
                            <label for="password" class="font-bold text-gray-900 block">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                value="Example.Password" 
                                required
                                class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                            >
                        </div>

                    </div>
                </div>

                <button type="submit" class="w-full bg-red-600 text-white font-extrabold py-4 rounded-xl shadow-xl hover:bg-red-700 transition duration-300 transform hover:scale-[1.01]">
                    Payment
                </button>
                
                <div class="flex justify-center space-x-4">
                    <span class="text-xs text-gray-500">DANA</span>
                    <span class="text-xs text-gray-500">OVO</span>
                    <span class="text-xs text-gray-500">Gopay</span>
                    <span class="text-xs text-gray-500">Mandiri</span>
                    <span class="text-xs text-gray-500">VISA</span>
                    <span class="text-xs text-gray-500">Mastercard</span>
                </div>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-lg border-2 border-blue-500">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Pesanan</h2>
                
                <div class="space-y-6 text-lg">
                    
                    <div>
                        <p class="font-bold text-gray-900">Mobil yang dipesan</p>
                        <p class="text-gray-600 text-base">Toyota Camry</p>
                        <input type="hidden" name="car_name" value="Toyota Camry"> 
                    </div>
                    
                    <div>
                        <label for="pickup_location" class="font-bold text-gray-900 block">Lokasi Pick-up</label>
                        <input 
                            type="text" 
                            id="pickup_location" 
                            name="pickup_location" 
                            value="Bandara Ahmad Yani, Kota Semarang" 
                            required
                            class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                        >
                    </div>

                    <div>
                        <label for="pickup_date" class="font-bold text-gray-900 block">Tanggal Pick-up</label>
                        <input 
                            type="date" 
                            id="pickup_date" 
                            name="pickup_date" 
                            value="2025-10-05" 
                            required
                            class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                        >
                    </div>

                    <div>
                        <label for="pickup_time" class="font-bold text-gray-900 block">Waktu Pick-up</label>
                        <input 
                            type="time" 
                            id="pickup_time" 
                            name="pickup_time" 
                            value="11:00" 
                            required
                            class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                        >
                    </div>
                    
                    <div>
                        <label for="return_date" class="font-bold text-gray-900 block">Tanggal Return</label>
                        <input 
                            type="date" 
                            id="return_date" 
                            name="return_date" 
                            value="2025-10-10" 
                            required
                            class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                        >
                    </div>
                    
                    <div>
                        <label for="return_time" class="font-bold text-gray-900 block">Waktu Return</label>
                        <input 
                            type="time" 
                            id="return_time" 
                            name="return_time" 
                            value="13:00" 
                            required
                            class="w-full text-gray-600 text-base border-b border-gray-300 focus:border-red-500 focus:outline-none pt-1"
                        >
                    </div>

                </div>
            </div>
            
        </form>
    </div>

</body>
</html>