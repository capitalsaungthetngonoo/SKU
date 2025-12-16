<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreM_ItemImageRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'Item_Code' => [
            //     'required',
            //     'string',
            //     'max:32',
            //     'unique:m__items,Item_Code',
            //     'regex:/^[A-Za-z0-9]+$/', // only letters & numbers
            // ],
            'Item_Code' => 'required|alpha_num|max:32|unique:m__items,Item_Code',
            'Item_Name' => 'required|string|max:32',
            'JanCD' => 'required|digits:13|integer',
            'MakerName' => 'string|max:250',
            'Memo' => 'nullable|string|max:410',
            // PRICE
            'ListPrice' => 'required|numeric|min:0',
            'SalePrice' => 'required|numeric|min:0',
            // SKU
            'skus.*.Size_Name'  => 'required|string|max:32',
            'skus.*.Color_Name' => 'required|string|max:32',
            'skus.*.Size_Code'  => 'required|integer',
            'skus.*.Color_Code' => 'required|integer',
            'skus.*.JanCode'    => 'required|digits:13',
            'skus.*.Quantity'   => 'required|integer|min:0',
            // IMAGES
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'Item_Code.regex' => 'Item_Code must be alphanumeric without special characters.',
            'JanCD.digits' => 'JanCD must be exactly 13 digits.',
        ];
    }
}
