<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::all();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        //validasi: https://laravel.com/docs/12.x/validation
        $request->validate(
            [
                'nama_pegawai' => 'required',
                'nik' => 'required|numeric|unique:pegawais,nik',
                'alamat' => 'required',
                'umur' => 'required|numeric',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required',
                'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            ],
            [
                'nama_pegawai.required' => 'Nama harus diisi',
                'nik.required' => 'NIK harus diisi',
                'nik.numeric' => 'NIK harus berupa angka',
                'alamat.required' => 'Alamat harus diisi',
                'umur.required' => 'Umur harus diisi',
                'umur.numeric' => 'Umur harus berupa angka',
                'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
                'tempat_lahir.required' => 'Tempat lahir harus diisi',
                'jenis_kelamin.required' => 'Jenis kelamin harus diisi',
                'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan'

            ]
        );
        // cara pertama
        // Pegawai::create([
        //     'nama_pegawai'=>$request->nama_pegawai,
        //     'nik'=>$request->nik,
        //     'alamat'=>$request->alamat,
        //     'umur'=>$request->umur,
        //     'tanggal_lahir'=>$request->tanggal_lahir,
        //     'tempat_lahir'=>$request->tempat_lahir,
        //     'jenis_kelamin'=>$request->jenis_kelamin,
        // ]);

        // Cara kedua
        // pastikan name input (di form) sama dengan nama di model
        Pegawai::create($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil ditambahkan.');
    }
    public function edit(string $id)
    {

        $pegawai = Pegawai::find($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Pegawai $pegawai)
    {

        $request->validate(
            [
                'nama_pegawai' => 'required',
                'nik' => 'required|numeric|unique:pegawais,nik,' . $pegawai->id,
                'alamat' => 'required',
                'umur' => 'required|numeric',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required',
                'jenis_kelamin' => 'required|in:laki-laki,perempuan'
            ]
            ,
            [
                'nama_pegawai.required' => 'Nama harus diisi',
                'nik.required' => 'NIK harus diisi',
                'nik.numeric' => 'NIK harus berupa angka',
                'alamat.required' => 'Alamat harus diisi',
                'umur.required' => 'Umur harus diisi',
                'umur.numeric' => 'Umur harus berupa angka',
                'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
                'tempat_lahir.required' => 'Tempat lahir harus diisi',
                'jenis_kelamin.required' => 'Jenis kelamin harus diisi',
                'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan'

            ]
        );
        //jika seluruh kolom boleh di update
        // $pegawai->update($request->all());

        //jika salah satu kolom tidak boleh di update
        //disable juga di frontend
        //cara 1
        //hapus update yang tidak boleh diubah
        $pegawai->update([
            'nama_pegawai'=>$request->nama_pegawai,
            // 'nik'=>$request->nik, contohnya nik gak boleh diganti
            'alamat'=>$request->alamat,
            'umur'=>$request->umur,
            'tanggal_lahir'=>$request->tanggal_lahir,
            'tempat_lahir'=>$request->tempat_lahir,
            'jenis_kelamin'=>$request->jenis_kelamin,
        ]);

        //cara 2
        $pegawai->update($request->except(['nik']));

        return redirect()->route('pegawai.index');


    }
    public function destroy(String $id){
        Pegawai::destroy($id);
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus');
    }
}
