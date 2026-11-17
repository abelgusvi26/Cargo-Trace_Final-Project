<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->canManageExceptions();
    }

    public function rules(): array
    {
        $types = array_keys(config('cargotrace.exception_types', []));
        $severities = config('cargotrace.exception_severities', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL']);

        return [
            'exception_type' => ['required', 'string', 'in:' . implode(',', $types)],
            'severity' => ['required', 'string', 'in:' . implode(',', $severities)],
            'description' => ['required', 'string', 'max:1000'],
            'detected_at' => ['nullable', 'date'],
        ];
    }
}
