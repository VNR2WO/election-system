<?php

namespace App\Http\Requests\Admin;

use App\Enums\PositionLevel;
use App\Models\Position;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePositionRequest extends FormRequest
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
        /** @var Position|null $position */
        $position = $this->route('position');

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('positions', 'name')->ignore($position?->id)],
            'level' => ['required', Rule::enum(PositionLevel::class)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
