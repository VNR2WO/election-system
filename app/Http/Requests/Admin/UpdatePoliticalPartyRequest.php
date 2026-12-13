<?php

namespace App\Http\Requests\Admin;

use App\Models\PoliticalParty;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePoliticalPartyRequest extends FormRequest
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
        /** @var PoliticalParty|null $party */
        $party = $this->route('political_party');

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('political_parties', 'name')->ignore($party?->id)],
            'abbreviation' => ['nullable', 'string', 'max:30', Rule::unique('political_parties', 'abbreviation')->ignore($party?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
