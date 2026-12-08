<?php

namespace App\Http\Requests\Customer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class UpdateProfileRequest extends FormRequest
{

public function authorize():bool{
    return true;
}

public function rules():array{
    $customerId = $this->user()->id;
    return[
        'name'=>['required','string','max:255'],
        'email'=>[
            'required',
            'email',
            'max:255',
            Role::unique('customers','email')->ignore($customerId),
           
        ],
        'phone'=>['nullable','string','digit:10']
    ];
}
}
