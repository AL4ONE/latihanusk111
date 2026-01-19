<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

//TODO: kalau mau buat data langkah pertama
//TODO: 1. validasi



    // TODO: alur register


    public function register(Request $request){
        //TODO: membuat validasi data yang perlu diinput
        $validasi = Validator::make($request->all(), [
            "name" => "required|min:3|unique:users,name",
            "role_id" => "required|exists:roles,id",
            "password" => "required|min:6",
        ]);

        //TODO: return pesan gagal
        if($validasi->fails()){
            return response()->json([
                "status" => "failed",
                "message" => "validation failed",
                "error" => $validasi->errors(),
            ]);
        }

        //TODO: create data User
        $user = User::create([
            "name" => $request->name,
            "password" => $request->password,
            "role_id" => $request->role_id,
        ]);


        //TODO: membuat Token untuk user yang register/yang dibuat
        $token = $user->createToken("token")->plainTextToken;


        //TODO: tampilkan data dan token
        return response()->json([
            'status' => "success",
            "message" => "account Register Successfully",
            "data" => $user,
            "token" => $token
        ]);
    }






    public function login(Request $request){
        //TODO: pengecheckan bahwa data user sama dengan yang ada di database
        $auth = Auth::attempt([
            "name" => $request->name,
            "password" => $request->password,
        ]);
        //akun alfian

        if(!$auth){
            return response()->json([
                'status' => "failed",
                'message' => "wrong username or password",
            ]);
        }

        $user = auth()->user();
        $token = $user->createToken("token")->plainTextToken;

        return response()->json([
            'status' => "success",
            "token" => $token
        ]);
    }




    public function logout(){


        $user = Auth::guard("sanctum")->user();
        $user->tokens()->delete();

        return response()->json([
            'status' => "logout success"
        ]);
    }

}
