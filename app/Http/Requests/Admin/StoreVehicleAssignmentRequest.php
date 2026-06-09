<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use App\Models\CustomerDocument;
use App\Models\Agreement;

class StoreVehicleAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'exists:bookings,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->booking_id || !$this->vehicle_id) return;

            $booking = Booking::find($this->booking_id);
            $vehicle = Vehicle::find($this->vehicle_id);
            $user = $this->user();

            if (!$booking || !$vehicle) return;

            // 1. Branch scoping
            if ($user->role !== 'Admin') {
                if ($booking->branch_id !== $user->branch_id) {
                    $validator->errors()->add('booking_id', 'You do not have permission to assign to this booking.');
                }
                if ($vehicle->branch_id !== $user->branch_id) {
                    $validator->errors()->add('vehicle_id', 'You do not have permission to assign this vehicle.');
                }
            }

            // 2. Booking must have Approved agreement
            $hasApprovedAgreement = $booking->agreement && $booking->agreement->status === Agreement::STATUS_APPROVED;
            if (!$hasApprovedAgreement) {
                $validator->errors()->add('booking_id', 'Booking does not have an Approved agreement.');
            }

            // 3. Customer must have Verified documents
            $hasVerifiedDocs = CustomerDocument::where('customer_id', $booking->customer_id)
                ->where('status', CustomerDocument::STATUS_VERIFIED)
                ->exists();
            if (!$hasVerifiedDocs) {
                $validator->errors()->add('booking_id', 'Customer does not have verified documents.');
            }

            // 4. Booking already has an active assignment? (Safer first pass: single assignment)
            $hasActiveAssignment = VehicleAssignment::where('booking_id', $booking->id)->active()->exists();
            if ($hasActiveAssignment) {
                $validator->errors()->add('booking_id', 'Booking already has an active vehicle assignment. Reassignment is not supported in this step.');
            }

            // 5. Overlap check for Vehicle
            $hasOverlap = VehicleAssignment::where('vehicle_id', $vehicle->id)
                ->active()
                ->whereHas('booking', function ($q) use ($booking) {
                    // Check if this assignment's booking dates overlap with our target booking dates
                    $q->where(function ($query) use ($booking) {
                        $query->whereBetween('start_time', [$booking->start_time, $booking->end_time])
                              ->orWhereBetween('end_time', [$booking->start_time, $booking->end_time])
                              ->orWhere(function ($q2) use ($booking) {
                                  $q2->where('start_time', '<=', $booking->start_time)
                                     ->where('end_time', '>=', $booking->end_time);
                              });
                    });
                })
                ->exists();

            if ($hasOverlap) {
                $validator->errors()->add('vehicle_id', 'Vehicle has an overlapping active assignment for these dates.');
            }
        });
    }
}
