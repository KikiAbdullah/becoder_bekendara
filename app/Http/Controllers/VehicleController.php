<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class VehicleController extends Controller
{
    public function __construct(Vehicle $model)
    {
        $this->middleware('auth');
        $this->title = "Armada";
        $this->subtitle = "Unit Kendaraan";
        $this->folder = ""; // Root of views folder
        $this->model = $model;
        $this->relation = [];
        $this->withTrashed = true;
    }

    public function ajaxData()
    {
        $query = $this->model->query();
        return DataTables::of($query)
            ->addColumn('vehicle_info', function ($data) {
                return '<div>' .
                    '<span class="fw-bold">' . $data->brand . ' ' . $data->type . ' (' . $data->year . ')</span>' .
                    '<br><small class="text-muted">' . ucwords($data->transmission) . ' | ' . $data->fuel_type . '</small>' .
                    '</div>';
            })
            ->addColumn('price_formatted', function ($data) {
                return 'Rp ' . number_format($data->rental_price, 0, ',', '.');
            })
            ->addColumn('km_formatted', function ($data) {
                $alert = $data->needs_maintenance ? ' <i class="ri-alert-line text-danger" title="Waktunya Maintenance!"></i>' : '';
                return number_format($data->current_km, 0, ',', '.') . ' KM' . $alert;
            })
            ->addColumn('status_label', function ($data) {
                $class = $data->status == 'available' ? 'success' : ($data->status == 'rented' ? 'primary' : 'warning');
                return '<span class="badge bg-label-' . $class . '">' . ucwords($data->status) . '</span>';
            })
            ->addColumn('tax_status_label', function ($data) {
                $status = $data->tax_status;
                $class = $status == 'Active' ? 'success' : ($status == 'Expiring Soon' ? 'warning' : 'danger');
                return '<span class="badge bg-label-' . $class . '">' . $status . '</span>';
            })
            ->filterColumn('vehicle_info', function($query, $keyword) {
                $sql = "CONCAT(brand, ' ', type, ' ', year) LIKE ?";
                $query->whereRaw($sql, ["%{$keyword}%"]);
            })
            ->rawColumns(['vehicle_info', 'km_formatted', 'status_label', 'tax_status_label'])
            ->make(true);
    }

    public function create()
    {
        $view = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'url' => [
                'store' => route('armada.store'),
            ],
            'generateFolderName' => 'armada',
            'folder' => ''
        ];
        return response()->json([
            'status' => true,
            'view' => view('armada.create')->with($view)->render(),
        ]);
    }

    public function show($id)
    {
        $item = $this->model->with(['bookings.customer', 'maintenances'])->findOrFail($id);
        
        $stats = [
            'total_revenue' => $item->bookings()->where('status', 'completed')->sum('price'),
            'total_maintenance' => $item->maintenances()->where('status', 'completed')->sum('cost'),
            'rental_count' => $item->bookings()->count(),
        ];

        $view = [
            'title' => $this->title,
            'subtitle' => 'Detail Unit',
            'item' => $item,
            'stats' => $stats
        ];
        return response()->json([
            'status' => true,
            'view' => view('armada.show')->with($view)->render(),
        ]);
    }

    public function getRequest()
    {
        $request = request()->all();
        $id = request()->id ?? request()->route('armada'); // Ambil ID dari request body atau route parameter

        if (request()->hasFile('photo_front_file')) $request['photo_front'] = uploadImage(request()->file('photo_front_file'), 'vehicles');
        if (request()->hasFile('photo_left_file')) $request['photo_left'] = uploadImage(request()->file('photo_left_file'), 'vehicles');
        if (request()->hasFile('photo_right_file')) $request['photo_right'] = uploadImage(request()->file('photo_right_file'), 'vehicles');
        if (request()->hasFile('photo_back_file')) $request['photo_back'] = uploadImage(request()->file('photo_back_file'), 'vehicles');

        // Parse daterange-single format (d-m-Y) to Y-m-d for DB
        if (!empty($request['tax_expiry_date'])) {
            $request['tax_expiry_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $request['tax_expiry_date'])->format('Y-m-d');
        }
        if (!empty($request['stnk_expiry_date'])) {
            $request['stnk_expiry_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $request['stnk_expiry_date'])->format('Y-m-d');
        }

        request()->validate([
            'plate_number' => 'required|unique:vehicles,plate_number,' . $id,
            'brand' => 'required',
            'type' => 'required',
            'year' => 'required|numeric',
            'current_km' => 'required|numeric',
            'rental_price' => 'required|numeric',
            'status' => 'required|in:available,rented,maintenance,inactive',
        ]);

        return $request;
    }
}
