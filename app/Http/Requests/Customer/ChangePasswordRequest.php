<?php

namespace App\Http\Requests\Customer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{

public function authorize():bool{
    return true;
}

public function rules():array{
    return[
        'current_password'=>['required','string'],
        'password'=>['required','string','confirmed','min:8','different:current_password'],
    ];
}

public function messages():array{
    return[
        'password.confirmed'=>'The password confirmation doesnot match',
        'password.different'=>'The new password must be different from the current password',
    ];
}
}
