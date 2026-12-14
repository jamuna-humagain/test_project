<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Password;



class AdminAuthController extends Controller
{
   public function register(Request $request)
   {
    $validated = $request->validate([
        'name'=>'required|string|max:255',
        'email' =>'required|email|unique:users,email',
        'password'=>'required|string|confirmed|min:8',
    ]);

    $admin = User::create([
        'name'=>$validated['name'],
        'email'=>$validated['email'],
        'password'=>Hash::make($validated['password']),
        'role'=>'admin'
    ]);
    
    return response()->json([
        'success'=>'Admin registered successfully',
        'admin'=>$admin
    ]);
   }

   public function login(Request $request)
   {
    
    $credentials=$request->validate([
        'email' =>'required|email',
        'password'=>'required|string',
    ]);

    $admin=User::where('email',$credentials['email'])
    ->where('role','admin')
    ->first();

    if(!$admin || !Hash::check(
        $credentials['password'],
        $admin->password
    )){
        throw ValidationException::withMessages([
            'email'=> ['Invalid admin credentials'],
        ]);
    }

    $token = $admin->createToken('admin-token')->plainTextToken;

    return response()->json([
        'success'=>true,
        'message'=>'Admin loggedin successfully!',
        'admin'=>$admin,
        'token'=>$token,
        'token_type'=>'Bearer'
    ]);
   }

   public function logout(Request $request)
   {
    $request->user()->currentAccessToken()->delete();
    return response()->json([
        'success'=>true,
        'message'=>'Admin logged out successfully'
    ]);
   }

   public function forgotpassword(Request $request)
   {
    $request->validate([
        'email'=>'required|email'
    ]);

    $admin= User::where('email',$request->email)
    ->where('role','admin')
    ->first();

    if(!$admin)
        {
            return response()->json([
                'message'=>'Uanble to process password reset'
            ],422);
        }

        $status = Password::sendResetLink([
            'email'=>$request->email
        ]);

        if($status !==Password::RESET_LINK_SENT){
            return response()->json([
                'message'=>'Unable to send password resent link'
            ],422);
        }

        return response()->json([
            'message'=>'Password resent link  send successfully'
        ]);
   }

   public function resetPassword(Request $request){
    $validated = $request->validate([
        'email'=>'required|email',
        'token'=>'required|string',
        'password'=>'required|string|min:8|confirmed'
    ]);

    $status=Password::reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ), function($user,$password){
            $user->ForceFill([
                'password'=>Hash::make($password)
            ])->save();

            $user->tokens()->delete();
    });

    if($status !==Password::PASSWORD_RESET){
        return response()->json([
            'message'=>'Invalid or expired password reset token'
        ],422);
    }

    return response()->json([
        'message'=>'Password reset successfully'
    ]);
   }


}