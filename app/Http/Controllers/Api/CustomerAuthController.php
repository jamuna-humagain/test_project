<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ChangePasswordRequest;
use App\Http\Requests\Customer\ForgotPasswordRequest;
use App\Http\Requests\Customer\LoginCustomerRequest;
use App\Http\Requests\Customer\RegisterCustomerRequest;
use App\Http\Requests\Customer\ResetPasswordRequest;
use App\Http\Requests\Customer\UpdateProfileRequest;
use App\Models\Customer;
use App\Models\CustomerPasswordResetToken;
use App\Models\User;
use DB;
use Dotenv\Exception\ValidationException;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\password;
use Str;


class CustomerAuthController extends Controller
{
    // public function register(Request $request)
    // {
    //     $validated= $request->validate([
    //         'name'=>'required|string|max:255',
    //         'email'=>'required|email|unique:users,email',
    //         'password'=>'required|string|min:8|confirmed'
    //     ]);

    //     $customer = User::create([
    //         'name'=>$validated['name'],
    //         'email'=>$validated['email'],
    //         'password'=>Hash::make($validated['password'])
    //     ]);

    //     return response()->json([
    //         'success'=>true,
    //         'message'=>'Customer registered successfully',
    //         'customer'=>$customer,
    //     ]);
    // }


    public function register(RegisterCustomerRequest $request){
        $customer=Customer::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'phone'=>$request->phone
        ]);

        $token = $customer->createToken('customer-token')->plainTextToken();

        return response()->json([
            'success'=>true,
            'message'=>'Customer registered successfully',
            'data'=>[
                'customer'=>$customer,
                'token'=>$token
            ]
        ]);
    }
    // public function login(Request $request){
    //     $credentials = $request->validate([
    //         'email' =>'required|email',
    //         'password'=>'required|string'
    //     ]);

    //     $customer=User::where('email',$credentials['email'])
    //     ->where('role','customer')
    //     ->first();

    //     if(!$customer || !Hash::check(
    //         $credentials['password'],
    //         $customer->password
    //     ))
    //     {
    //         throw ValidationException::withMessages([
    //             'email'=>['Invalid customers credentiasls'],
    //         ]);
    //     }

    //     $token = $customer->createToken('customer-token')->plainTextToken;

    //     return response()->json([
    //         'success'=>true,
    //         'message'=>'Customer logged in successfully',
    //         'customer'=>$customer,
    //         'token'=>$token,
    //         'token_type'=>'Bearer'
    //     ]);
    // }

    
    
    public function login(LoginCustomerRequest $request){
        $customer = Customer::where('email',$request->email)->first();

        if(!$customer || Hash::check($request->password,$customer->password)){
            return response()->json([
                'success'=>false,
                'message'=>'Invalid email or password'
            ],401);
        }

        $token= $customer->createToken('customer-token')->plainTextToken();

        return response()->json([
            'success'=>true,
            'message'=>'Customer login successful',
            'data'=>[
                'customer'=>$customer,
                'token'=>$token
            ]
        ],200);
    }
    
    // public function logout(Request $request)
    // {
    //     $request->user()->currentAccessToken()->delete();
    //     return response()->json([
    //         'success'=>true,
    //         'message'=>'Customer logged out successfully'
    //     ]);
    // }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success'=>true,
            'message'=>'Customer logged out successfully'
        ],200);
    }

    // public function forgotpassword(Request $request)
    // {
    //     $request->validate([
    //         'email'=>'required|email'
    //     ]);

    //     $customer = User::where('email,$request->email')
    //     ->where('role','customer')
    //     ->first();

    //     if(!$customer)
    //         {
    //             return response()->json([
    //                 'message'=>'Unable to process password reset '
    //             ],422);
    //         }

    //         $status = Password::sendResetLink([
    //             'email'=>$request->email
    //         ]);

    //         if($status !==Password::RESET_LINK_SENT){
    //             return response()->json([
    //                 'message'=>'Unable to send password resent link'
    //             ],422);

    //             return response()->json([
    //                 'message'=>'password resent link send successfully '
    //             ]);
    //         }
    // }

    
    
public function forgotPassword(ForgotPasswordRequest $request)
{
    $customer = Customer::where('email', $request->email)->first();

    if ($customer) {
        $token = Str::random(6);

        CustomerPasswordResetToken::updateOrCreate(
            [
                'customer_id' => $customer->id,
            ],
            [
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addMinutes(15),
            ]
        );

        Mail::raw(
            "Your password reset token is: {$token}\n\nThis token expires in 15 minutes.",
            function ($message) use ($customer) {
                $message->to($customer->email)
                    ->subject('Customer Password Reset');
            }
        );
    }

    return response()->json([
        'success' => true,
        'message' => 'If the email is registered, a password reset token has been sent.',
    ], 200);
}
    
    
    // public function resetPassword(Request $request)
    // {
    //     $validated = $request->validate([
    //         'email'=>'required|email',
    //         'token'=>'required|string',
    //         'password'=>'required|string|min:8|confirmed'
    //     ]);

    //     $status=\Password::reset(
    //         $request->only(
    //             'email',
    //             'password',
    //             'password_confirmation',
    //             'token'
    //         ),function($user,$password){
    //             $user->ForceFill([
    //                 'password'=>Hash::make($password)
    //             ])->save();

    //             $user->tokens()->delete();
    //         }
    //     );

    //     if($status !==Password::PASSWORD_RESET){
    //         return response()->json([
    //             'message'=>'Invalid or expired password reset token'
    //         ],422);
    //     }

    //     return response()->json([
    //         'message'=>'Password reset successfully'
    //     ]);
    // }

 public function resetPassword(ResetPasswordRequest $request)
{
    return DB::transaction(function () use ($request) {

        $customer = Customer::where('email', $request->email)
            ->lockForUpdate()
            ->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token.',
            ], 422);
        }

        $resetRecord = CustomerPasswordResetToken::where(
            'customer_id',
            $customer->id
        )->lockForUpdate()->first();

        if (
            !$resetRecord ||
            $resetRecord->expires_at->isPast() ||
            !hash_equals(
                $resetRecord->token_hash,
                hash('sha256', $request->token)
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token.',
            ], 422);
        }

        $customer->update([
            'password' => $request->password,
        ]);

        $resetRecord->delete();

     
        $customer->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully. Please log in again.',
        ], 200);
    });
}

//     public function updateProfile(Request $request)
// {
//     $user = $request->user();

//     $validated = $request->validate([
//         'name' => 'sometimes|required|string|max:255',
//         'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
//     ]);

//     $user->update($validated);

//     return response()->json([
//         'success' => true,
//         'message' => 'Profile updated successfully',
//         'data' => $user
//     ], 200);
// }


public function updateProfile(UpdateProfileRequest $request){
    $customer = $request->user();
    $customer->update($request->validated());

    return response()->json([
        'success'=>true,
        'message'=>'Profile updated successfully',
        'customer'=>$customer,
    ],200);
}


public function changePassword(ChangePasswordRequest $request){
    $customer=$request->user();

    if(!Hash::check(
        $request->current_password,
        $customer->password
    )){
        return response()->json([
            'success'=>false,
            'message'=>'current password is incorrect'
        ],422);
    }
    $customer->updated([
        'password'=>$request->password(),
    ]);
  $customer->tokens()->delete();

    return response()->json([
        'success'=>true,
        'message'=>'password changed successfully. please log in again'
    ],200);
}

}
