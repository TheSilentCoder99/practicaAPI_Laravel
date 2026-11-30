<?php

namespace App\Http\Requests\Academy;

use App\Models\Academy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $academy = $this->route('academy');

        if (! $academy instanceof Academy || ! $this->user()) {
            return false;
        }

        // solo permito actualizar una academia al dueño de la misma
        return $academy->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        $academy = $this->route('academy');
        $academyId = $academy instanceof Academy ? $academy->id : $academy;

        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required','nullable', 'string', 'max:2000'],
            'address' => ['string', 'max:255'],
            'phone' => ['string', 'max:20'],
            'email' => [
                'string',
                'email',
                'max:255',
                Rule::unique('academies', 'email')->ignore($academyId),
            ],
        ];
    }
}