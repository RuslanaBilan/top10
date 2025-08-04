<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToComparisonRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'subcategory_slug' => 'required|string|exists:categories,slug',
        ];
    }

    public function productId(): int
    {
        return (int) $this->input('product_id');
    }

    public function subcategorySlug(): string
    {
        return (string) $this->input('subcategory_slug');
    }
}
