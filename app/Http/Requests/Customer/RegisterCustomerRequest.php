<?php

namespace App\Http\Requests\Customer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterCustomerRequest extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }

  public function rules():array
  {
    return[
        'name'=>'required|string|max:255',
        'email'=>'required|email|max:255|unique:users,email',
        'password'=>'required|string|min:8|confirmed',
        'phone'=>'nullable|string|digit:10'
    ];
  }

  public function messages():array{
    return[
        'name.required'=>'Customer name is required',
        'email.required'=>'Email address is required',
        'email.unique'=>'This email is already taken',
        'password.required'=>'Password is required',
        'password.confirmed'=>'Password confirmation doesnot match'
    ];
  }
}
