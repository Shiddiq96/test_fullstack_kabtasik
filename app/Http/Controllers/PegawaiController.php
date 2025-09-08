<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skpd;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(Pegawai::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = Validator::make($request->all(),[
            'nip' => 'required|integer',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|string',
            'jabatan_id' => 'required|integer',
            'skpd_id' => 'required|integer',
            'unit_kerja_id' => 'required|integer',
            'nama_golongan' => 'required|string',
            'nama_pangkat' => 'required|string',
            'alamat_lengkap' => 'required|string',
        ],[
            'nip.required' => 'NIP Wajib DI Isi',
            'nama_lengkap.required' => 'Nama Wajib DI Isi',
            'jenis_kelamin.required' => 'Jenis Kelamin Wajib DI Isi',
            'jabatan_id.required' => 'Jabatan Wajib DI Isi',
            'skpd_id.required' => 'SKPD Wajib DI Isi',
            'unit_kerja_id.required' => 'Unit Kerja Wajib DI Isi',
            'nama_golongan.required' => 'Golongan Wajib DI Isi',
            'nama_pangkat.required' => 'Pangkat Wajib DI Isi',
            'alamat_lengkap.required' => 'Alamat',
        ]);

        if($validated->fails()) {
            return response()->json([
                'message' => false,
                'errors' => $validated->errors()
            ]);
        }

        $data = [
            'nip' => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jabatan_id' => $request->jabatan_id,
            'skpd_id' => $request->skpd_id,
            'unit_kerja_id' => $request->unit_kerja_id,
            'nama_golongan' => $request->nama_golongan,
            'nama_pangkat' => $request->nama_pangkat,
            'alamat_lengkap' => $request->alamat_lengkap,
        ];

        $jabatan = Jabatan::find($request->jabatan_id);
        $skpd = Skpd::find($request->skpd_id);
        $unitkerja = UnitKerja::find($request->unit_kerja_id);

        if(!$jabatan){
            return response()->json([
                'message' => 'ID Jabatan Tidak Ditemukan',
            ]);
        }elseif(!$skpd){
            return response()->json([
                'message' => 'ID SKPD Tidak Ditemukan',
            ]);
        }elseif(!$unitkerja){
            return response()->json([
                'message' => 'ID UnitKerja Tidak Ditemukan',
            ]);
        }else{
            $data = Pegawai::create($data);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);  
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = Pegawai::where('id',$id)->first();

        if(!$data){
            return response()->json([
                'success' => false,
                'error' => 'Data Tidak Di Temukan',
            ]);
        }

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = Pegawai::find($id);

        if(!$data){
            return response()->json(['message'=>'Data Tidak Ditemukan']);
        }

        $validated = $request->validate([
            'nip' => 'required|integer',
            'nama_lengkap' => 'required|string',
            'jenis_kelamin' => 'required|string',
            'jabatan_id' => 'required|integer',
            'skpd_id' => 'required|integer',
            'unit_kerja_id' => 'required|integer',
            'nama_golongan' => 'required|string',
            'nama_pangkat' => 'required|string',
            'alamat_lengkap' => 'required|string',
        ]);

        $data->update($validated);

        return response()->json([
            'message' => 'Data Berhasil Di Rubah',
            'data' => $data,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $deleted = Pegawai::find($id);
        $deleted->delete();

        return response()->json(['message' => 'Data Berhasil Di Hapus']);
    }
}
