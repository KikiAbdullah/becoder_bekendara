<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Maintenance;
use Carbon\Carbon;
use DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function finance(Request $request)
    {
        $title = "Laporan Keuangan";
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        
        if ($request->date_range) {
            $range = explode(' - ', $request->date_range);
            $start = Carbon::createFromFormat('d/m/Y', trim($range[0]))->startOfDay();
            $end = Carbon::createFromFormat('d/m/Y', trim($range[1]))->endOfDay();
        } else {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        }

        $bookings = Booking::with(['customer', 'vehicle'])
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $maintenances = Maintenance::with('vehicle')
            ->whereBetween('date', [$start, $end])
            ->where('status', 'completed')
            ->get();

        $total_revenue = $bookings->sum('total_paid');
        $total_expense = $maintenances->sum('cost');
        $profit = $total_revenue - $total_expense;

        if ($request->has('export') && $request->export == 'pdf') {
            $pdf = \PDF::loadView('report.finance_pdf', compact('title', 'bookings', 'maintenances', 'total_revenue', 'total_expense', 'profit', 'start', 'end', 'settings'))
                ->setPaper('a4', 'landscape');
            return $pdf->stream('Laporan-Keuangan-' . $start->format('dMY') . '.pdf');
        }

        return view('report.finance', compact('title', 'bookings', 'maintenances', 'total_revenue', 'total_expense', 'profit', 'start', 'end'));
    }

    public function vehicle(Request $request)
    {
        $title = "Laporan Kendaraan";
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        
        $vehicles = Vehicle::withCount(['bookings', 'maintenances'])
            ->addSelect([
                'total_revenue' => Booking::selectRaw('SUM(total_paid)')
                    ->whereColumn('vehicle_id', 'vehicles.id'),
                'total_cost' => Maintenance::selectRaw('SUM(cost)')
                    ->whereColumn('vehicle_id', 'vehicles.id')
                    ->where('status', 'completed')
            ])
            ->get();

        if ($request->has('export') && $request->export == 'pdf') {
            $pdf = \PDF::loadView('report.vehicle_pdf', compact('title', 'vehicles', 'settings'))
                ->setPaper('a4', 'landscape');
            return $pdf->stream('Laporan-Kendaraan.pdf');
        }

        return view('report.vehicle', compact('title', 'vehicles'));
    }

    public function maintenance(Request $request)
    {
        $title = "Laporan Maintenance";
        $settings = \App\Models\Setting::all()->pluck('value', 'key');

        if ($request->date_range) {
            $range = explode(' - ', $request->date_range);
            $start = Carbon::createFromFormat('d/m/Y', trim($range[0]))->startOfDay();
            $end = Carbon::createFromFormat('d/m/Y', trim($range[1]))->endOfDay();
        } else {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        }

        $data = Maintenance::with('vehicle')
            ->whereBetween('date', [$start, $end])
            ->orderBy('date', 'desc')
            ->get();

        if ($request->has('export') && $request->export == 'pdf') {
            $pdf = \PDF::loadView('report.maintenance_pdf', compact('title', 'data', 'start', 'end', 'settings'))
                ->setPaper('a4', 'portrait');
            return $pdf->stream('Laporan-Maintenance-' . $start->format('dMY') . '.pdf');
        }

        return view('report.maintenance', compact('title', 'data', 'start', 'end'));
    }
}
