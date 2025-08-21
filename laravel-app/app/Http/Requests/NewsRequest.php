<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->is_admin ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'        => ['required','string','max:150'],
            'image'        => ['nullable','image','max:2048'],
            'content'      => ['required','string'],
            'published_at' => ['nullable','date'],
            'tags'         => ['nullable','array'],
        'tags.*'       => ['integer','exists:tags,id'],
        ];
    }
}
