<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VehicleAssignment;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\Agreement;
use App\Models\CustomerDocument;
use App\Http\Requests\Admin\StoreVehicleAssignmentRequest;
use Illuminate\Support\Facades\DB;

class VehicleAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = VehicleAssignment::with(['booking.customer', 'vehicle', 'branch', 'assigner'])
            ->forUserBranch(auth()->user());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('booking.customer', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('booking_id')) {
            $query->where('booking_id', $request->booking_id);
        }

        if ($request->filled('registration_number')) {
            $reg = $request->registration_number;
            $query->whereHas('vehicle', function ($q) use ($reg) {
                $q->where('registration_number', 'like', "%{$reg}%");
            });
        }

        if (auth()->user()->role === 'Admin' && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $assignments = $query->latest()->paginate(15);
        $branches = auth()->user()->role === 'Admin' ? Branch::all() : collect();

        return view('admin.assignments.index', compact('assignments', 'branches'));
    }

    public function create()
    {
        // Eligible bookings: belongs to branch, has Approved agreement, no active assignment
        $bookings = Booking::forUserBranch(auth()->user())
            ->whereHas('agreement', function ($q) {
                $q->where('status', Agreement::STATUS_APPROVED);
            })
            ->whereDoesntHave('vehicleAssignments', function ($q) {
                $q->whereNull('unassigned_at');
            })
            ->with(['customer', 'agreement'])
            ->get();
            
        // Filter to bookings where customer has verified docs
        $bookings = $bookings->filter(function ($booking) {
            return CustomerDocument::where('customer_id', $booking->customer_id)
                ->where('status', CustomerDocument::STATUS_VERIFIED)
                ->exists();
        });

        // Vehicles: belongs to branch
        $vehicles = Vehicle::forUserBranch(auth()->user())->get();

        return view('admin.assignments.create', compact('bookings', 'vehicles'));
    }

    public function store(StoreVehicleAssignmentRequest $request)
    {
        $booking = Booking::findOrFail($request->booking_id);
        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        DB::transaction(function () use ($booking, $vehicle, $request) {
            VehicleAssignment::create([
                'branch_id' => $booking->branch_id,
                'booking_id' => $booking->id,
                'vehicle_id' => $vehicle->id,
                'assigned_by' => auth()->id(),
                'assigned_at' => now(),
                'notes' => $request->notes,
            ]);

            $booking->update([
                'vehicle_id' => $vehicle->id
            ]);
        });

        return redirect()->route('assignments.index')->with('success', 'Vehicle assigned successfully.');
    }

    public function show(VehicleAssignment $assignment)
    {
        if (auth()->user()->role !== 'Admin' && $assignment->branch_id !== auth()->user()->branch_id) {
            abort(403);
        }

        $assignment->load(['booking.customer', 'vehicle', 'branch', 'assigner']);

        return view('admin.assignments.show', compact('assignment'));
    }
}
