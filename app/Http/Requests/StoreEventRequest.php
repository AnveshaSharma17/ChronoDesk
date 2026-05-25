<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after_or_equal:start_datetime',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_all_day' => 'nullable|boolean',
            'location' => 'nullable|string|max:255',
            'recurrence' => 'nullable|string|in:none,daily,weekly,monthly',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'reminders' => 'nullable|array',
            'reminders.*.remind_at' => 'required_with:reminders|date',
            'reminders.*.method' => 'required_with:reminders|in:email,in_app',
        ];
    }
}
