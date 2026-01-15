<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClassModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $jurusan = $request->query('jurusan');
        $tahun_ajaran = $request->query('tahun_ajaran');

        $kelas = SchoolClassModel::query()
            ->search($search)
            ->filterJurusan($jurusan)
            ->filterTahunAjaran($tahun_ajaran)
            ->orderBy('tingkat')
            ->orderBy('jurusan')
            ->orderBy('nomor_kelas')
            ->paginate(10);

        $totalKelas = SchoolClassModel::count();
        $totalSiswa = SchoolClassModel::sum('kapasitas') ?? 0;
        $totalWaliKelas = SchoolClassModel::distinct('wali_kelas')->count('wali_kelas');

        return view('kelas.index', compact(
            'kelas',
            'totalKelas',
            'totalSiswa',
            'totalWaliKelas',
            'search',
            'jurusan',
            'tahun_ajaran'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusanList = SchoolClassModel::listJurusan();
        $tingkatList = SchoolClassModel::listTingkat();
        $waliKelasList = SchoolClassModel::listWaliKelas();
        $tahunAjaranList = SchoolClassModel::listTahunAjaran();

        return view('kelas.form', compact(
            'jurusanList',
            'tingkatList',
            'waliKelasList',
            'tahunAjaranList'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tingkat' => 'required|in:X,XI,XII,XIII',
            'jurusan' => 'required|in:RPL,AK,BD,LP,MP',
            'nomor_kelas' => 'required|integer|min:1|max:20',
            'wali_kelas' => 'required|in:1,2,3,4,5,6',
            'tahun_ajaran' => 'required|in:2023/2024,2022/2023,2021/2022,2020/2021',
            'kapasitas' => 'required|integer|min:1|max:50',
            'ruangan' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['id'] = Str::uuid()->toString();
        $data['nama_kelas'] = SchoolClassModel::generateNamaKelas(
            $data['tingkat'],
            $data['jurusan'],
            $data['nomor_kelas']
        );

        SchoolClassModel::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Data kelas berhasil ditambahkan!'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $kelas = SchoolClassModel::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kelas = SchoolClassModel::findOrFail($id);
        $jurusanList = SchoolClassModel::listJurusan();
        $tingkatList = SchoolClassModel::listTingkat();
        $waliKelasList = SchoolClassModel::listWaliKelas();
        $tahunAjaranList = SchoolClassModel::listTahunAjaran();

        return view('kelas.form', compact(
            'kelas',
            'jurusanList',
            'tingkatList',
            'waliKelasList',
            'tahunAjaranList'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kelas = SchoolClassModel::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'tingkat' => 'required|in:X,XI,XII,XIII',
            'jurusan' => 'required|in:RPL,AK,BD,LP,MP',
            'nomor_kelas' => 'required|integer|min:1|max:20',
            'wali_kelas' => 'required|in:1,2,3,4,5,6',
            'tahun_ajaran' => 'required|in:2023/2024,2022/2023,2021/2022,2020/2021',
            'kapasitas' => 'required|integer|min:1|max:50',
            'ruangan' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->all();
        $data['nama_kelas'] = SchoolClassModel::generateNamaKelas(
            $data['tingkat'],
            $data['jurusan'],
            $data['nomor_kelas']
        );

        $kelas->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data kelas berhasil diperbarui!'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = SchoolClassModel::findOrFail($id);
        $kelas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kelas berhasil dihapus!'
        ]);
    }

    /**
     * Get data for API
     */
    public function getData(Request $request)
    {
        $search = $request->query('search');
        $jurusan = $request->query('jurusan');
        $tahun_ajaran = $request->query('tahun_ajaran');

        $kelas = SchoolClassModel::query()
            ->search($search)
            ->filterJurusan($jurusan)
            ->filterTahunAjaran($tahun_ajaran)
            ->orderBy('tingkat')
            ->orderBy('jurusan')
            ->orderBy('nomor_kelas')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }
}
