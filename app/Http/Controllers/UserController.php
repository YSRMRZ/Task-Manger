<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    function index()
    {
        $users=[
            ['id'=>1,'name'=>'John','email'=>'john@gmail.com'],
            ['id'=>2,'name'=>'Jim','email'=>'jim@gmail.com'],
            ['id'=>3,'name'=>'Jim','email'=>'jim@gmail.com'],
        ];
//        foreach ($users as $user) {
//            echo $user['id'].','.$user['name'].','.$user['email']."\n"';
//        }
        return response()->json($users);

    }

    function checkUser($id)
    {
        if($id>10)
        {
            return response()->json(['message'=>'Access denied. Id exceeded the allowed limit.'],403);
        }
       else
       {
           return response()->json(['message'=>'Welcome ! Your Id is valid.']);
       }
    }

    public function getProfile($userId)
    {
        $user = User::findOrFail($userId);

        $profile = $user->profile;


        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found.'
            ], 404);
        }
        if($profile->user_id != $userId){
            return response()->json(['message'=>'Access denied.'],403);
        }

        return response()->json($profile, 200);
    }


    public function getTasks($userId)
    {
        $tasks = User::findorfail($userId)->tasks;
//        $tasks = Task::all()->where('user_id',$userId);
        return response()->json($tasks,200);
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message'=>'User Registered successfully.'
            ,'User' => $user],201);

    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json(["message"=>"Invalid Credentials"],401);
        }
        $user = User::where('email',$request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
             'message'=>'Login successfully.'
            ,'User' => $user
            ,'Token' =>$token
        ],201);

    }
    public function logout( Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message'=>'Logout successfully.'
        ],204);

    }


    public function info()
    {
//        $user_id = Auth::id();

        $userData = User::with('profile')->get();
        return  UserResource::collection($userData);
    }


}
