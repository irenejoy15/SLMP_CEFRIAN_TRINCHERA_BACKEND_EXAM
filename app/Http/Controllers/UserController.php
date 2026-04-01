<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserCreateRequest;
use App\Models\User;
use Auth;
class UserController extends Controller
{

    public function index(Request $request){
        $search = $request->get('search');
        $pageSize = $request->get('pagesize');
        $currentPage = $request->get('page');
        $user_query = User::query();
        
        if($pageSize && $currentPage):
            $skip = $pageSize * ($currentPage-1);
        endif;

        if(empty($search)||$search == 'null'):
            $users = $user_query->skip($skip)->limit($pageSize)->get();
            $count =  User::count();
        else:
            $users = $user_query->skip($skip)->where('name', 'like', '%' . $search . '%')->limit($pageSize)->get();
            $count =  User::where('name', 'like', '%' . $search . '%')->count();
        endif;

        return response()->json([
            'users' => $users,
            'message' => 'LIST LOADED',
            'maxUsers'=>$count
        ], 200);
    }

    public function create(UserCreateRequest $request){
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        $check_user = User::where('email',$email)->first();
        $hash_password = bcrypt($password);
        if(empty($check_user)):
            $user = User::create([
                'name'=>$name,
                'email'=>$email,
                'password'=>$hash_password,
            ]);
            return  response()->json([
                'result'=>$user,
                'message'=>'USER CREATED'
            ], 201);
        else:
            return  response()->json([
                'result'=>$check_user,
                'message'=>'EMAIL ALREADY EXIST'
            ], 409);
        endif;
    }

    public function edit($id){
        $user = User::where('id',$id)->first();
        return response()->json([
            'user' => $user,
            'message' => 'LIST LOADED',
        ], 200);
    }

    public function update(Request $request){
        $id = $request->input('id');
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        
        if(empty($password)):
        else:
            $hash_password = bcrypt($password);
        endif;
      
        $user_check = User::where('id',$id)->first();
        if(empty($user_check)):
            return  response()->json([
                'result'=>$user_check,
                'message'=>'USER NOT FOUND'
            ], 404);
        endif;

        if(empty($password)):
            $user = User::where('id',$id)->update([
                'name'=>$name,
                'email'=>$email,
            ]);
        else:
            $user = User::where('id',$id)->update([
                'name'=>$name,
                'email'=>$email,
                'password'=>$hash_password,
            ]);
        endif;
        return response()->json([
            'result'=>$user,
            'message'=>'USER UPDATED'
        ], 200);
    }
}
