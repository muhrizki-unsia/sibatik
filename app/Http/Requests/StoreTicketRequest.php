<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:100'],
            'room' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:2000'],
            'reporter_contact' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Nama pelapor wajib diisi.',
            'reporter_name.max' => 'Nama pelapor maksimal 100 karakter.',
            'room.required' => 'Ruangan atau lokasi wajib diisi.',
            'room.max' => 'Ruangan atau lokasi maksimal 100 karakter.',
            'category_id.required' => 'Kategori gangguan wajib dipilih.',
            'category_id.exists' => 'Kategori gangguan yang dipilih tidak valid.',
            'description.required' => 'Deskripsi gangguan wajib diisi.',
            'description.max' => 'Deskripsi gangguan maksimal 2000 karakter.',
            'reporter_contact.max' => 'Kontak maksimal 100 karakter.',
        ];
    }
}
