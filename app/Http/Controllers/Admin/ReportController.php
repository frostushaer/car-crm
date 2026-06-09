<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Branch;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    private function buildBookingQuery(Request $request)
    {
        $query = Booking::with(['customer', 'branch', 'agreement', 'vehicle'])
            ->forUserBranch(auth()->user());

        // Date range
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $query->whereBetween('pickup_date', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (auth()->user()->isAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        return $query;
    }

    public function bookings(Request $request)
    {
        $query = $this->buildBookingQuery($request);
        
        // Clone for KPIs
        $kpiQuery = clone $query;
        $totalBookings = $kpiQuery->count();
        $confirmedCount = (clone $kpiQuery)->where('status', Booking::STATUS_CONFIRMED)->count();
        $cancelledCount = (clone $kpiQuery)->where('status', Booking::STATUS_CANCELLED)->count();
        $assignedCount = (clone $kpiQuery)->whereNotNull('vehicle_id')->count();

        $bookings = $query->latest('pickup_date')->paginate(15);
        $branches = auth()->user()->isAdmin() ? Branch::all() : collect();

        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        return view('admin.reports.bookings', compact(
            'bookings', 'branches', 'startDate', 'endDate',
            'totalBookings', 'confirmedCount', 'cancelledCount', 'assignedCount'
        ));
    }

    public function exportBookings(Request $request)
    {
        $query = $this->buildBookingQuery($request);

        $response = new StreamedResponse(function() use ($query) {
            $handle = fopen('php://output', 'w');
            
            // Headers
            fputcsv($handle, [
                'Booking ID',
                'Customer',
                'Branch',
                'Pickup Date',
                'Return Date',
                'Status',
                'Agreement Status',
                'Assigned Vehicle',
                'Total Price'
            ]);

            // Chunking to keep memory low
            $query->chunk(200, function ($bookings) use ($handle) {
                foreach ($bookings as $booking) {
                    fputcsv($handle, [
                        $booking->id,
                        $booking->customer->first_name . ' ' . $booking->customer->last_name,
                        $booking->branch->name,
                        $booking->pickup_date->format('Y-m-d H:i'),
                        $booking->return_date->format('Y-m-d H:i'),
                        $booking->status,
                        $booking->agreement ? $booking->agreement->status : 'None',
                        $booking->vehicle ? $booking->vehicle->registration_number : 'Unassigned',
                        $booking->total_price ?? '0.00'
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="bookings_report_'.date('Ymd_His').'.csv"',
        ]);

        return $response;
    }

    public function revenue(Request $request)
    {
        $query = $this->buildBookingQuery($request);
        
        // Clone for KPIs
        $kpiQuery = clone $query;
        // Fetching required data for fast aggregation
        $allBookings = $kpiQuery->get(['status', 'total_price']);
        
        $totalRevenue = $allBookings->where('status', '!=', Booking::STATUS_CANCELLED)->sum('total_price');
        $revenueBookingsCount = $allBookings->where('status', '!=', Booking::STATUS_CANCELLED)->count();
        $averageBookingValue = $revenueBookingsCount > 0 ? $totalRevenue / $revenueBookingsCount : 0;
        $cancelledCount = $allBookings->where('status', Booking::STATUS_CANCELLED)->count();

        $bookings = $query->latest('pickup_date')->paginate(15);
        $branches = auth()->user()->isAdmin() ? Branch::all() : collect();

        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        return view('admin.reports.revenue', compact(
            'bookings', 'branches', 'startDate', 'endDate',
            'totalRevenue', 'revenueBookingsCount', 'averageBookingValue', 'cancelledCount'
        ));
    }

    public function exportRevenue(Request $request)
    {
        $query = $this->buildBookingQuery($request);

        $response = new StreamedResponse(function() use ($query) {
            $handle = fopen('php://output', 'w');
            
            fputcsv($handle, [
                'Booking ID',
                'Customer',
                'Branch',
                'Pickup Date',
                'Return Date',
                'Status',
                'Assigned Vehicle',
                'Total Price',
                'Included In Revenue'
            ]);

            $query->chunk(200, function ($bookings) use ($handle) {
                foreach ($bookings as $booking) {
                    $isIncluded = $booking->status !== Booking::STATUS_CANCELLED;
                    fputcsv($handle, [
                        $booking->id,
                        $booking->customer->first_name . ' ' . $booking->customer->last_name,
                        $booking->branch->name,
                        $booking->pickup_date->format('Y-m-d H:i'),
                        $booking->return_date->format('Y-m-d H:i'),
                        $booking->status,
                        $booking->vehicle ? $booking->vehicle->registration_number : 'Unassigned',
                        $booking->total_price ?? '0.00',
                        $isIncluded ? 'Yes' : 'No'
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="revenue_report_'.date('Ymd_His').'.csv"',
        ]);

        return $response;
    }

    public function utilization(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        
        $periodStart = Carbon::parse($startDate)->startOfDay();
        $periodEnd = Carbon::parse($endDate)->endOfDay();
        // Calculate total days in period, max of 1 to avoid division by zero
        $periodDays = max(1, $periodStart->diffInDays($periodEnd) + 1);

        $query = \App\Models\Vehicle::with(['branch', 'bookings' => function($q) use ($periodStart, $periodEnd) {
            $q->where('status', '!=', \App\Models\Booking::STATUS_CANCELLED)
              ->where(function($q2) use ($periodStart, $periodEnd) {
                  $q2->whereBetween('pickup_date', [$periodStart, $periodEnd])
                     ->orWhereBetween('return_date', [$periodStart, $periodEnd])
                     ->orWhere(function($q3) use ($periodStart, $periodEnd) {
                         $q3->where('pickup_date', '<=', $periodStart)
                            ->where('return_date', '>=', $periodEnd);
                     });
              });
        }])->forUserBranch(auth()->user());

        if (auth()->user()->isAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Process all filtered vehicles in memory to calculate exact KPIs
        $allVehicles = $query->get();
        
        $fleetSize = $allVehicles->count();
        $utilizedVehiclesCount = 0;
        $totalBookedDays = 0;

        foreach ($allVehicles as $vehicle) {
            $vehicleBookedDays = 0;
            foreach ($vehicle->bookings as $booking) {
                $bStart = max($booking->pickup_date, $periodStart);
                $bEnd = min($booking->return_date, $periodEnd);
                if ($bStart < $bEnd) {
                    $vehicleBookedDays += $bStart->diffInMinutes($bEnd) / 1440;
                }
            }
            $vehicle->period_booked_days = $vehicleBookedDays;
            $vehicle->utilization_percent = min(100, ($vehicleBookedDays / $periodDays) * 100);
            
            if ($vehicleBookedDays > 0) {
                $utilizedVehiclesCount++;
                $totalBookedDays += $vehicleBookedDays;
            }
        }

        $idleVehiclesCount = $fleetSize - $utilizedVehiclesCount;
        $averageUtilization = $fleetSize > 0 ? ($totalBookedDays / ($fleetSize * $periodDays)) * 100 : 0;
        $averageUtilization = min(100, $averageUtilization);

        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 15;
        $vehicles = new \Illuminate\Pagination\LengthAwarePaginator(
            $allVehicles->forPage($page, $perPage),
            $allVehicles->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => $request->query()]
        );

        $branches = auth()->user()->role === 'Admin' ? Branch::all() : collect();
        $categories = \App\Models\Vehicle::distinct()->pluck('category');
        $statuses = \App\Models\Vehicle::distinct()->pluck('status');

        return view('admin.reports.utilization', compact(
            'vehicles', 'branches', 'categories', 'statuses', 'startDate', 'endDate',
            'fleetSize', 'utilizedVehiclesCount', 'averageUtilization', 'idleVehiclesCount', 'periodDays'
        ));
    }

    public function exportUtilization(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        
        $periodStart = Carbon::parse($startDate)->startOfDay();
        $periodEnd = Carbon::parse($endDate)->endOfDay();
        $periodDays = max(1, $periodStart->diffInDays($periodEnd) + 1);

        $query = \App\Models\Vehicle::with(['branch', 'bookings' => function($q) use ($periodStart, $periodEnd) {
            $q->where('status', '!=', \App\Models\Booking::STATUS_CANCELLED)
              ->where(function($q2) use ($periodStart, $periodEnd) {
                  $q2->whereBetween('pickup_date', [$periodStart, $periodEnd])
                     ->orWhereBetween('return_date', [$periodStart, $periodEnd])
                     ->orWhere(function($q3) use ($periodStart, $periodEnd) {
                         $q3->where('pickup_date', '<=', $periodStart)
                            ->where('return_date', '>=', $periodEnd);
                     });
              });
        }])->forUserBranch(auth()->user());

        if (auth()->user()->isAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $response = new StreamedResponse(function() use ($query, $periodStart, $periodEnd, $periodDays) {
            $handle = fopen('php://output', 'w');
            
            fputcsv($handle, [
                'Vehicle Registration',
                'Category',
                'Branch',
                'Status',
                'Booked Days',
                'Period Days',
                'Utilization %'
            ]);

            $query->chunk(200, function ($vehicles) use ($handle, $periodStart, $periodEnd, $periodDays) {
                foreach ($vehicles as $vehicle) {
                    $vehicleBookedDays = 0;
                    foreach ($vehicle->bookings as $booking) {
                        $bStart = max($booking->pickup_date, $periodStart);
                        $bEnd = min($booking->return_date, $periodEnd);
                        if ($bStart < $bEnd) {
                            $vehicleBookedDays += $bStart->diffInMinutes($bEnd) / 1440;
                        }
                    }
                    $utilization = min(100, ($vehicleBookedDays / $periodDays) * 100);

                    fputcsv($handle, [
                        $vehicle->registration_number,
                        $vehicle->category,
                        $vehicle->branch->name,
                        $vehicle->status,
                        round($vehicleBookedDays, 2),
                        $periodDays,
                        round($utilization, 2) . '%'
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="utilization_report_'.date('Ymd_His').'.csv"',
        ]);

        return $response;
    }
}
