<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Booking;

class StoreAgreementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'exists:bookings,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->booking_id) return;

            $booking = Booking::find($this->booking_id);
            $user = $this->user();

            if ($booking && $user->role !== 'Admin' && $booking->branch_id !== $user->branch_id) {
                $validator->errors()->add('booking_id', 'You do not have permission to create an agreement for this booking.');
            }

            if ($booking && $booking->agreement) {
                $validator->errors()->add('booking_id', 'This booking already has an agreement.');
            }
        });
    }
}
