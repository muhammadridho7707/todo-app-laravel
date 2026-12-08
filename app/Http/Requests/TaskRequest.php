<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $due = ['nullable', 'date'];

        // Tenggat tidak boleh lewat, hanya saat membuat tugas baru
        if ($this->isMethod('post')) {
            $due[] = 'after_or_equal:-1 minute';
        }

        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_at' => $due,
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'category_id.required' => 'Pilih kategori terlebih dahulu.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'due_at.date' => 'Format tenggat tidak valid.',
            'due_at.after_or_equal' => 'Tenggat tidak boleh di waktu yang sudah lewat.',
        ];
    }
}
