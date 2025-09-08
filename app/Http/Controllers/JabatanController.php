<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(Jabatan::all());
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
            'jabatan' => 'required|string',
        ],[
            'jabatan.required' => 'Jabatan Wajib Di Isi',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'message' => false,
                'errors' => $validated->errors()
            ]);
        }
        $data = [
            'jabatan' => $request->jabatan,
        ];

        $jabatan = jabatan::create($data);

        return response()->json([
            'success' => true,
            'data' => $jabatan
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
        $data = jabatan::where('id',$id)->first();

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
        $data = jabatan::find($id);

        if(!$data){
            return response()->json(['message'=>'Data Tidak Ditemukan']);
        }

        $validated = $request->validate([
            'jabatan'   => 'required|string|max:255',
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
        $deleted = jabatan::find($id);
        $deleted->delete();

        return response()->json(['message' => 'Data Berhasil Di Hapus']);
    }
}
