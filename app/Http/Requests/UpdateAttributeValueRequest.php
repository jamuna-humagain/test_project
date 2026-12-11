<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAttributeValueRequest extends FormRequest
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
        $valueId = $this->route('valueId');
        return [
            'attribute_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::in([$attributeId]),
            ],

            'value' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('attribute_values','value')->where('attribute_id',$attributeId)->ignore($valueId),
            ],
        ];
    }

    public function messages():array{
        return[
            'attribute_id.in'=>'An existing attribute value cannot be moved to another attribute',
            'value.unique'=>'This value already exists for this attribute'
        ];
    }
}
