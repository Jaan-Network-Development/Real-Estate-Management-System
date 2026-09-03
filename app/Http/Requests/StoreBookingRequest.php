<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
            'customer_id' => ['nullable', 'exists:customers,id', 'required_without:new_customer_name'],
            'new_customer_name' => ['nullable', 'string', 'max:255', 'required_without:customer_id'],
            'new_customer_phone' => ['nullable', 'string', 'max:255', 'required_with:new_customer_name'],
            'new_customer_email' => ['nullable', 'email', 'max:255'],
            'property_id' => ['required', 'exists:properties,id'],
            'agent_id' => ['nullable', 'exists:users,id'],
            'scheduled_at' => ['required', 'date'],
            'channel' => ['required', 'in:app,portal,phone'],
            'status' => ['required', 'in:pending,confirmed,completed,cancelled,noshow'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
