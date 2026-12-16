<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $inventory = $this->route('inventory');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('inventories', 'code')->ignore($inventory),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'description' => ['nullable', 'string'],
            'total_quantity' => ['required', 'integer', 'min:1'],
            'available_quantity' => ['required', 'integer', 'min:0', 'lte:total_quantity'],
            'condition' => [
                'required',
                Rule::in(['baik', 'rusak_ringan', 'rusak_berat']),
            ],
            'photo' => ['nullable', 'image', 'max:2048'],
            'desc_state' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
