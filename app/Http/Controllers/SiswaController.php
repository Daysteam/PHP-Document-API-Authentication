<?php

namespace App\Http\Controllers;

use App\Http\Resources\SiswaResource;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Siswa::class);
        $siswas = Siswa::all();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengambil data siswa',
            'data' => SiswaResource::collection($siswas)
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Siswa::class);

        $validated = $request->validate([
            'nama' => 'required|string|min:5|max:20',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'required|string|max:10',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:10'
        ]);

        $siswa = DB::transaction(function() use ($validated) {
            $user = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'])
            ]);

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'nama' => $validated['nama'],
                'kelas' => $validated['kelas'],
                'jurusan' => $validated['jurusan']
            ]);

            return $siswa;
        });

        return response()->json([
            'success' => true,
            'code' => 201,
            'message' => 'Berhasil membuat siswa',
            'data' => new SiswaResource($siswa)
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        $this->authorize('view', $siswa);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengambil data siswa',
            'data' => new SiswaResource($siswa)
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $this->authorize('update', $siswa);

        $required = $request->isMethod('put') ? 'required' : 'sometimes';

        if ($request->isMethod('patch') && empty($request->all())) {
            return response()->json([
                'success' => false,
                'code' => 422,
                'message' => 'Minimal satu field harus dikirim'
            ], 422);
        }
        
        $validated = $request->validate([
            'nama' => "$required|string|min:5|max:20",
            'kelas' => "$required|string|max:10",
            'jurusan' => "$required|string|max:10"
        ]);

        $siswa->update($validated);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengupdate siswa',
            'data' => new SiswaResource($siswa)
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $this->authorize('delete', $siswa);
        
        $siswa->delete();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil hapus data siswa'
        ],200);
    }
}
