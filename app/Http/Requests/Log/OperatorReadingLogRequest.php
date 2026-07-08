<?php

namespace App\Http\Requests\Log;

use Illuminate\Foundation\Http\FormRequest;

class OperatorReadingLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'loading_order_id' => 'nullable|uuid',
            'operator_id' => 'nullable|uuid',
            'status' => 'nullable|string|in:success,error',
            'scanned_code' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1',
        ];
    }
}
