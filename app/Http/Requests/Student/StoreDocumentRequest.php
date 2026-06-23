<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'assignment_id' => ['nullable', 'integer', 'exists:assignments,id'],
            'document' => ['required', 'file', 'mimes:pdf,docx', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
