<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'pickup_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:pickup_date',
            'pickup_location' => 'nullable|string|max:255',
            'return_location' => 'nullable|string|max:255',
            'status' => ['required', 'string', Rule::in(Booking::getStatuses())],
            'notes' => 'nullable|string',
        ];

        if (auth()->user()->isAdmin()) {
            $rules['branch_id'] = 'required|exists:branches,id';
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateBranchOwnership($validator);
            $this->validateDateOverlap($validator);
        });
    }

    protected function validateBranchOwnership($validator)
    {
        if (!auth()->user()->isAdmin()) {
            $customer = Customer::find($this->customer_id);
            $vehicle = Vehicle::find($this->vehicle_id);
            
            if ($customer && $customer->branch_id !== auth()->user()->branch_id) {
                $validator->errors()->add('customer_id', 'You can only select customers from your branch.');
            }
            if ($vehicle && $vehicle->branch_id !== auth()->user()->branch_id) {
                $validator->errors()->add('vehicle_id', 'You can only select vehicles from your branch.');
            }
        }
    }

    protected function validateDateOverlap($validator, $ignoreBookingId = null)
    {
        if (!$validator->errors()->has('pickup_date') && !$validator->errors()->has('return_date') && $this->vehicle_id) {
            $blockingStatuses = [
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_ACTIVE,
            ];

            $overlapQuery = Booking::where('vehicle_id', $this->vehicle_id)
                ->whereIn('status', $blockingStatuses)
                ->where(function ($query) {
                    $query->where('pickup_date', '<=', $this->return_date)
                          ->where('return_date', '>=', $this->pickup_date);
                });

            if ($ignoreBookingId) {
                $overlapQuery->where('id', '!=', $ignoreBookingId);
            }

            if ($overlapQuery->exists()) {
                $validator->errors()->add('pickup_date', 'The selected vehicle is already booked for these dates.');
                $validator->errors()->add('return_date', 'The selected vehicle is already booked for these dates.');
            }
        }
    }
}
