<?php

declare(strict_types=1);

namespace App\Http\Requests\Property;

use Illuminate\Foundation\Http\FormRequest;

class CreatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'category' => ['required', 'string', 'in:hotel,motel,guesthouse,apartment,house,private_room,other'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
            'country_code' => ['nullable', 'string', 'size:2'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_email' => ['nullable', 'email:rfc', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:32'],
            'house_rules' => ['nullable', 'string', 'max:2000'],
            'check_in_info' => ['nullable', 'string', 'max:500'],
            'check_out_info' => ['nullable', 'string', 'max:500'],
            'cancellation_policy' => ['nullable', 'string', 'in:flexible,moderate,strict'],
            'min_stay_nights' => ['nullable', 'integer', 'min:1', 'max:30'],
            'max_stay_nights' => ['nullable', 'integer', 'min:1', 'max:365', 'gte:min_stay_nights'],
            'max_guests_per_unit' => ['nullable', 'integer', 'min:1', 'max:20'],
            'base_price_rwf' => ['required', 'integer', 'min:1000', 'max:50000000'],
        ];
    }
}
