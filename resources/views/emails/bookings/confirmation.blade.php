<x-mail::message>
# Booking Confirmed

Hi {{ $booking->customer->first_name }},

Your car rental booking has been **Confirmed**.

**Booking Details:**
- **Booking ID:** #{{ $booking->id }}
- **Branch:** {{ $booking->branch->name }}
- **Pickup:** {{ $booking->pickup_date->format('F j, Y g:i A') }}
- **Return:** {{ $booking->return_date->format('F j, Y g:i A') }}
- **Vehicle:** {{ $booking->vehicle ? $booking->vehicle->registration_number . ' (' . $booking->vehicle->category . ')' : 'To be assigned' }}

<x-mail::panel>
Please ensure you bring your driver's license to the branch upon pickup. If you haven't uploaded your documents yet, please contact our branch.
</x-mail::panel>

We look forward to serving you!

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
