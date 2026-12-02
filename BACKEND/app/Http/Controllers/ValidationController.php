<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Validation;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    public function create(Request $request){
        $request->validate([
            'job'=>'required|string',
            'job_description'=>'required|string',
            'income'=>'required|numeric|min:1|decimal:0,2',
            'reason_accept'=>'required|string',
        ]);
        $validation = $request->user()->validation()->create([
            'society_id'=>$request->user()->id,
            'status'=>'pending',
            'job'=>$request->job,
            'job_description'=>$request->job_description,
            'income'=>$request->income,
            'reason_accept'=>$request->reason_accept,
        ]);
        return response()->json([
            'status'=>'success',
            'message'=>'Request data validation sent successful',
            'data'=>$validation
        ], 201);
    }

    public function index(Request $request){
        $validation = $request->user()->validation()->get();
        return response()->json([
            'status'=>'success',
            'message'=>'Get data validation successful',
            'data'=>['validation'=>$validation]
        ], 200);
    }
}
