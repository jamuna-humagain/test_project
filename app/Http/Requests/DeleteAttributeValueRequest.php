<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class DeleteAttributeValueRequest extends FormRequest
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
        return [];
    }

    public function withValidator(Validator $validator):void
    {
        $validator->after(function(Validator $validator){
            $attributeId = $this->route('attributeId');
            $valueId= $this->route('valueId');

            $value = \App\Models\AttributeValue::where('attribute_id',$attributeId)->find($valueId);


            if($value && $value->productVariants()->exists()){
                $validator->errors()->add(
                    'attribute_value',
                    'This value is used by existing product variants and cannot be deleted',
                );
            }
        });
    }
}
