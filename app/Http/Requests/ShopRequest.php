<?php

namespace App\Http\Requests;

use App\Enums\PartnerType;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShopRequest extends FormRequest
{
    public function rules(): array
    {
        return self::shopRules();
    }

    public static function shopRules(): array
    {
        return [
            'shop_name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::enum(PartnerType::class)],
            'area' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'shop_phone' => ['required', 'string', PhoneNumber::RULE],
            'about' => ['nullable', 'string', 'max:300'],
        ];
    }

    /** Form fields to partner columns. */
    public static function columns(array $data): array
    {
        return [
            'name' => $data['shop_name'], 'type' => $data['type'], 'area' => $data['area'],
            'address' => $data['address'], 'phone' => $data['shop_phone'], 'about' => $data['about'] ?? null,
        ];
    }
}
