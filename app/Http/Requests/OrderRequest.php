<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
        // Check if this is a multiple orders request
        if ($this->has('orders')) {
            return [
                'orders' => ['required', 'array', 'min:1'],
                'orders.*.user_id' => ['required', 'exists:users,id'],
                'orders.*.product_name' => ['required', 'string', 'max:255'],
                'orders.*.quantity' => ['required', 'integer', 'min:1'],
                'orders.*.price' => ['required', 'numeric', 'min:0'],
            ];
        }
        
        // Single order validation (for edit/update)
        return [
            "user_id" => ["required", "exists:users,id"],
            "product_name" => ["required", "string", "max:255"],
            "quantity" => ["required", "integer", "min:1"],
            "price" => ["required", "numeric", "min:0"],
        ];
    }
}
