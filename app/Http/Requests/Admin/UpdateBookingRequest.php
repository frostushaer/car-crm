<?php

namespace App\Http\Requests\Admin;

class UpdateBookingRequest extends StoreBookingRequest
{
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateBranchOwnership($validator);
            $this->validateDateOverlap($validator, $this->route('booking')->id ?? null);
        });
    }
}
