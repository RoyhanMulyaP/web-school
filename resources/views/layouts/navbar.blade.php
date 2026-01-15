<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 1 Probolinggo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        .hero-overlay {
            background: rgba(0, 51, 102, 0.7);
        }

        .section-title {
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background-color: #003366;
        }

        .section-title.center::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .hover-scale {
            transition: transform 0.3s ease;
        }

        .hover-scale:hover {
            transform: translateY(-5px);
        }

        .card-shadow {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-800 text-white p-2 rounded-lg">
                        <i class="fas fa-graduation-cap text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">SMK NEGERI 1 PROBOLINGGO</h1>
                        <p class="text-xs text-gray-600">Sekolah Unggul Berkarakter</p>
                    </div>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ url('/') }}"
                        class="{{ request()->is('/') ? 'text-blue-800 font-semibold border-b-2 border-blue-800 pb-1' : 'text-gray-600 hover:text-blue-800 transition duration-300' }}">
                        Home
                    </a>
                    <a href="{{ url('/about') }}"
                        class="{{ request()->is('about') ? 'text-blue-800 font-semibold border-b-2 border-blue-800 pb-1' : 'text-gray-600 hover:text-blue-800 transition duration-300' }}">
                        About
                    </a>
                    <a href="{{ url('/kelas') }}"
                        class="{{ request()->is('/kelas') ? 'text-blue-800 font-semibold border-b-2 border-blue-800 pb-1' : 'text-gray-600 hover:text-blue-800 transition duration-300' }}">
                        List
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Info Sekolah -->
                <div>
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="bg-blue-600 p-2 rounded-lg">
                            <i class="fas fa-graduation-cap text-xl"></i>
                        </div>
                        <h2 class="text-xl font-bold">SMK NEGERI 1 PROBOLINGGO</h2>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Sekolah Menengah Kejuruan Negeri 1 Probolinggo merupakan salah satu sekolah unggulan di Jawa
                        Timur yang menghasilkan lulusan kompeten dan berkarakter.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-white">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Link Cepat -->
                <div>
                    <h3 class="text-lg font-bold mb-6 border-l-4 border-blue-600 pl-3">Link Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}"
                                class="text-gray-300 hover:text-white transition duration-300">Beranda</a></li>
                        <li><a href="{{ url('/about') }}"
                                class="text-gray-300 hover:text-white transition duration-300">Tentang Sekolah</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Jurusan</a>
                        </li>
                        <li><a href="#"
                                class="text-gray-300 hover:text-white transition duration-300">Fasilitas</a></li>
                        <li><a href="#"
                                class="text-gray-300 hover:text-white transition duration-300">Prestasi</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Galeri</a>
                        </li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h3 class="text-lg font-bold mb-6 border-l-4 border-blue-600 pl-3">Kontak Kami</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-blue-400 mt-1"></i>
                            <p class="text-gray-300">Jl. Mastrip No. 157, Sukabumi, Kec. Mayangan, Kota Probolinggo,
                                Jawa Timur 67219</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-blue-400"></i>
                            <p class="text-gray-300">(0335) 427187</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-blue-400"></i>
                            <p class="text-gray-300">info@smkn1probolinggo.sch.id</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; 2023 SMK Negeri 1 Probolinggo. All rights reserved.</p>
                <p class="mt-1">Dibuat dengan <i class="fas fa-heart text-red-500"></i> oleh Tim IT SMK Negeri 1
                    Probolinggo</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobile-menu');
            const button = document.getElementById('mobile-menu-button');

            if (!menu.contains(event.target) && !button.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>
