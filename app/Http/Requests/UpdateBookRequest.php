<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'isbn' => [
                'required',
                'string',
                'unique:books,isbn,' . $this->route('book'),
            ],
            'published_date' => ['required', 'date', 'date_format:Y-m-d', 'before_or_equal:today'],
            'author_id' => ['required', 'exists:authors,id'],
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Book title is required',
            'isbn.required' => 'ISBN is required',
            'isbn.unique' => 'This ISBN already exists',
            'published_date.required' => 'Published date is required',
            'published_date.before_or_equal' => 'Published date cannot be in the future',
            'author_id.required' => 'Author ID is required',
            'author_id.exists' => 'The selected author does not exist',
        ];
    }
}
