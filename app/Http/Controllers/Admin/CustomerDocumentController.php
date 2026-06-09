<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerDocument;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Branch;
use App\Http\Requests\Admin\StoreCustomerDocumentRequest;
use App\Http\Requests\Admin\RejectCustomerDocumentRequest;

class CustomerDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = CustomerDocument::with(['customer', 'booking', 'uploader', 'branch'])
            ->forUserBranch($user);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        if ($request->has('status')) {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', CustomerDocument::STATUS_PENDING);
        }

        if ($user->isAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $documents = $query->latest()->paginate(15);
        $branches = $user->isAdmin() ? Branch::all() : collect();

        return view('admin.documents.index', compact('documents', 'branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::forUserBranch(auth()->user())->get();
        $bookings = Booking::forUserBranch(auth()->user())->with('customer')->get();
        
        return view('admin.documents.create', compact('customers', 'bookings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerDocumentRequest $request)
    {
        $file = $request->file('file');
        $customer = Customer::findOrFail($request->customer_id);
        
        // Store file
        $path = $file->store("customer-documents/{$customer->id}", 'public');
        
        $document = CustomerDocument::create([
            'branch_id' => $customer->branch_id,
            'customer_id' => $customer->id,
            'booking_id' => $request->booking_id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'status' => CustomerDocument::STATUS_PENDING,
            'uploaded_by' => auth()->id(),
        ]);

        $admins = \App\Models\User::where('role', 'Admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\AdminAlertNotification(
            'New Document Uploaded',
            "{$customer->first_name} {$customer->last_name} uploaded a new {$request->document_type}.",
            'document',
            $customer->branch_id,
            $document->id,
            route('documents.show', $document)
        ));

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerDocument $document)
    {
        \App\Support\Access\BranchAccess::enforce($document->branch_id);
        
        return view('admin.documents.show', compact('document'));
    }

    public function verify(CustomerDocument $document)
    {
        \App\Support\Access\BranchAccess::enforce($document->branch_id);

        if ($document->status === CustomerDocument::STATUS_VERIFIED) {
            return back()->with('error', 'Document is already verified.');
        }

        $originalStatus = $document->status;

        $document->update([
            'status' => CustomerDocument::STATUS_VERIFIED,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        app(\App\Services\AuditLogService::class)->log(
            $document,
            'customer_document.status_updated',
            'Document verified',
            ['status' => $originalStatus],
            ['status' => CustomerDocument::STATUS_VERIFIED]
        );

        return back()->with('success', 'Document verified successfully.');
    }

    public function reject(RejectCustomerDocumentRequest $request, CustomerDocument $document)
    {
        if ($document->status === CustomerDocument::STATUS_REJECTED) {
            return back()->with('error', 'Document is already rejected.');
        }

        $originalStatus = $document->status;

        $document->update([
            'status' => CustomerDocument::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'verified_by' => auth()->id(),
            'verified_at' => null,
        ]);

        app(\App\Services\AuditLogService::class)->log(
            $document,
            'customer_document.status_updated',
            'Document rejected',
            ['status' => $originalStatus],
            ['status' => CustomerDocument::STATUS_REJECTED]
        );

        return back()->with('success', 'Document rejected.');
    }
}
