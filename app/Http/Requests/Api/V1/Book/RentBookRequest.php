<?php

namespace App\Http\Requests\Api\v1\Book;

use Illuminate\Foundation\Http\FormRequest;

class RentBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    public function rules(): array
    {
        return [
            'book_id' => ['required', 'exists:books,id'],
            'days' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_id.required' => __('rent.book_id_required'),
            'book_id.exists' => __('rent.book_not_found'),
            'days.required' => __('rent.days_required'),
            'days.integer' => __('rent.days_must_be_integer'),
            'days.min' => __('rent.days_min_1'),
        ];
    }
}
