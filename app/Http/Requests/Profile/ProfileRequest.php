<?php

namespace App\Http\Requests\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'bio'=>['nullable','string','max:255'],
            'location'=>['nullable','string','max:255'],
            'pic'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'website'=>['nullable','string','max:255','url']
        ];
    }
}
