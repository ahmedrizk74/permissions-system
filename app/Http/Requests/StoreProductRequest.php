<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
        'user_id' => 'sometimes|exists:users,id',
       'name_product' => 'sometimes|string|max:255',
        'product_description' => 'sometimes|string',
        'price' => 'sometimes|decimal:2',
        'product_picture' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
        
        ];
    }
}
