<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Http\Requests\Admin\StoreBookingRequest;
use App\Http\Requests\Admin\UpdateBookingRequest;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['customer', 'vehicle', 'branch'])
            ->forUserBranch(auth()->user())
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('customer', function ($cq) use ($search) {
                        $cq->where('first_name', 'like', "%{$search}%")
                           ->orWhere('last_name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicle', function ($vq) use ($search) {
                        $vq->where('registration_number', 'like', "%{$search}%")
                           ->orWhere('make', 'like', "%{$search}%")
                           ->orWhere('model', 'like', "%{$search}%");
                    })
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->when(request('branch_id'), function ($query, $branchId) {
                $query->where('branch_id', $branchId);
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('date_from'), function ($query, $dateFrom) {
                $query->where('pickup_date', '>=', Carbon::parse($dateFrom)->startOfDay());
            })
            ->when(request('date_to'), function ($query, $dateTo) {
                $query->where('pickup_date', '<=', Carbon::parse($dateTo)->endOfDay());
            })
            ->orderBy('pickup_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }
        $statuses = Booking::getStatuses();

        return view('admin.bookings.index', compact('bookings', 'branches', 'statuses'));
    }

    public function create()
    {
        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        $customers = Customer::forUserBranch(auth()->user())->orderBy('first_name')->get();
        $vehicles = Vehicle::forUserBranch(auth()->user())->orderBy('registration_number')->get();
        $statuses = Booking::getStatuses();

        return view('admin.bookings.create', compact('branches', 'customers', 'vehicles', 'statuses'));
    }

    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();
        $data = \App\Support\Access\BranchAccess::sanitizeInput($data);

        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $booking = Booking::create($data);

        app(\App\Services\AuditLogService::class)->log(
            $booking,
            'booking.created',
            'Booking created via Admin interface'
        );

        $admins = \App\Models\User::where('role', 'Admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\AdminAlertNotification(
            'New Booking Created',
            "Booking #{$booking->id} was created for {$booking->customer->first_name} {$booking->customer->last_name}.",
            'booking',
            $booking->branch_id,
            $booking->id,
            route('bookings.show', $booking)
        ));

        if ($booking->status === Booking::STATUS_CONFIRMED) {
            $this->sendConfirmationEmail($booking);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        \App\Support\Access\BranchAccess::enforce($booking->branch_id);

        $booking->load(['customer', 'vehicle', 'branch', 'creator', 'updater']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        \App\Support\Access\BranchAccess::enforce($booking->branch_id);

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        // For edit, we want to allow keeping the existing customer/vehicle even if they were moved, 
        // but typically we just load the current branch's options.
        $customers = Customer::forUserBranch(auth()->user())->orderBy('first_name')->get();
        $vehicles = Vehicle::forUserBranch(auth()->user())->orderBy('registration_number')->get();
        $statuses = Booking::getStatuses();

        return view('admin.bookings.edit', compact('booking', 'branches', 'customers', 'vehicles', 'statuses'));
    }

    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        \App\Support\Access\BranchAccess::enforce($booking->branch_id);

        $data = $request->validated();
        $data = \App\Support\Access\BranchAccess::sanitizeInput($data);

        $data['updated_by'] = auth()->id();

        $originalStatus = $booking->status;

        $booking->update($data);

        if ($originalStatus !== $booking->status) {
            app(\App\Services\AuditLogService::class)->log(
                $booking,
                'booking.status_updated',
                "Status changed from {$originalStatus} to {$booking->status}",
                ['status' => $originalStatus],
                ['status' => $booking->status]
            );
        }

        if ($originalStatus !== Booking::STATUS_CONFIRMED && $booking->status === Booking::STATUS_CONFIRMED) {
            $this->sendConfirmationEmail($booking);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    protected function sendConfirmationEmail(Booking $booking)
    {
        if ($booking->customer && $booking->customer->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($booking->customer->email)
                    ->send(new \App\Mail\BookingConfirmationMail($booking));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send booking confirmation email: ' . $e->getMessage());
            }
        }
    }
}
