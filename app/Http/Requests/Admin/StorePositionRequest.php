<?php

namespace App\Http\Requests\Admin;

use App\Enums\PositionLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', 'unique:positions,name'],
            'level' => ['required', Rule::enum(PositionLevel::class)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
