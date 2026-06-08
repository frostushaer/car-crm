<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Auth handled by route middleware
    }

    public function rules(): array
    {
        // Branch validation: allow explicit branch ID or fall back to user's branch
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'driving_licence_number' => 'required|string|max:50',
            'driving_licence_country' => 'nullable|string|max:100',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postcode' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ];

        // Only admins can freely pick a branch; others must stick to their branch or null initially if allowed.
        if (auth()->user()->role === 'Admin') {
            $rules['branch_id'] = 'nullable|exists:branches,id';
        }

        return $rules;
    }
}
