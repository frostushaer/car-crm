<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Http\Requests\Admin\StoreVehicleRequest;
use App\Http\Requests\Admin\UpdateVehicleRequest;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('branch')
            ->forUserBranch(auth()->user())
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('registration_number', 'like', "%{$search}%")
                      ->orWhere('make', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when(request('branch_id'), function ($query, $branchId) {
                $query->where('branch_id', $branchId);
            })
            ->when(request('category'), function ($query, $category) {
                $query->where('category', $category);
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        $categories = Vehicle::getCategories();
        $statuses = Vehicle::getStatuses();

        return view('admin.vehicles.index', compact('vehicles', 'branches', 'categories', 'statuses'));
    }

    public function create()
    {
        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        $categories = Vehicle::getCategories();
        $statuses = Vehicle::getStatuses();

        return view('admin.vehicles.create', compact('branches', 'categories', 'statuses'));
    }

    public function store(StoreVehicleRequest $request)
    {
        $data = $request->validated();
        $data = \App\Support\Access\BranchAccess::sanitizeInput($data);

        $data['created_by'] = auth()->id();

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        \App\Support\Access\BranchAccess::enforce($vehicle->branch_id);

        $vehicle->load(['branch', 'creator', 'updater']);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        \App\Support\Access\BranchAccess::enforce($vehicle->branch_id);

        $branches = [];
        if (auth()->user()->role === 'Admin') {
            $branches = Branch::where('is_active', true)->get();
        }

        $categories = Vehicle::getCategories();
        $statuses = Vehicle::getStatuses();

        return view('admin.vehicles.edit', compact('vehicle', 'branches', 'categories', 'statuses'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        \App\Support\Access\BranchAccess::enforce($vehicle->branch_id);

        $data = $request->validated();
        $data = \App\Support\Access\BranchAccess::sanitizeInput($data);

        // Handle image upload
        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }
}
