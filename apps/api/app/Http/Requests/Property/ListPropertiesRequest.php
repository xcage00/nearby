<?php

declare(strict_types=1);

namespace App\Http\Requests\Property;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListPropertiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'in:hotel,motel,guesthouse,apartment,house,private_room,other'],
            'min_price_rwf' => ['nullable', 'integer', 'min:0'],
            'max_price_rwf' => [
                'nullable',
                'integer',
                'min:0',
                Rule::when(
                    filled($this->input('min_price_rwf')),
                    ['gte:min_price_rwf']
                ),
            ],
            'sort' => ['nullable', 'string', 'in:price_asc,price_desc,newest,relevance'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }
}
