<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReturnRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],

            'items.*.quantity' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'items.*.condition' => [
                'nullable',
                'in:baik,rusak_ringan,rusak_berat,dalam_perbaikan',
            ],

            'items.*.damage_notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $items = $this->input('items', []);
            $hasReturn = false;

            foreach ($items as $id => $item) {
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($quantity > 0) {
                    $hasReturn = true;

                    if (empty($item['condition'])) {
                        $validator->errors()->add(
                            "items.$id.condition",
                            'Kondisi barang wajib dipilih.'
                        );
                    }
                }
            }

            if (!$hasReturn) {
                $validator->errors()->add(
                    'items',
                    'Masukkan jumlah barang yang dikembalikan.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Data barang wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah pengembalian harus berupa angka.',
            'items.*.quantity.min' => 'Jumlah pengembalian tidak boleh negatif.',
            'items.*.condition.in' => 'Kondisi barang tidak valid.',
        ];
    }
}
