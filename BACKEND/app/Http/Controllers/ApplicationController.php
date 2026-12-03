<?php

namespace App\Http\Controllers;

use App\Models\Applyment;
use App\Models\ApplymentStatus;
use App\Models\AvailableMonth;
use App\Models\Validation;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request) {
        $application = Applyment::where('society_id', $request->user()->id)->with(['instalment.brand', 'availableMonth','status'])->get();

        return response()->json([
            'status'=>'success',
            'message'=>'Get installment successful',
            'data'=>['installment'=>$application->map(function($app){
                return [
                    'id'=>$app->id,
                    'car' => $app->instalment?->cars,
                    'brand' => $app->instalment?->brand?->brand,
                    'price' => $app->instalment?->price,
                    'description' => $app->instalment?->description,
                    'application' => [
                        'month' => (string) $app->availableMonth->month,
                        'nominal' => (string) $app->availableMonth->nominal,
                        'apply_status' => $app->status ? $app->status->status : 'pending',
                        'notes' => $app->notes,
                        'date' => $app->date,
                    ]
                ];
            })]
        ]);
    }
    public function store(Request $request){
        $request->validate([
            'installment_id'=>'required|integer|exists:installment,id',
            'months'=>'required|integer',
            'notes'=>'required|string'
        ]);

        $validation = Validation::where('society_id', $request->user()->id)->where('status', 'accepted')->first();
        if (!$validation){
            return response()->json([
                'status'=>'error',
                'message'=>'Your data validator must be accepted by validator before'
            ], 401);
        }
        if (Applyment::where('society_id', $request->user()->id)->exists()){
            return response()->json([
                'status'=>'error',
                'message'=>'Application for a instalment can only be once'
            ],401);
        }
        $availableMonth = AvailableMonth::where('installment_id', $request->installment_id)->where('month', $request->months)->first();
        if (!$availableMonth) {
            return response()->json([
                'message' => 'The selected months is not available for this installment'
            ], 400);
        }

        $application = Applyment::create([
            'notes'=>$request->notes,
            'available_month_id'=>$availableMonth->id,
            'date'=>now(),
            'society_id'=>$request->user()->id,
            'installment_id'=>$request->installment_id
        ]);
        ApplymentStatus::create([
            'date'=>now(),
            'society_id'=>$request->user()->id,
            'installment_id'=>$request->installment_id,
            'available_month_id'=>$availableMonth->id,
            'installment_apply_societies_id'=> $application->id,
            'status'=>'pending'
        ]);

        return response()->json([
            'status'=>'success',
            'message'=>'Applying for installment successful',
            'data'=>$application
        ], 201);
    }
}
