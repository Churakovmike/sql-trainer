<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class CheckSolutionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'solution' => ['required', 'string', 'min:5', 'bail', 'max:2048'],
        ];
    }

    public function getSolution(): string
    {
        return $this->input('solution');
    }
}
