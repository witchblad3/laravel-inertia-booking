<?php

namespace App\Http\Requests\Services;

use Illuminate\Foundation\Http\FormRequest;

class ShowServiceAvailabilityRequest extends FormRequest
{
    private const SERVICE_ID = 'service_id';
    private const WEEK_START = 'week_start';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::SERVICE_ID => [
                'required',
                'integer',
                'exists:services,id'
            ],
            self::WEEK_START => [
                'nullable',
                'date_format:Y-m-d'
            ],
        ];
    }

    public function getServiceId(): int
    {
        return (int) $this->input(self::SERVICE_ID);
    }

    public function getWeekStart(): ?string
    {
        return $this->input(self::WEEK_START);
    }
}
