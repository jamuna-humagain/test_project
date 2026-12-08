<?php

namespace App\Http\Requests\Customer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginCustomerRequest extends FormRequest
{
   public function authorize():bool{
    return true;
   }

   public function rules():array{
    return [
        'email'=>'required|email',
        'password'=>'required|string'

    ];
   }
   
   public function messages():array{
    return[
        'email.required'=>'Email address is required',
        'email.email'=>'Please enter a valid email address',
        'password.required'=>'Password field is a must'
        
    ];
   }


}
