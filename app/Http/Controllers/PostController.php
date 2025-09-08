<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return response()->json(Post::all());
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
            'name'   => 'required|string|max:255',
            'description' => 'required|string',
        ],[
            'name.required' => 'nama wajib di isi',
            'description.required' => 'deskripsi wajib di isi',
        ]);

          if ($validated->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validated->errors()
            ], 422);
        }
        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        $post = Post::create($data);

        return response()->json([
            'success' => true,
            'data' => $post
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
        $data = Post::where('id',$id)->first();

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
        $data = Post::find($id);

        if(!$data){
            return response()->json(['message'=>'Data Tidak Ditemukan']);
        }

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'description' => 'required|string',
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
        $deleted = Post::find($id);
        $deleted->delete();

        return response()->json(['message' => 'Data Berhasil Di Hapus']);

    }
}
