<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    private const VARIANT_ID = 'service_variant_id';
    private const DATE = 'date';
    private const TIME = 'time';
    private const NAME = 'customer_name';
    private const PHONE = 'customer_phone';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            self::VARIANT_ID => [
                'required',
                'integer',
                'exists:service_variants,id'
            ],
            self::DATE => [
                'required',
                'date_format:Y-m-d'
            ],
            self::TIME => [
                'required',
                'date_format:H:i'
            ],
            self::NAME => [
                'required',
                'string',
                'max:100'
            ],
            self::PHONE => [
                'required',
                'string',
                'max:50'
            ],
        ];
    }

    public function getServiceVariantId(): int
    {
        return $this->input(self::VARIANT_ID);
    }

    public function getDate(): string
    {
        return $this->input(self::DATE);
    }

    public function getTime(): string
    {
        return $this->input(self::TIME);
    }

    public function getCustomerName(): string
    {
        return $this->input(self::NAME);
    }

    public function getCustomerPhone(): string
    {
        return $this->input(self::PHONE);
    }
}
