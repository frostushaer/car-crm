<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Branch;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('branch')
            ->forUserBranch(auth()->user())
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('mobile_number', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('driving_licence_number', 'like', "%{$search}%");
                });
            })
            ->when(request('branch_id'), function ($query, $branchId) {
                $query->where('branch_id', $branchId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        return view('admin.customers.index', compact('customers', 'branches'));
    }

    public function create()
    {
        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }
        return view('admin.customers.create', compact('branches'));
    }

    public function store(StoreCustomerRequest $request)
    {
        $data = $request->validated();
        
        if (auth()->user()->role !== 'Admin') {
            $data['branch_id'] = auth()->user()->branch_id;
        }

        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        // Enforce branch visibility
        if (auth()->user()->role !== 'Admin' && $customer->branch_id !== auth()->user()->branch_id) {
            abort(403);
        }

        $customer->load(['branch', 'creator', 'updater']);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        // Enforce branch visibility
        if (auth()->user()->role !== 'Admin' && $customer->branch_id !== auth()->user()->branch_id) {
            abort(403);
        }

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }
        
        return view('admin.customers.edit', compact('customer', 'branches'));
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        // Enforce branch visibility
        if (auth()->user()->role !== 'Admin' && $customer->branch_id !== auth()->user()->branch_id) {
            abort(403);
        }

        $data = $request->validated();
        
        if (auth()->user()->role !== 'Admin') {
            unset($data['branch_id']); // Cannot change branch unless Admin
        }

        $data['updated_by'] = auth()->id();

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }
}
