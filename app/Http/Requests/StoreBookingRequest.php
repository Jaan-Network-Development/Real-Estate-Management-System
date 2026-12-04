<?php

namespace App\Http\Requests;

use App\Support\Tenancy;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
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
        return [
            'customer_id' => ['nullable', Rule::exists('customers', 'id')->where('agency_id', Tenancy::id()), 'required_without:new_customer_name'],
            'new_customer_name' => ['nullable', 'string', 'max:255', 'required_without:customer_id'],
            'new_customer_phone' => ['nullable', 'string', 'max:255', 'required_with:new_customer_name'],
            'new_customer_email' => ['nullable', 'email', 'max:255'],
            'property_id' => ['required', Rule::exists('properties', 'id')->where('agency_id', Tenancy::id())],
            'agent_id' => ['nullable', Rule::exists('users', 'id')->where('agency_id', Tenancy::id())],
            'scheduled_at' => ['required', 'date'],
            'channel' => ['required', 'in:app,portal,phone'],
            'status' => ['required', 'in:pending,confirmed,completed,cancelled,noshow'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
