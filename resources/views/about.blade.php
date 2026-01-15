@extends('layouts.navbar')

@section('title', 'About')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-64 bg-cover bg-center flex items-center"
        style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80');">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-4xl font-bold text-white mb-2">Tentang Sekolah</h1>
            <p class="text-xl text-blue-100">Sejarah, Visi, Misi, dan Profil SMK Negeri 1 Probolinggo</p>
        </div>
    </section>

    <!-- Sejarah Sekolah -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Sejarah SMK Negeri 1 Probolinggo</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            </div>

            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2">
                    <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                        alt="Gedung SMK Negeri 1 Probolinggo" class="rounded-xl shadow-lg w-full">
                </div>

                <div class="lg:w-1/2">
                    <p class="text-gray-700 mb-4">
                        <span class="font-bold text-blue-800">SMK Negeri 1 Probolinggo</span> didirikan pada tahun 1978
                        dengan nama awal Sekolah Teknik Negeri (STN) Probolinggo. Pada awalnya, sekolah ini hanya memiliki
                        dua jurusan yaitu Teknik Mesin dan Teknik Listrik.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Seiring dengan perkembangan zaman dan kebutuhan industri, pada tahun 1997 sekolah ini berubah nama
                        menjadi SMK Negeri 1 Probolinggo dan membuka jurusan-jurusan baru yang lebih relevan dengan
                        perkembangan teknologi informasi dan komunikasi.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Pada tahun 2005, SMK Negeri 1 Probolinggo ditetapkan sebagai <span class="font-semibold">Sekolah
                            Standar Nasional (SSN)</span> dan kemudian pada tahun 2010 menjadi <span
                            class="font-semibold">Sekolah Bertaraf Internasional (SBI)</span>.
                    </p>
                    <p class="text-gray-700">
                        Saat ini, SMK Negeri 1 Probolinggo telah berkembang menjadi salah satu SMK unggulan di Jawa Timur
                        dengan lebih dari 1.850 siswa, 120 guru dan staff, serta dilengkapi dengan fasilitas pendidikan yang
                        modern.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Visi -->
                <div class="bg-white p-8 rounded-xl card-shadow">
                    <div class="flex items-center mb-6">
                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-eye text-2xl text-blue-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Visi Sekolah</h2>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-lg mb-6">
                        <p class="text-lg italic text-blue-800 text-center font-semibold">
                            "Menjadi SMK Unggul Berbasis Teknologi yang Mampu Menghasilkan Lulusan Kompeten, Berkarakter,
                            dan Berdaya Saing Global pada Tahun 2025."
                        </p>
                    </div>

                    <p class="text-gray-700">
                        Visi SMK Negeri 1 Probolinggo menjadi acuan utama dalam pengembangan dan penyelenggaraan pendidikan.
                        Visi ini mencerminkan komitmen sekolah untuk terus berkembang dan beradaptasi dengan perubahan
                        zaman, khususnya dalam menghadapi revolusi industri 4.0 dan society 5.0.
                    </p>
                </div>

                <!-- Misi -->
                <div class="bg-white p-8 rounded-xl card-shadow">
                    <div class="flex items-center mb-6">
                        <div class="bg-green-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-bullseye text-2xl text-green-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800">Misi Sekolah</h2>
                    </div>

                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-gray-700">Menyelenggarakan pendidikan dan pelatihan kejuruan yang berkualitas
                                sesuai dengan standar nasional dan kebutuhan dunia kerja.</p>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-gray-700">Mengembangkan kompetensi siswa dalam bidang teknologi informasi,
                                komunikasi, dan kewirausahaan.</p>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-gray-700">Membentuk karakter siswa yang beriman, bertakwa, berakhlak mulia,
                                disiplin, dan bertanggung jawab.</p>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-gray-700">Meningkatkan kerjasama dengan dunia industri, dunia usaha, dan
                                perguruan tinggi.</p>
                        </li>
                        <li class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <p class="text-gray-700">Mengembangkan budaya literasi, penelitian, dan inovasi dalam seluruh
                                proses pembelajaran.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Tujuan Sekolah -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Tujuan Pendidikan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">SMK Negeri 1 Probolinggo bertujuan untuk menghasilkan lulusan
                    yang memiliki kompetensi unggul di bidangnya.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-blue-50 p-6 rounded-xl hover-scale">
                    <div class="text-blue-600 text-3xl mb-4">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Kompetensi Keahlian</h3>
                    <p class="text-gray-700">Siswa menguasai kompetensi keahlian sesuai dengan program studi yang diambil,
                        siap untuk langsung bekerja atau berwirausaha.</p>
                </div>

                <div class="bg-green-50 p-6 rounded-xl hover-scale">
                    <div class="text-green-600 text-3xl mb-4">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Berpikir Kritis</h3>
                    <p class="text-gray-700">Siswa mampu berpikir kritis, kreatif, dan inovatif dalam menghadapi
                        permasalahan serta menemukan solusi yang tepat.</p>
                </div>

                <div class="bg-purple-50 p-6 rounded-xl hover-scale">
                    <div class="text-purple-600 text-3xl mb-4">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Karakter Mulia</h3>
                    <p class="text-gray-700">Siswa memiliki karakter yang baik, disiplin, jujur, bertanggung jawab, dan
                        mampu bekerjasama dalam tim.</p>
                </div>

                <div class="bg-yellow-50 p-6 rounded-xl hover-scale">
                    <div class="text-yellow-600 text-3xl mb-4">
                        <i class="fas fa-globe-asia"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Berdaya Saing Global</h3>
                    <p class="text-gray-700">Siswa memiliki kemampuan berbahasa asing, melek teknologi, dan siap bersaing di
                        pasar kerja global.</p>
                </div>

                <div class="bg-red-50 p-6 rounded-xl hover-scale">
                    <div class="text-red-600 text-3xl mb-4">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Peduli Lingkungan</h3>
                    <p class="text-gray-700">Siswa memiliki kepedulian terhadap lingkungan dan mampu menerapkan
                        prinsip-prinsip pembangunan berkelanjutan.</p>
                </div>

                <div class="bg-indigo-50 p-6 rounded-xl hover-scale">
                    <div class="text-indigo-600 text-3xl mb-4">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Kesempatan Lanjut Studi</h3>
                    <p class="text-gray-700">Siswa memiliki kesempatan untuk melanjutkan pendidikan ke perguruan tinggi
                        melalui berbagai jalur yang tersedia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Organisasi -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Struktur Organisasi</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">SMK Negeri 1 Probolinggo dipimpin oleh seorang kepala sekolah
                    yang dibantu oleh wakil kepala sekolah dan berbagai unit kerja untuk menjalankan kegiatan pendidikan.
                </p>
            </div>

            <div class="flex flex-col items-center">
                <!-- Kepala Sekolah -->
                <div class="bg-white p-6 rounded-xl card-shadow mb-8 text-center max-w-md">
                    <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-4 border-blue-100">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80"
                            alt="Kepala Sekolah" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Drs. H. Ahmad Suryadi, M.Pd.</h3>
                    <p class="text-blue-600 font-semibold mb-3">Kepala Sekolah</p>
                    <p class="text-gray-600">Memimpin SMK Negeri 1 Probolinggo sejak tahun 2018 dengan visi transformasi
                        digital pendidikan.</p>
                </div>

                <!-- Wakil Kepala Sekolah -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl">
                    <div class="bg-white p-6 rounded-xl card-shadow text-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border-4 border-green-100">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=776&q=80"
                                alt="Wakil Kepala Sekolah" class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Sri Wahyuni, S.Pd., M.Pd.</h4>
                        <p class="text-green-600 text-sm font-semibold mb-2">Wakil Kepala Sekolah Bidang Kurikulum</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl card-shadow text-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border-4 border-purple-100">
                            <img src="https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80"
                                alt="Wakil Kepala Sekolah" class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Budi Santoso, S.Kom., M.Kom.</h4>
                        <p class="text-purple-600 text-sm font-semibold mb-2">Wakil Kepala Sekolah Bidang Kesiswaan</p>
                    </div>

                    <div class="bg-white p-6 rounded-xl card-shadow text-center">
                        <div class="w-20 h-20 rounded-full overflow-hidden mx-auto mb-4 border-4 border-yellow-100">
                            <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80"
                                alt="Wakil Kepala Sekolah" class="w-full h-full object-cover">
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Maya Indah Sari, S.E., M.M.</h4>
                        <p class="text-yellow-600 text-sm font-semibold mb-2">Wakil Kepala Sekolah Bidang Sarana Prasarana
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prestasi Sekolah -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Prestasi & Penghargaan</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-gray-600 max-w-3xl mx-auto">SMK Negeri 1 Probolinggo telah meraih berbagai prestasi dan
                    penghargaan di tingkat regional, nasional, bahkan internasional.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="border-l-4 border-blue-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Juara 1 LKS Nasional 2022</h3>
                    <p class="text-gray-600">Lomba Kompetensi Siswa (LKS) Tingkat Nasional Bidang IT Network System
                        Administration</p>
                    <span
                        class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2022</span>
                </div>

                <div class="border-l-4 border-green-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sekolah Adiwiyata Provinsi</h3>
                    <p class="text-gray-600">Penghargaan Adiwiyata Tingkat Provinsi Jawa Timur untuk sekolah berwawasan
                        lingkungan</p>
                    <span
                        class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2023</span>
                </div>

                <div class="border-l-4 border-purple-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Sekolah Penggerak</h3>
                    <p class="text-gray-600">Termasuk dalam program Sekolah Penggerak Kemendikbudristek angkatan pertama
                    </p>
                    <span
                        class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2021</span>
                </div>

                <div class="border-l-4 border-yellow-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Akreditasi A (Unggul)</h3>
                    <p class="text-gray-600">Memperoleh predikat Akreditasi A (Unggul) dari Badan Akreditasi Nasional
                        Sekolah/Madrasah</p>
                    <span
                        class="inline-block bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2022</span>
                </div>

                <div class="border-l-4 border-red-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Juara 2 Olimpiade Sains Nasional</h3>
                    <p class="text-gray-600">Olimpiade Sains Nasional (OSN) Tingkat Provinsi Jawa Timur Bidang Komputer</p>
                    <span
                        class="inline-block bg-red-100 text-red-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2023</span>
                </div>

                <div class="border-l-4 border-indigo-500 pl-6 py-2">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">ISO 9001:2015 Certified</h3>
                    <p class="text-gray-600">Sertifikasi Sistem Manajemen Mutu ISO 9001:2015 untuk proses pendidikan dan
                        administrasi</p>
                    <span
                        class="inline-block bg-indigo-100 text-indigo-800 text-xs font-semibold px-3 py-1 rounded-full mt-2">2020</span>
                </div>
            </div>
        </div>
    </section>
@endsection
