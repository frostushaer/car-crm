<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agreement;
use App\Models\Booking;
use App\Models\Branch;
use App\Http\Requests\Admin\StoreAgreementRequest;
use App\Http\Requests\Admin\ReviewAgreementRequest;

class AgreementController extends Controller
{
    public function index(Request $request)
    {
        $query = Agreement::with(['booking.customer', 'branch', 'approver', 'creator'])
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

        if ($request->has('status')) {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', Agreement::STATUS_PENDING);
        }

        if (auth()->user()->role === 'Admin' && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $agreements = $query->latest()->paginate(15);
        $branches = auth()->user()->role === 'Admin' ? Branch::all() : collect();

        return view('admin.agreements.index', compact('agreements', 'branches'));
    }

    public function create()
    {
        $bookings = Booking::forUserBranch(auth()->user())
            ->whereDoesntHave('agreement')
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->with('customer')
            ->get();
            
        return view('admin.agreements.create', compact('bookings'));
    }

    public function store(StoreAgreementRequest $request)
    {
        $booking = Booking::findOrFail($request->booking_id);
        
        $agreement = Agreement::create([
            'branch_id' => $booking->branch_id,
            'booking_id' => $booking->id,
            'status' => Agreement::STATUS_PENDING,
            'notes' => $request->notes,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('agreements.show', $agreement)->with('success', 'Agreement created successfully.');
    }

    public function show(Agreement $agreement)
    {
        if (auth()->user()->role !== 'Admin' && $agreement->branch_id !== auth()->user()->branch_id) {
            abort(403);
        }
        
        $hasVerifiedDocs = \App\Models\CustomerDocument::where('customer_id', $agreement->booking->customer_id)
            ->where('status', \App\Models\CustomerDocument::STATUS_VERIFIED)
            ->exists();

        return view('admin.agreements.show', compact('agreement', 'hasVerifiedDocs'));
    }

    public function approve(ReviewAgreementRequest $request, Agreement $agreement)
    {
        if ($agreement->status === Agreement::STATUS_APPROVED) {
            return back()->with('error', 'Agreement is already approved.');
        }

        $hasVerifiedDocs = \App\Models\CustomerDocument::where('customer_id', $agreement->booking->customer_id)
            ->where('status', \App\Models\CustomerDocument::STATUS_VERIFIED)
            ->exists();
            
        if (!$hasVerifiedDocs) {
            return back()->with('error', 'Cannot approve agreement: Customer has no verified documents.');
        }

        $agreement->update([
            'status' => Agreement::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Agreement approved successfully.');
    }

    public function reject(ReviewAgreementRequest $request, Agreement $agreement)
    {
        if ($agreement->status === Agreement::STATUS_REJECTED) {
            return back()->with('error', 'Agreement is already rejected.');
        }

        $agreement->update([
            'status' => Agreement::STATUS_REJECTED,
            'updated_by' => auth()->id(),
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return back()->with('success', 'Agreement rejected.');
    }
}
