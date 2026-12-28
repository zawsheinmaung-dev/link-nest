<?php

namespace App\Http\Requests\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExperienceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return $this->isMethod('POST') ? $this->store() : $this->update();
    }

    public function store()
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date', 'before_or_equal:today', Rule::unique('experiences', 'company_name')->where('start_date', $this->start_date)],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:255']
        ];
    }

    public function update()
    {
        $expId = $this->route('experience');
        return [
            'company_name' => ['required', 'string', 'max:255', Rule::unique('experiences', 'company_name')->where('start_date', $this->start_date)->ignore($expId)],
            'start_date' => ['required', 'date', 'before_or_equal:today',],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:255']
        ];
    }
}
