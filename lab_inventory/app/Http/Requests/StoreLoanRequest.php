<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->hasAnyRole(['mahasiswa', 'dosen']);
    }

    public function rules(): array
    {
        return [
            'loan_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'return_date' => [
                'required',
                'date',
                'after:loan_date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.inventory_id' => [
                'required',
                'exists:inventories,id',
                'distinct',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'loan_letter' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'loan_date.after_or_equal' =>
                'Tanggal peminjaman tidak boleh sebelum hari ini.',

            'return_date.after' =>
                'Tanggal pengembalian harus setelah tanggal peminjaman.',

            'items.required' =>
                'Pilih minimal satu barang.',

            'items.min' =>
                'Pilih minimal satu barang.',

            'items.*.inventory_id.distinct' =>
                'Barang yang sama tidak boleh dipilih lebih dari sekali.',

            'items.*.quantity.min' =>
                'Jumlah barang minimal 1.',

            'loan_letter.required' =>
                'Surat peminjaman wajib diunggah.',

            'loan_letter.mimes' =>
                'Surat peminjaman harus berformat PDF, DOC, atau DOCX.',

            'loan_letter.max' =>
                'Ukuran surat peminjaman maksimal 5 MB.',
        ];
    }
}
