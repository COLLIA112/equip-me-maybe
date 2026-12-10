<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\Equipment;
use Illuminate\Foundation\Http\FormRequest;

class CounterLookupRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $search = $this->query('q');
        if (is_string($search)) {
            $this->merge(['q' => trim($search)]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()->hasRole(Role::LabManager);
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:150'],
            'code' => [
                'bail', $this->isMethod('post') ? 'required' : 'nullable', 'string', 'max:100',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! preg_match(Equipment::QR_CODE_PATTERN, $value) && ! preg_match('/\A#?[0-9]+\z/', $value)) {
                        $fail('Enter an equipment code such as EQ-ABCD1234 or a reservation number.');
                    }
                },
            ],
        ];
    }
}
