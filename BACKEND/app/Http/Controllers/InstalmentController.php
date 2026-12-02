<?php

namespace App\Http\Controllers;

use App\Models\Instalment;
use Illuminate\Http\Request;

class InstalmentController extends Controller
{
    public function index(){
        $instalments = Instalment::with('available_month')->get();
        return response()->json([
            'status'=>'success',
            'message'=>'Get all instalment successful',
            'data'=>$instalments,
        ], 200);
    }
    public function show($id){
        $instalment = Instalment::with('available_month')->findOrFail($id);
        return response()->json([
            'status'=>'success',
            'message'=>'Get instalment detail successful',
            'data'=>$instalment,
        ], 200);
    }
}
