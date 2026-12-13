<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePoliticalPartyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', 'unique:political_parties,name'],
            'abbreviation' => ['nullable', 'string', 'max:30', 'unique:political_parties,abbreviation'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
