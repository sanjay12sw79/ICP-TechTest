<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:50|unique:products,sku',
            'price'       => 'required|numeric|min:0',
            'stock_quantity'       => 'required|integer|min:0',
        ];
    }
}
