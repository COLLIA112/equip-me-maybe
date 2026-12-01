<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;

class CounterLookupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(Role::LabManager);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('code'))) {
            $this->merge(['code' => strtoupper(trim($this->input('code')))]);
        }
    }

    public function rules(): array
    {
        return ['code' => [$this->isMethod('post') ? 'required' : 'nullable', 'string', 'max:100', 'regex:/^(?:EQ-[A-Za-z0-9-]+|#?[0-9]+)$/']];
    }
}
