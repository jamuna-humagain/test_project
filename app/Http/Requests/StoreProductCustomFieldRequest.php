<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductCustomFieldRequest extends FormRequest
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
        $productId = $this->route('productId');

        return [
            'label' => [
                'required',
                'string',
                'max:255',
            ],

            'field_key' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z][a-zA-Z0-9_]*$/',
                Rule::unique('product_custom_fields','field_key')
                ->where('product_id',$productId),
            ],

            'field_type' => [
                'required',
                Rule::in(['text', 'textarea', 'number', 'select']),
            ],

            'is_required' => [
                'sometimes',
                'boolean',
            ],

            'options' => [
                'nullable',
                'array',
                'required_if:field_type,select',
            ],

            'options.*' => [
                'required',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'sometimes',
                'integer',
                'min:0',
            ],

            'status' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages():array{
        return[
            'field_key.unique'=>'This field key already exists for this products',

        ];
    }
}
