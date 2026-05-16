<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Maintenance;
use Yajra\DataTables\Facades\DataTables;

class MaintenanceController extends Controller
{
    public function __construct(Maintenance $model)
    {
        $this->middleware('auth');
        $this->title = "Maintenance";
        $this->subtitle = "Jadwal Servis";
        $this->folder = "";
        $this->model = $model;
        $this->relation = ['vehicle'];
        $this->withTrashed = false;
    }

    public function ajaxData()
    {
        $query = $this->model->with('vehicle');
        return DataTables::of($query)
            ->addColumn('vehicle_name', function ($data) {
                return '<div class="d-flex flex-column">' .
                    '<span class="fw-bold">' . $data->vehicle->plate_number . '</span>' .
                    '<small class="text-muted">' . $data->vehicle->brand . ' ' . $data->vehicle->type . '</small>' .
                    '</div>';
            })
            ->addColumn('date_formatted', function ($data) {
                return \Carbon\Carbon::parse($data->date)->format('d M Y');
            })
            ->addColumn('cost_formatted', function ($data) {
                return 'Rp ' . number_format($data->cost, 0, ',', '.');
            })
            ->addColumn('status_label', function ($data) {
                $class = $data->status == 'completed' ? 'success' : ($data->status == 'in_progress' ? 'primary' : 'warning');
                $label = $data->status == 'completed' ? 'Selesai' : ($data->status == 'in_progress' ? 'Proses' : 'Terjadwal');
                return '<span class="badge bg-label-' . $class . '">' . $label . '</span>';
            })
            ->filterColumn('vehicle_name', function($query, $keyword) {
                $query->whereHas('vehicle', function($q) use ($keyword) {
                    $q->where('plate_number', 'LIKE', "%$keyword%")->orWhere('brand', 'LIKE', "%$keyword%")->orWhere('type', 'LIKE', "%$keyword%");
                });
            })
            ->rawColumns(['vehicle_name', 'status_label'])
            ->make(true);
    }

    public function create()
    {
        $view = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'url' => [
                'store' => route('maintenance.store'),
            ],
            'id' => null,
            'item' => null
        ];
        return response()->json([
            'status' => true,
            'view' => view('maintenance.create')->with($view)->render(),
        ]);
    }

    public function edit(Request $request, $id)
    {
        $item = $this->model->findOrFail($id);
        $view = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'item' => $item,
            'id' => $id,
            'url' => [
                'update' => 'maintenance.update',
            ],
        ];
        return response()->json([
            'status' => true,
            'view' => view('maintenance.edit')->with($view)->render(),
        ]);
    }

    public function getRequest()
    {
        $request = request()->all();

        // Parse daterange-single format (d-m-Y) to Y-m-d for DB
        if (!empty($request['date'])) {
            $request['date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $request['date'])->format('Y-m-d');
        }

        request()->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required',
            'description' => 'nullable',
            'date' => 'required|date',
            'km_at_maintenance' => 'nullable|numeric',
            'cost' => 'required|numeric',
            'status' => 'required|in:scheduled,in_progress,completed',
        ]);

        return $request;
    }

    public function customStore($data, $model)
    {
        if ($data['status'] == 'completed' && !empty($data['km_at_maintenance'])) {
            $vehicle = \App\Models\Vehicle::find($data['vehicle_id']);
            if ($vehicle && $data['km_at_maintenance'] > $vehicle->current_km) {
                $vehicle->update(['current_km' => $data['km_at_maintenance']]);
            }
        }
    }

    public function customUpdate($data, $model)
    {
        if ($data['status'] == 'completed' && !empty($data['km_at_maintenance'])) {
            $vehicle = \App\Models\Vehicle::find($data['vehicle_id']);
            if ($vehicle && $data['km_at_maintenance'] > $vehicle->current_km) {
                $vehicle->update(['current_km' => $data['km_at_maintenance']]);
            }
        }
    }
}
