<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Vehicle;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number',
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'category' => ['required', 'string', Rule::in(Vehicle::getCategories())],
            'transmission' => 'nullable|string|max:100',
            'fuel_type' => 'nullable|string|max:100',
            'seats' => 'nullable|integer|min:1|max:100',
            'color' => 'nullable|string|max:100',
            'status' => ['required', 'string', Rule::in(Vehicle::getStatuses())],
            'notes' => 'nullable|string',
        ];

        if (auth()->user()->isAdmin()) {
            $rules['branch_id'] = 'required|exists:branches,id';
        }

        return $rules;
    }
}
