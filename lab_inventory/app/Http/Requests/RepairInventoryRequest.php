<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RepairInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Jumlah barang yang diperbaiki wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka bulat.',
            'quantity.min' => 'Minimal satu barang harus diperbaiki.',
        ];
    }
}
