<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class ReviewDeletionRequest extends FormRequest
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
        $isRejection = $this->routeIs('admin.deletion-requests.reject');

        return [
            'admin_remarks' => [
                $isRejection ? 'required' : 'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
