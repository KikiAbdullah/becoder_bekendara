<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct(Customer $model)
    {
        $this->middleware('auth');
        $this->title = "Pelanggan";
        $this->subtitle = "Data Customer";
        $this->folder = "";
        $this->model = $model;
        $this->relation = [];
        $this->withTrashed = true;
    }

    public function ajaxData()
    {
        $query = $this->model->query();
        return DataTables::of($query)
            ->addColumn('status_label', function ($data) {
                $class = $data->is_blacklisted ? 'danger' : 'success';
                $label = $data->is_blacklisted ? 'Blacklisted' : 'Active';
                return '<span class="badge bg-label-' . $class . '">' . $label . '</span>';
            })
            ->filterColumn('status_label', function($query, $keyword) {
                if (strpos(strtolower('Blacklisted'), strtolower($keyword)) !== false) {
                    $query->where('is_blacklisted', 1);
                } elseif (strpos(strtolower('Active'), strtolower($keyword)) !== false) {
                    $query->where('is_blacklisted', 0);
                }
            })
            ->rawColumns(['status_label'])
            ->make(true);
    }

    public function create()
    {
        $view = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'url' => [
                'store' => route('pelanggan.store'),
            ],
            'id' => null,
            'item' => null
        ];
        return response()->json([
            'status' => true,
            'view' => view('pelanggan.create')->with($view)->render(),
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
                'update' => 'pelanggan.update',
            ],
        ];
        return response()->json([
            'status' => true,
            'view' => view('pelanggan.edit')->with($view)->render(),
        ]);
    }

    public function show($id)
    {
        $item = $this->model->with(['bookings.vehicle'])->findOrFail($id);
        $stats = [
            'total_bookings' => $item->bookings()->count(),
            'total_spent' => $item->bookings()->where('status', 'completed')->sum('price'),
            'active_bookings' => $item->bookings()->where('status', 'active')->count(),
        ];

        $view = [
            'title' => $this->title,
            'subtitle' => 'Detail Pelanggan',
            'item' => $item,
            'stats' => $stats
        ];
        return response()->json([
            'status' => true,
            'view' => view('pelanggan.show')->with($view)->render()
        ]);
    }

    public function getRequest()
    {
        $request = request()->all();
        $id = request()->id ?? request()->route('pelanggan');

        if (request()->hasFile('ktp_photo_file')) {
            $request['ktp_photo'] = uploadImage(request()->file('ktp_photo_file'), 'customers/ktp');
        }

        if (request()->hasFile('sim_photo_file')) {
            $request['sim_photo'] = uploadImage(request()->file('sim_photo_file'), 'customers/sim');
        }

        request()->validate([
            'name' => 'required',
            'phone' => 'required|unique:customers,phone,' . $id,
        ]);

        return $request;
    }
}
