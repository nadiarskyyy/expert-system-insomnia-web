<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Insomnia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="/" class="text-xl font-bold">
                    <i class="fas fa-brain mr-2"></i>Sistem Pakar Insomnia
                </a>
                <div class="flex space-x-4">
                    <a href="{{ route('login') }}" class="hover:text-blue-200">
                        <i class="fas fa-sign-in-alt mr-1"></i>Login
                    </a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="hover:text-blue-200">
                            <i class="fas fa-user-plus mr-1"></i>Register
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="bg-white">
        <div class="container mx-auto px-4 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    Sistem Pakar Diagnosa Gangguan Tidur Insomnia
                </h1>
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                    Deteksi jenis insomnia yang Anda alami dengan metode Forward Chaining 
                    dan dapatkan rekomendasi penanganan yang tepat.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('login') }}" 
                       class="bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition text-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Mulai Diagnosa
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Fitur Sistem</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-stethoscope text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Diagnosa Akurat</h3>
                    <p class="text-gray-600">
                        Sistem menggunakan metode Forward Chaining untuk menganalisis gejala 
                        dan memberikan diagnosa yang akurat.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-disease text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Jenis Insomnia</h3>
                    <p class="text-gray-600">
                        Mendeteksi berbagai jenis insomnia seperti akut, kronis, onset, 
                        maintenance, dan mixed berdasarkan penelitian medis.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Rekomendasi</h3>
                    <p class="text-gray-600">
                        Memberikan solusi dan rekomendasi penanganan berdasarkan jenis 
                        insomnia yang terdiagnosa.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 Sistem Pakar Diagnosa Insomnia. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>