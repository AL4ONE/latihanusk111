<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        //TODO: va
        $val = Validator::make($request->all(), [
            "name" => "required",
        ]);

        if ($val->fails()) {
            return response()->json([
                'status' => "failed",
                'errors' => $val->errors()
            ]);
        }

        $data = Category::create([
            "name" => $request->name
        ]);

        return response()->json([
            'status' => "success",
            'data' => $data->name,
        ]);
    }
}
