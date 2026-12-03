<?php

namespace App\Http\Requests\Organizer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateEventRequest extends FormRequest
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
            'deadline' => ['required', 'date'],
            'registration_link' => ['required', 'url', 'max:500'],
            'guidebook_link' => ['nullable', 'url', 'max:500'],
            'description' => ['required', 'string', 'min:20'],
            'requirements' => ['required', 'string', 'min:10'],
            'contact' => ['required', 'string', 'max:150'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'action_type' => ['required', 'in:draft,submit'],

            'timelines' => ['nullable', 'array'],
            'timelines.*.title' => ['required_with:timelines.*.start_date', 'nullable', 'string', 'max:150'],
            'timelines.*.description' => ['nullable', 'string', 'max:500'],
            'timelines.*.start_date' => ['required_with:timelines.*.title', 'nullable', 'date'],
            'timelines.*.end_date' => ['nullable', 'date', 'after_or_equal:timelines.*.start_date'],
        ];
    }
}