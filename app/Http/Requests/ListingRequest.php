<?php

namespace App\Http\Requests;

use App\Enums\Allergen;
use App\Enums\Diet;
use App\Enums\FoodCategory;
use App\Services\DemoService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ListingRequest extends FormRequest
{
    public function rules(): array
    {
        $times = $this->timesLocked() ? [] : [
            'pickup_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'from_time' => ['required', 'date_format:H:i'],
            'until_time' => ['required', 'date_format:H:i'],
        ];

        return [
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'category' => ['required', Rule::enum(FoodCategory::class)],
            'diets' => ['array'],
            'diets.*' => [Rule::enum(Diet::class)],
            'allergens' => ['array'],
            'allergens.*' => [Rule::enum(Allergen::class)],
            'portions' => ['required', 'integer', 'min:1', 'max:500'],
            'max_per_person' => ['required', 'integer', 'min:1', 'lte:portions'],
            'instructions' => ['nullable', 'string', 'max:300'],
            'photo' => DemoService::enabled() ? ['prohibited'] : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
            ...$times,
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->timesLocked() || $validator->errors()->hasAny('pickup_date', 'from_time', 'until_time')) {
                return;
            }

            [$from, $until] = $this->window();

            if ($until->isPast()) {
                $validator->errors()->add('until_time', __('messages.window_past'));
            } elseif ($from->diffInMinutes($until) > 12 * 60) {
                $validator->errors()->add('until_time', __('messages.window_long'));
            }
        }];
    }

    /** The listing's own columns, ready to save. */
    public function details(): array
    {
        $data = $this->safe()->only(['title', 'description', 'category', 'portions', 'max_per_person', 'instructions']);
        $data['diets'] = $this->validated('diets', []);
        $data['allergens'] = $this->validated('allergens', []);

        if (! $this->timesLocked()) {
            [$data['pickup_from'], $data['pickup_until']] = $this->window();
        }

        return $data;
    }

    /** People planned around these times, so they are fixed once reserved. */
    private function timesLocked(): bool
    {
        return (bool) $this->route('listing')?->portionsTaken();
    }

    /**
     * An end time at or before the start means after midnight.
     *
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function window(): array
    {
        $at = fn (string $field) => CarbonImmutable::createFromFormat('!Y-m-d H:i', $this->input('pickup_date').' '.$this->input($field));
        [$from, $until] = [$at('from_time'), $at('until_time')];

        return [$from, $until->lte($from) ? $until->addDay() : $until];
    }
}
