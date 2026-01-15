@extends('layouts.navbar')

@section('title', 'Data Kelas')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-56 bg-cover bg-center flex items-center"
        style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
        <div class="hero-overlay absolute inset-0"></div>
        <div class="container mx-auto px-4 relative z-10">
            <h1 class="text-4xl font-bold text-white mb-2">Data Kelas</h1>
            <p class="text-xl text-blue-100">Manajemen Data Kelas SMK Negeri 1 Probolinggo</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-8 bg-gray-50 min-h-screen">
        <div class="container mx-auto px-4">
            <!-- Card Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Header Card -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold text-white">Daftar Kelas</h2>
                            <p class="text-blue-100">Seluruh data kelas SMK Negeri 1 Probolinggo</p>
                        </div>
                        <button id="tambahKelasBtn"
                            class="mt-4 md:mt-0 bg-white text-blue-600 hover:bg-blue-50 font-semibold py-3 px-6 rounded-lg transition duration-300 flex items-center">
                            <i class="fas fa-plus-circle mr-2"></i> Tambah Kelas Baru
                        </button>
                    </div>
                </div>

                <!-- Filter dan Pencarian -->
                <div class="p-6 border-b border-gray-200">
                    <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                        <div class="relative w-full md:w-64">
                            <input type="text" id="searchInput" placeholder="Cari kelas atau wali kelas..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>

                        <div class="flex space-x-4 w-full md:w-auto">
                            <select id="filterJurusan"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Semua Jurusan</option>
                                <option value="RPL">Rekayasa Perangkat Lunak</option>
                                <option value="AK">Akuntansi</option>
                                <option value="BD">Bisnis Digital</option>
                                <option value="LP">Layanan Perbankan</option>
                                <option value="MP">Manajemen Perkantoran</option>
                            </select>

                            <select id="filterTahunAjaran"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Semua Tahun Ajaran</option>
                                <option value="2023/2024">2023/2024</option>
                                <option value="2022/2023">2022/2023</option>
                                <option value="2021/2022">2021/2022</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data -->
                <!-- Tabel Data -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    No
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Kelas
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Jurusan
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Wali Kelas
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Tahun Ajaran
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider text-center">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="kelasTableBody">
                            @forelse ($kelas as $index => $item)
                                @php
                                    // Tentukan warna berdasarkan jurusan
                                    $jurusanColors = [
                                        'RPL' => 'blue',
                                        'TKJ' => 'green',
                                        'MM' => 'purple',
                                        'BDP' => 'yellow',
                                        'OTKP' => 'red',
                                        'AKL' => 'indigo',
                                    ];

                                    $color = $jurusanColors[$item->jurusan] ?? 'gray';
                                    $bgColor = "bg-{$color}-50 hover:bg-{$color}-50";
                                    $textColor = "text-{$color}-600";
                                    $badgeColor = "bg-{$color}-100 text-{$color}-800";

                                    // Tentukan ikon kelas berdasarkan tingkat
                                    $tingkatIcons = [
                                        'X' => 'X',
                                        'XI' => 'XI',
                                        'XII' => 'XII',
                                        'XIII' => 'XIII',
                                    ];

                                    $tingkatIcon = $tingkatIcons[$item->tingkat] ?? 'X';

                                    // Foto wali kelas (dummy)
                                    $waliKelasFoto = [
                                        '1' =>
                                            'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                        '2' =>
                                            'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                        '3' =>
                                            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                        '4' =>
                                            'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                        '5' =>
                                            'https://images.unsplash.com/photo-1507591064344-4c6ce005-128-20fdd4a74db1?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                        '6' =>
                                            'https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                                    ];

                                    $foto = $waliKelasFoto[$item->wali_kelas] ?? $waliKelasFoto['1'];
                                @endphp

                                <tr class="{{ $bgColor }} transition duration-150" data-id="{{ $item->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $index + 1 + ($kelas->currentPage() - 1) * $kelas->perPage() }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="flex-shrink-0 h-10 w-10 {{ str_replace('text-', 'bg-', $textColor) }} bg-opacity-20 rounded-lg flex items-center justify-center">
                                                <span class="{{ $textColor }} font-bold">{{ $tingkatIcon }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-bold text-gray-900">{{ $item->nama_kelas }}</div>
                                                <div class="text-xs text-gray-500">{{ $item->tingkat_nama }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeColor }}">
                                                {{ $item->jurusan }}
                                            </span>
                                            <span class="ml-2 text-sm text-gray-900">{{ $item->jurusan_nama }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8">
                                                <img class="h-8 w-8 rounded-full" src="{{ $foto }}"
                                                    alt="{{ $item->wali_kelas_nama }}">
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->wali_kelas_nama }}
                                                </div>
                                                <div class="text-xs text-gray-500">Wali Kelas</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->tahun_ajaran }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($item->status == 'aktif')
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i> Aktif
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i> Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                        <div class="flex justify-center space-x-2">
                                            <button
                                                class="detail-btn text-blue-600 hover:text-blue-900 transition duration-300"
                                                data-id="{{ $item->id }}" data-kelas="{{ $item->nama_kelas }}">
                                                <i class="fas fa-eye text-lg"></i>
                                            </button>
                                            <button
                                                class="edit-btn text-yellow-600 hover:text-yellow-900 transition duration-300"
                                                data-id="{{ $item->id }}">
                                                <i class="fas fa-edit text-lg"></i>
                                            </button>
                                            <button
                                                class="delete-btn text-red-600 hover:text-red-900 transition duration-300"
                                                data-id="{{ $item->id }}">
                                                <i class="fas fa-trash-alt text-lg"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center py-8">
                                            <i class="fas fa-school text-4xl text-gray-300 mb-4"></i>
                                            <p class="text-lg font-medium text-gray-700">Belum ada data kelas</p>
                                            <p class="text-gray-500 mt-2">Klik tombol "Tambah Kelas Baru" untuk menambahkan
                                                data pertama</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination dan Info -->
                <div class="px-6 py-4 border-t border-gray-200">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="text-sm text-gray-700 mb-4 md:mb-0">
                            Menampilkan {{ $kelas->firstItem() ?? 0 }} - {{ $kelas->lastItem() ?? 0 }} dari
                            {{ $kelas->total() }} kelas
                        </div>
                        <div class="flex items-center space-x-2">
                            {{ $kelas->links('vendor.pagination.tailwind') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Tambahan -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-school text-2xl text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Total Kelas</h3>
                            <p class="text-3xl font-bold text-blue-600">42</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-user-graduate text-2xl text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Total Siswa</h3>
                            <p class="text-3xl font-bold text-green-600">1.680</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-md">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-lg mr-4">
                            <i class="fas fa-chalkboard-teacher text-2xl text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Wali Kelas</h3>
                            <p class="text-3xl font-bold text-purple-600">42</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Detail Kelas -->
    <div id="detailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-xl bg-white">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-2xl font-bold text-gray-800" id="modalTitle">Detail Kelas</h3>
                <button id="closeDetailModal" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-2">Informasi Kelas</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Nama Kelas</label>
                                <p class="mt-1 text-lg font-bold text-gray-900" id="detailNamaKelas">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Jurusan</label>
                                <p class="mt-1 text-gray-900" id="detailJurusan">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Tahun Ajaran</label>
                                <p class="mt-1 text-gray-900" id="detailTahunAjaran">-</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-2">Wali Kelas</h4>
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                            <div class="flex-shrink-0 h-16 w-16">
                                <img class="h-16 w-16 rounded-full" id="detailWaliKelasFoto" src=""
                                    alt="">
                            </div>
                            <div>
                                <h5 class="text-lg font-bold text-gray-900" id="detailWaliKelasNama">-</h5>
                                <p class="text-gray-600" id="detailWaliKelasJabatan">-</p>
                                <p class="text-sm text-gray-500" id="detailWaliKelasEmail">-</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-gray-800 mb-2">Statistik</h4>
                            <div class="space-y-3">
                                <div>
                                    <div class="flex justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-700">Jumlah Siswa</span>
                                        <span class="text-sm font-medium text-gray-900" id="detailJumlahSiswa">-</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div class="bg-blue-600 h-2.5 rounded-full" id="detailProgressSiswa"
                                            style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi</h4>
                    <p class="text-gray-700" id="detailDeskripsi">
                        Kelas ini merupakan bagian dari program keahlian yang aktif mengikuti berbagai kegiatan sekolah dan
                        telah meraih berbagai prestasi di tingkat regional maupun nasional.
                    </p>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t">
                <button id="closeDetailModalBtn"
                    class="px-6 py-2 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition duration-300 mr-3">
                    Tutup
                </button>
                <button
                    class="edit-from-detail-btn px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300">
                    <i class="fas fa-edit mr-2"></i> Edit Data
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Kelas -->
    <div id="formModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-2/3 lg:w-1/2 shadow-lg rounded-xl bg-white">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-2xl font-bold text-gray-800" id="formModalTitle">Tambah Kelas Baru</h3>
                <button id="closeFormModal" class="text-gray-400 hover:text-gray-600 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="kelasForm" class="py-6">
                <input type="hidden" id="kelasId" value="">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama_kelas" class="block text-sm font-medium text-gray-700 mb-2">Nama Kelas *</label>
                        <input type="text" id="nama_kelas" name="nama_kelas"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: X RPL 1" required>
                    </div>

                    <div>
                        <label for="tingkat" class="block text-sm font-medium text-gray-700 mb-2">Tingkat *</label>
                        <select id="tingkat" name="tingkat"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="">Pilih Tingkat</option>
                            <option value="X">Kelas 10 (X)</option>
                            <option value="XI">Kelas 11 (XI)</option>
                            <option value="XII">Kelas 12 (XII)</option>
                            <option value="XIII">Kelas 13 (XIII) - Program 4 Tahun</option>
                        </select>
                    </div>

                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">Jurusan *</label>
                        <select id="jurusan" name="jurusan"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="">Pilih Jurusan</option>
                            <option value="RPL">Rekayasa Perangkat Lunak</option>
                            <option value="TKJ">Teknik Komputer dan Jaringan</option>
                            <option value="MM">Multimedia</option>
                            <option value="BDP">Bisnis Daring dan Pemasaran</option>
                            <option value="OTKP">Otomatisasi dan Tata Kelola Perkantoran</option>
                            <option value="AKL">Akuntansi dan Keuangan Lembaga</option>
                        </select>
                    </div>

                    <div>
                        <label for="wali_kelas" class="block text-sm font-medium text-gray-700 mb-2">Wali Kelas *</label>
                        <select id="wali_kelas" name="wali_kelas"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="">Pilih Wali Kelas</option>
                            <option value="1">Budi Santoso, S.Kom.</option>
                            <option value="2">Maya Indah Sari, S.Kom.</option>
                            <option value="3">Rizki Pratama, S.Sn.</option>
                            <option value="4">Siti Rahayu, S.E.</option>
                            <option value="5">Hendra Wijaya, S.Ak.</option>
                            <option value="6">Dewi Anggraeni, S.Pd.</option>
                        </select>
                    </div>

                    <div>
                        <label for="tahun_ajaran" class="block text-sm font-medium text-gray-700 mb-2">Tahun Ajaran
                            *</label>
                        <select id="tahun_ajaran" name="tahun_ajaran"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="">Pilih Tahun Ajaran</option>
                            <option value="2023/2024">2023/2024</option>
                            <option value="2022/2023">2022/2023</option>
                            <option value="2021/2022">2021/2022</option>
                            <option value="2020/2021">2020/2021</option>
                        </select>
                    </div>

                    <!-- Di dalam form modal, tambahkan input untuk nomor_kelas -->
                    <div>
                        <label for="nomor_kelas" class="block text-sm font-medium text-gray-700 mb-2">Nomor Kelas
                            *</label>
                        <input type="number" id="nomor_kelas" name="nomor_kelas" min="1" max="20"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: 1" required>
                    </div>

                    <div>
                        <label for="kapasitas" class="block text-sm font-medium text-gray-700 mb-2">Kapasitas Siswa
                            *</label>
                        <input type="number" id="kapasitas" name="kapasitas" min="1" max="50"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: 40" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="ruangan" class="block text-sm font-medium text-gray-700 mb-2">Ruangan</label>
                        <input type="text" id="ruangan" name="ruangan"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: Lab. Komputer 1">
                    </div>

                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi
                            Kelas</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Deskripsi singkat tentang kelas..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end mt-8 pt-6 border-t">
                    <button type="button" id="cancelFormBtn"
                        class="px-6 py-2 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition duration-300 mr-3">
                        Batal
                    </button>
                    <button type="submit" id="submitFormBtn"
                        class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300 flex items-center">
                        <i class="fas fa-save mr-2"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-1/4 mx-auto p-5 border w-11/12 md:w-1/3 shadow-lg rounded-xl bg-white">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-xl text-red-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2" id="deleteModalTitle">Konfirmasi Hapus</h3>
                <p class="text-gray-700 mb-6">
                    Apakah Anda yakin ingin menghapus data kelas <span class="font-semibold" id="deleteKelasName"></span>?
                    <span class="block text-sm text-red-600 mt-2">Data yang dihapus tidak dapat dikembalikan.</span>
                </p>

                <div class="flex justify-center space-x-4">
                    <button id="cancelDeleteBtn"
                        class="px-6 py-2 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition duration-300">
                        Batal
                    </button>
                    <button id="confirmDeleteBtn"
                        class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition duration-300 flex items-center">
                        <i class="fas fa-trash-alt mr-2"></i> Hapus Data
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div id="successToast" class="fixed top-5 right-5 z-50 hidden">
        <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center">
            <i class="fas fa-check-circle text-xl mr-3"></i>
            <div>
                <p class="font-semibold" id="toastTitle">Berhasil!</p>
                <p class="text-sm" id="toastMessage">Data berhasil disimpan.</p>
            </div>
            <button class="ml-6 text-white hover:text-green-100" id="closeToast">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/class.js') }}"></script>
@endpush
