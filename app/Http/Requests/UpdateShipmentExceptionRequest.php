<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->canManageExceptions();
    }

    public function rules(): array
    {
        $statuses = config('cargotrace.exception_statuses', ['OPEN', 'INVESTIGATING', 'RESOLVED']);
        $severities = config('cargotrace.exception_severities', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL']);

        return [
            'status' => ['required', 'string', 'in:' . implode(',', $statuses)],
            'severity' => ['sometimes', 'string', 'in:' . implode(',', $severities)],
            'description' => ['sometimes', 'string', 'max:1000'],
            'resolution_notes' => ['nullable', 'string', 'max:1000', 'required_if:status,RESOLVED'],
        ];
    }
}
