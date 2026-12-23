<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class ExportDataRequest extends ExportDateRangeRequest
{
    /** @var list<int> */
    public const VALID_INTERVALS = [1, 5, 15, 60];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'interval' => ['required', 'integer', Rule::in(self::VALID_INTERVALS)],
        ];
    }
}
