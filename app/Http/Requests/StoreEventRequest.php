<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('organizer') || $this->user()?->hasRole('administrator') || false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where(fn ($query) => $query->whereNull('deleted_at')->where('is_active', true))],
            'description' => ['required', 'string', 'max:10000'],
            'location' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'registration_opens_at' => ['required', 'date', 'before_or_equal:registration_closes_at'],
            'registration_closes_at' => ['required', 'date', 'before_or_equal:starts_at'],
            'is_published' => ['sometimes', 'boolean'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul acara wajib diisi.',
            'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',
            'description.required' => 'Deskripsi acara wajib diisi.',
            'location.required' => 'Lokasi acara wajib diisi.',
            'capacity.min' => 'Kapasitas peserta minimal satu orang.',
            'ends_at.after' => 'Waktu selesai harus setelah waktu mulai.',
            'registration_closes_at.before_or_equal' => 'Pendaftaran harus ditutup paling lambat saat acara dimulai.',
            'cover_image.image' => 'Sampul harus berupa gambar.',
            'cover_image.max' => 'Ukuran sampul maksimal 4 MB.',
        ];
    }
}
