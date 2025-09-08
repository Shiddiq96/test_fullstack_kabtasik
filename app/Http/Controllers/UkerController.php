<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skpd;
use App\Models\Unitkerja;
use Illuminate\Support\Facades\Validator;

class UkerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(UnitKerja::all());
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
            'unit_kerja' => 'required|string',
            'skpd_id' => 'required|',
        ],[
            'unit_kerja.required' => 'Unit Kerja Wajib Di Isi',
            'skpd_id.required' => 'SKPD Wajid Di Isi',
        ]);

        if($validated->fails()) {
            return response()->json([
                'message' => false,
                'errors' => $validated->errors()
            ]);
        }

        $data = [
            'unit_kerja' => $request->unit_kerja,
            'skpd_id' => $request->skpd_id,
        ];

        $skpd = Skpd::find($request->skpd_id);
        if(!$skpd){
            return response()->json([
                'message' => 'ID SKPD Tidak Ditemukan',
            ]);
        }else{
            $data = Unitkerja::create($data);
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
        $data = UnitKerja::where('id',$id)->first();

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
        $data = UnitKerja::find($id);

        if(!$data){
            return response()->json(['message'=>'Data Tidak Ditemukan']);
        }

        $validated = $request->validate([
            'unit_kerja'   => 'required|string|max:255',
            'skpd_id' => 'required',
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
        $deleted = UnitKerja::find($id);
        $deleted->delete();

        return response()->json(['message' => 'Data Berhasil Di Hapus']);
    }
}
