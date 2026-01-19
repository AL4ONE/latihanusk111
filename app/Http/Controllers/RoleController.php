<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use phpDocumentor\Reflection\Types\Integer;

class RoleController extends Controller
{

    public function index(){
        $roles = Role::all();

        // if(!$roles){
        //     return response()->json([
        //         'status' => "failed",
        //         'message' => "roles not found"
        //     ]);
        // }
        return response()->json([
            'status' => "success",
            'roles' => $roles,
        ]);
    }

    public function store(Request $request){
        //TODO: va
        $val = Validator::make($request->all(), [
            "name" => "required",
        ]);

        if($val->fails()){
            return response()->json([
                'status' => "failed",
                'errors' => $val->errors()
            ]);
        }

        $role = Role::create([
            "name" => $request->name
        ]);

        return response()->json([
            'status' => "success",
            'data' => $role->name,
        ]);
    }

    public function show($id){
        $role = Role::where("id", $id)->first();

        if(!$role){
            return response()->json([
                'status' => "not found",
            ]);
        }

        return response()->json([
            'status' => "success",
            'data' => $role->name
        ]);


    }


    public function update(Request $request, $id){
        $role = Role::where("id", $id)->first();

        if(!$role){
            return response()->json([
                'message' => "role not found",
            ]);
        }

        $val = Validator::make($request->all(), [
            'name' => "required",
        ]);

        if($val->fails()){
            return response()->json([
                'message' => "invalid field",
                'error' => $val->errors(),
            ]);
        }

        $role->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => "success",
            'data' => $role->name
        ]);
    }

    public function destroy($id){
        $role = Role::where("id", $id)->first();

        if(!$role){
            return response()->json([
                'message' => "role Not Found"
            ]);
        }

        $role->delete();

        return response()->json([
            'status' => "succes",
            'message' => "role deleted successfully",
        ]);
    }
}
