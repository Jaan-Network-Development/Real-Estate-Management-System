<?php

namespace App\Http\Requests;

use App\Support\Tenancy;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:house,land,apartment,commercial,condominium,villa'],
            'listing_type' => ['sometimes', 'required', 'in:sale,rent'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'owner_phone' => ['nullable', 'string', 'max:50'],
            'owner_address' => ['nullable', 'string', 'max:500'],
            'map_url' => ['nullable', 'url:https', 'max:500'],
            'location_id' => ['nullable', Rule::exists('locations', 'id')->where('agency_id', Tenancy::id())],
            'size_value' => ['required', 'numeric', 'min:0'],
            'size_unit' => ['required', 'in:perches,sqft'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(\App\Models\Property::STATUSES))],
            'rental_price' => ['nullable', 'numeric', 'min:0'],
            'negotiable' => ['boolean'],
            'address' => ['nullable', 'string', 'max:500'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'agent_id' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'listed_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'categories' => ['nullable', 'array'],
            'categories.*' => [Rule::exists('categories', 'id')->where('agency_id', Tenancy::id())],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => [Rule::exists('amenities', 'id')->where('agency_id', Tenancy::id())],
        ];

        // Someone who may not see the owner may neither overwrite it nor reassign the property to gain access.
        if (! $this->route('property')->ownerVisibleTo($this->user())) {
            foreach (['owner_name', 'owner_phone', 'owner_address', 'agent_id'] as $field) {
                $rules[$field] = ['exclude'];
            }
        }

        return $rules;
    }
}
