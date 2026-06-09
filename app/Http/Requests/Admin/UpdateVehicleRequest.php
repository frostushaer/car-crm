<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends StoreVehicleRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['registration_number'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('vehicles', 'registration_number')->ignore($this->route('vehicle'))
        ];

        return $rules;
    }
}
