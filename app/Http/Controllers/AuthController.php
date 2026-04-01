<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
class AuthController extends BaseController
{
    public function login(Request $request): JsonResponse
    {
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 

            $success['token'] =  $user->createToken(
                'slmp_backend'.'_'.Carbon::now(),
                ['*'],
                Carbon::now()->addDays(1)
            )->plainTextToken; 
            $success['name'] =  $user->name;
   
            return response()->json([
                'token' =>  $success['token'],
                'userId' => $user->id,
                'name'=> $user->name,
                'expiresIn'=>3600
            ]);
        } 
        else{ 
            return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
        } 
    }

    protected function createNewToken($token){
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => auth()->user()
        ]);
    }
}
