<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:branches,name,' . $this->branch->id,
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}
