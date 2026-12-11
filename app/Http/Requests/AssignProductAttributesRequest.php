<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Validator;

class AssignProductAttributesRequest extends FormRequest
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
        return [
            'attribute_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'attribute_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:attributes,id',
            ],
        ];
    }

    public function withValidator(Validator $validator):void{
        $validator->after(function (Validator $validator){
            $product =Product::find($this->route('productId'));

            if(!$product){
                return;
            }

            if($product->variants()->exists()){
                $currentAttributeIds=$product->attributes()->pluck('attributes.id')->sort()->values();
            
                $newAttributeIds=collect($this->input('attribute_ids',[]))->sort()->values();

                if($currentAttributeIds->all()!==$newAttributeIds->all()){
                    $validator->errors()->add(
                        'attribute_ids',
                        'You cannot change assigned attributes after product variants have been created',
                    );
                }
            
            
                }

        });
    }
}
