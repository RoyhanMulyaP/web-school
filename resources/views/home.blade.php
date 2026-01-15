@extends('layouts.navbar')

@section('title', 'Home')

@section('content')
    <!-- Hero Section dengan Background Foto Sekolah -->
    <section class="relative h-[500px] bg-cover bg-center flex items-center" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">SMK NEGERI 1 PROBOLINGGO</h1>
                <p class="text-xl text-white mb-6">Menyiapkan Generasi Unggul yang Kompeten, Berkarakter, dan Siap Bersaing di Era Global</p>
                <a href="#profil" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 inline-flex items-center">
                    Jelajahi Sekolah <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Profil Singkat -->
    <section id="profil" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Profil SMK Negeri 1 Probolinggo</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">Sebagai salah satu SMK unggulan di Jawa Timur, kami berkomitmen untuk menghasilkan lulusan yang kompeten di bidangnya, berakhlak mulia, dan siap terjun di dunia kerja atau melanjutkan ke perguruan tinggi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-blue-50 p-8 rounded-xl card-shadow hover-scale">
                    <div class="text-blue-600 text-4xl mb-4">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Visi</h3>
                    <p class="text-gray-600">"Menjadi SMK Unggul Berbasis Teknologi yang Mampu Menghasilkan Lulusan Kompeten, Berkarakter, dan Berdaya Saing Global pada Tahun 2025."</p>
                </div>

                <div class="bg-green-50 p-8 rounded-xl card-shadow hover-scale">
                    <div class="text-green-600 text-4xl mb-4">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Misi</h3>
                    <ul class="text-gray-600 list-disc pl-5 space-y-1">
                        <li>Menyelenggarakan pendidikan kejuruan yang berkualitas</li>
                        <li>Mengembangkan kompetensi siswa sesuai kebutuhan industri</li>
                        <li>Membentuk karakter siswa yang berakhlak mulia</li>
                    </ul>
                </div>

                <div class="bg-purple-50 p-8 rounded-xl card-shadow hover-scale">
                    <div class="text-purple-600 text-4xl mb-4">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Prestasi</h3>
                    <p class="text-gray-600">Juara 1 Lomba Kompetensi Siswa (LKS) Tingkat Nasional 2022, Sekolah Adiwiyata Tingkat Provinsi, dan berbagai prestasi lainnya di tingkat regional maupun nasional.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Jurusan Unggulan -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Jurusan Unggulan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">SMK Negeri 1 Probolinggo menyelenggarakan berbagai program keahlian yang relevan dengan kebutuhan dunia kerja saat ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-40 bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-laptop-code text-5xl text-blue-600"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Rekayasa Perangkat Lunak</h3>
                        <p class="text-gray-600 mb-4">Mempelajari pengembangan aplikasi, pemrograman web, mobile, dan software engineering.</p>
                        <a href="#" class="text-blue-600 font-semibold flex items-center">Selengkapnya <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-40 bg-green-100 flex items-center justify-center">
                        <i class="fas fa-network-wired text-5xl text-green-600"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Teknik Komputer dan Jaringan</h3>
                        <p class="text-gray-600 mb-4">Fokus pada instalasi, konfigurasi, dan pemeliharaan jaringan komputer serta server.</p>
                        <a href="#" class="text-green-600 font-semibold flex items-center">Selengkapnya <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-40 bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-tv text-5xl text-purple-600"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Multimedia</h3>
                        <p class="text-gray-600 mb-4">Mempelajari desain grafis, animasi, video editing, dan produksi konten digital.</p>
                        <a href="#" class="text-purple-600 font-semibold flex items-center">Selengkapnya <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-40 bg-red-100 flex items-center justify-center">
                        <i class="fas fa-briefcase text-5xl text-red-600"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Bisnis Daring dan Pemasaran</h3>
                        <p class="text-gray-600 mb-4">Mempelajari digital marketing, e-commerce, manajemen bisnis online, dan kewirausahaan.</p>
                        <a href="#" class="text-red-600 font-semibold flex items-center">Selengkapnya <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Fasilitas Sekolah</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">SMK Negeri 1 Probolinggo dilengkapi dengan berbagai fasilitas modern untuk menunjang proses belajar mengajar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-flask text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Lab Komputer</h3>
                    <p class="text-gray-600">10 laboratorium komputer dengan spesifikasi tinggi untuk praktik siswa.</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-wifi text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Internet Cepat</h3>
                    <p class="text-gray-600">Akses internet fiber optik 1 Gbps untuk seluruh area sekolah.</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Perpustakaan Digital</h3>
                    <p class="text-gray-600">Perpustakaan modern dengan koleksi buku fisik dan digital terlengkap.</p>
                </div>

                <div class="text-center p-6">
                    <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-futbol text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Lapangan Olahraga</h3>
                    <p class="text-gray-600">Lapangan futsal, basket, voli, dan area olahraga lainnya yang lengkap.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Berita & Kegiatan Terbaru</h2>
                    <div class="w-24 h-1 bg-blue-600"></div>
                </div>
                <a href="#" class="text-blue-600 font-semibold hover:text-blue-800 transition duration-300">Lihat Semua <i class="fas fa-arrow-right ml-2"></i></a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-48 bg-blue-200 flex items-center justify-center">
                        <i class="fas fa-newspaper text-5xl text-blue-600"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-sm text-gray-500 mb-2">15 Oktober 2023</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">SMK Negeri 1 Probolinggo Raih Adiwiyata Tingkat Provinsi</h3>
                        <p class="text-gray-600 mb-4">Sekolah kita kembali menorehkan prestasi dengan meraih penghargaan Adiwiyata Tingkat Provinsi Jawa Timur tahun 2023.</p>
                        <a href="#" class="text-blue-600 font-semibold">Baca Selengkapnya</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-48 bg-green-200 flex items-center justify-center">
                        <i class="fas fa-trophy text-5xl text-green-600"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-sm text-gray-500 mb-2">10 Oktober 2023</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Siswa RPL Juara 1 Lomba Coding Tingkat Jawa Timur</h3>
                        <p class="text-gray-600 mb-4">Muhammad Rizki, siswa kelas XII RPL berhasil meraih juara 1 dalam Lomba Coding yang diselenggarakan oleh Dispendik Jatim.</p>
                        <a href="#" class="text-green-600 font-semibold">Baca Selengkapnya</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden card-shadow hover-scale">
                    <div class="h-48 bg-purple-200 flex items-center justify-center">
                        <i class="fas fa-users text-5xl text-purple-600"></i>
                    </div>
                    <div class="p-6">
                        <div class="text-sm text-gray-500 mb-2">5 Oktober 2023</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3">Kunjungan Industri ke Perusahaan Teknologi di Surabaya</h3>
                        <p class="text-gray-600 mb-4">Sebanyak 120 siswa jurusan TKJ dan RPL melakukan kunjungan industri ke perusahaan teknologi terkemuka di Surabaya.</p>
                        <a href="#" class="text-purple-600 font-semibold">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="py-16 bg-blue-800 text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold mb-2">1.850+</div>
                    <p class="text-blue-200">Siswa Aktif</p>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">120+</div>
                    <p class="text-blue-200">Guru & Staff</p>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">15+</div>
                    <p class="text-blue-200">Lab & Workshop</p>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">98%</div>
                    <p class="text-blue-200">Tingkat Penyerapan Kerja</p>
                </div>
            </div>
        </div>
    </section>
@endsection
