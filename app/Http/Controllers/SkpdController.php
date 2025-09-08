<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skpd;
use Illuminate\Support\Facades\Validator;

class SkpdController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $skpd = Skpd::all();
        return view('skpd', compact('skpd'));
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
            'nama' => 'required|string',
        ],[
            'nama.required' => 'nama SKPD Wajib Di Isi',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'message' => false,
                'errors' => $validated->errors()
            ]);
        }
        $data = [
            'nama' => $request->nama,
        ];

        $data = Skpd::create($data);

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
        $data = Skpd::where('id',$id)->first();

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
        $data = Skpd::find($id);

        if(!$data){
            return response()->json(['message'=>'Data Tidak Ditemukan']);
        }

        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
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
