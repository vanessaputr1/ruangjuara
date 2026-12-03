<?php

namespace App\Http\Requests\Organizer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('organizer')->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'event_type_id' => ['required', 'exists:event_types,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['exists:education_levels,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'fee_type' => ['required', 'in:gratis,berbayar'],
            'registration_fee' => ['nullable', 'required_if:fee_type,berbayar', 'numeric', 'min:0'],
            'total_prize' => ['nullable', 'string', 'max:255'],
            'deadline' => ['required', 'date', 'after:now'],
            'registration_link' => ['required', 'url', 'max:500'],
            'guidebook_link' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string', 'min:20'],
            'requirements' => ['required', 'string', 'min:10'],
            'contact' => ['required', 'string', 'max:150'],
            'poster' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'action_type' => ['required', 'in:draft,submit'],

            // Timeline dinamis
            'timelines' => ['nullable', 'array'],
            'timelines.*.title' => ['required_with:timelines.*.start_date', 'nullable', 'string', 'max:150'],
            'timelines.*.description' => ['nullable', 'string', 'max:500'],
            'timelines.*.start_date' => ['required_with:timelines.*.title', 'nullable', 'date'],
            'timelines.*.end_date' => ['nullable', 'date', 'after_or_equal:timelines.*.start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul kegiatan wajib diisi.',
            'event_type_id.required' => 'Jenis kegiatan wajib dipilih.',
            'category_id.required' => 'Kategori topik wajib dipilih.',
            'education_levels.required' => 'Pilih minimal satu jenjang peserta.',
            'registration_fee.required_if' => 'Nominal biaya wajib diisi untuk kegiatan berbayar.',
            'deadline.after' => 'Deadline pendaftaran harus lebih dari waktu saat ini.',
            'registration_link.url' => 'Tautan pendaftaran harus berupa URL valid (diawali https://).',
            'guidebook_link.url' => 'Tautan guidebook harus berupa URL valid (diawali https://).',
            'poster.required' => 'Poster kegiatan wajib diunggah.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}