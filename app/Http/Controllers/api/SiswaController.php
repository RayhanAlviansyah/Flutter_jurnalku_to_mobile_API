<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\siswaResource;
use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
        public function index(){
            $Siswa = Siswa::latest()->paginate(10);
            return new siswaResource($Siswa);
        }

        public function store(Request $request){
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'password' => 'required|string|unique:siswas,password',
                'nis' => 'required|string|unique:siswas,nis',
                'rombel' => 'required|string|max:255',
                'rayon' => 'required|string|max:255',
            ]);

            if($validator->fails()){
                return response()->json($validator->errors(), 422);
            }

            $Siswa = Siswa::create([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'nis' => $request->nis,
                'rombel' => $request->rombel,
                'rayon' => $request->rayon,
            ]);

            return new siswaResource($Siswa);
        }

        public function show($id){
            $Siswa = Siswa::findOrFail($id);
            return new siswaResource($Siswa);
        }

        public function destroy($id){
            $Siswa = Siswa::findOrFail($id);
            $Siswa->delete();

            return new siswaResource($Siswa);
        }

        public function update(Request $request, $id){
            $Siswa = Siswa::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'password' => 'required|string|unique:siswas,password,'.$Siswa->id,
                'nis' => 'required|string|unique:siswas,nis,'.$Siswa->id,
                'rombel' => 'required|string|max:255',
                'rayon' => 'required|string|max:255',
            ]);

            if($validator->fails()){
                return response()->json($validator->errors(), 422);
            }

            $Siswa->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'nis' => $request->nis,
                'rombel' => $request->rombel,
                'rayon' => $request->rayon,
            ]);

            return new siswaResource($Siswa);
        }
}
