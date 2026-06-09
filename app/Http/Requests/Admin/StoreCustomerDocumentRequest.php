<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\CustomerDocument;
use App\Models\Customer;
use App\Models\Booking;

class StoreCustomerDocumentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'document_type' => ['required', Rule::in(CustomerDocument::getDocumentTypes())],
            'file' => ['required', 'file', 'mimes:jpeg,png,jpg,pdf', 'max:5120'], // 5MB max
        ];
    }
    
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->customer_id) return;
            
            $customer = Customer::find($this->customer_id);
            $user = $this->user();
            
            if ($customer && $user->role !== 'Admin' && $customer->branch_id !== $user->branch_id) {
                $validator->errors()->add('customer_id', 'You do not have permission to upload documents for this customer.');
            }
            
            if ($this->booking_id) {
                $booking = Booking::find($this->booking_id);
                if ($booking && $booking->customer_id != $this->customer_id) {
                    $validator->errors()->add('booking_id', 'The selected booking does not belong to the selected customer.');
                }
                if ($booking && $user->role !== 'Admin' && $booking->branch_id !== $user->branch_id) {
                    $validator->errors()->add('booking_id', 'You do not have permission to upload documents for this booking.');
                }
            }
        });
    }
}
