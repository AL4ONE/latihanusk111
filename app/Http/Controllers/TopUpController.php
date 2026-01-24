<?php

namespace App\Http\Controllers;

use App\Models\TopUp;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TopUpController extends Controller
{
    public function createTopUP(Request $request){
        $v = Validator::make($request->all(), [
            'nominals' => "required",
            'user_id' => "exists:users,id",
        ]);
        if($v->fails()){
            return response()->json([
                'status' => "failed",
                'message' => "invalid field",
                "errors" => $v->errors(),
            ]);
        }

        $orId = Str::uuid();
        $user = Auth::guard("sanctum")->user()->id;

        $walletUser = Wallet::where("user_id", $user)->get();
        // dd($user);
        $top = TopUp::create([
            'nominals' => $request->nominals,
            'order_id' => $orId,
            'status' => "unconfirmed",
            'user_id' => $user,
        ]);


        return response()->json([
            'status' => "success",
            'data' => $top,
        ]);
    }




    public function update($id, Request $request){
        $top = TopUp::where("id", $id)->first();
        if(!$top){
            return response()->json([
                'status'=> "failed",
                'message' => "data not found"
            ]);
        }

        $top->update([
            'status' => $request->status,
        ]);

        $wallet = Wallet::where("user_id", $top->user_id)->first();
        
        if($top->status == "confirmed"){
            $result = $wallet->credit + $top->nominals;
            $wallet->update([
                'credit' => $result
            ]);
        }

        return response()->json([
            'status' => "success",
            'data' => $top,
        ]);
    }
}
