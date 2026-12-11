<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttributeValueRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $attributeId = $this->route('attributeId');

        return [
            'attribute_id' => [
                'required',
                'integer',
                Rule::in([$attributeId]),
            ],

            'value' => [
                'required',
                'string',
                'max:255',
                Rule::unique('attribute_values','value')->where('attribute_id',$attributeId),
            ],
        ];
    }

    public function messages():array{
        return[
            'attribute_id.in'=>'The attribute Id doesnot match the URl',
            'value.unique'=>'This value already exists for this attributes'
        ];
    }
}
