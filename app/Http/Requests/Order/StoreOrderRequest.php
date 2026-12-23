<?php

namespace App\Http\Requests\Order;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'description' => ['nullable', 'string', 'max:255'],
            'priority' => ['sometimes', 'in:low,medium,high'],
            'sector_id' => ['required', 'integer', 'exists:sectors,id'],
            'order_type_id' => ['required', 'integer', 'exists:order_types,id'],
            'parent_order_id' => ['nullable', 'integer', 'exists:orders,id'],

            'items' => ['sometimes', 'array'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['sometimes', 'integer', 'min:1', 'max:5000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
        ];
    }
}
