<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Booking;
use DB;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    public function __construct(Booking $model)
    {
        $this->middleware('auth');
        $this->title = 'Booking';
        $this->subtitle = 'Transaksi Penyewaan';
        $this->folder = 'bekendara';
        $this->model = $model;
        $this->relation = ['customer', 'vehicle'];
        $this->withTrashed = true;
    }

    public function index(Request $request)
    {
        if ($request->ajax() || $request->is_ajax) {
            return $this->ajaxData();
        }

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'url' => [
                'index' => 'booking.index',
                'edit' => 'booking',
                'destroy' => 'booking',
            ]
        ];
        return view('booking.index')->with($data);
    }

    public function ajaxData()
    {
        $query = $this->model->with(['customer', 'vehicle']);
        return DataTables::of($query)
            ->addColumn('customer_info', function ($data) {
                return '<div class="d-flex flex-column">' .
                    '<span class="fw-bold">' . $data->customer->name . '</span>' .
                    '<small class="text-muted">' . $data->customer->phone . '</small>' .
                    '</div>';
            })
            ->addColumn('vehicle_info', function ($data) {
                return '<div class="d-flex flex-column">' .
                    '<span class="fw-bold">' . $data->vehicle->plate_number . '</span>' .
                    '<small class="text-muted">' . $data->vehicle->brand . ' ' . $data->vehicle->type . '</small>' .
                    '</div>';
            })
            ->addColumn('period_info', function ($data) {
                $start = Carbon::parse($data->start_date);
                $end = Carbon::parse($data->end_date);
                $days = $start->diffInDays($end) ?: 1;
                return '<div>' .
                    '<span class="fw-bold">' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . '</span>' .
                    '<br><small class="badge bg-label-secondary">' . $days . ' Hari</small>' .
                    '</div>';
            })
            ->addColumn('price_info', function ($data) {
                return '<div class="text-end">' .
                    '<span class="fw-bold text-dark">Rp ' . number_format($data->price) . '</span>' .
                    '<br><small class="text-success">Paid: Rp ' . number_format($data->total_paid) . '</small>' .
                    '</div>';
            })
            ->addColumn('payment_label', function ($data) {
                $class = $data->payment_status == 'paid' ? 'success' : ($data->payment_status == 'partial' ? 'warning' : 'danger');
                $label = $data->payment_status == 'paid' ? 'LUNAS' : ($data->payment_status == 'partial' ? 'DP' : 'BELUM BAYAR');
                return '<span class="badge bg-label-' . $class . '">' . $label . '</span>';
            })
            ->addColumn('status_label', function ($data) {
                $classes = [
                    'pending' => 'warning',
                    'active' => 'primary',
                    'completed' => 'success',
                    'cancelled' => 'danger'
                ];
                $labels = [
                    'pending' => 'MENUNGGU',
                    'active' => 'DISEWA',
                    'completed' => 'SELESAI',
                    'cancelled' => 'BATAL'
                ];
                $class = $classes[$data->status] ?? 'secondary';
                $label = $labels[$data->status] ?? ucwords($data->status);
                return '<span class="badge bg-' . $class . '">' . $label . '</span>';
            })
            ->filterColumn('customer_info', function($query, $keyword) {
                $query->whereHas('customer', function($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%$keyword%")->orWhere('phone', 'LIKE', "%$keyword%");
                });
            })
            ->filterColumn('vehicle_info', function($query, $keyword) {
                $query->whereHas('vehicle', function($q) use ($keyword) {
                    $q->where('brand', 'LIKE', "%$keyword%")->orWhere('type', 'LIKE', "%$keyword%")->orWhere('plate_number', 'LIKE', "%$keyword%");
                });
            })
            ->rawColumns(['customer_info', 'vehicle_info', 'period_info', 'price_info', 'payment_label', 'status_label'])
            ->make(true);
    }

    public function create()
    {
        $view = [
            'title' => $this->title,
            'subtitle' => 'Sewa Baru',
            'url' => [
                'store' => route('booking.store'),
            ],
            'id' => null,
            'item' => null
        ];

        if (request()->ajax()) {
            return response()->json([
                'status' => true,
                'view' => view('booking.create')->with($view)->render(),
            ]);
        }

        return view('booking.create')->with($view);
    }

    public function edit(Request $request, $id)
    {
        $item = $this->model->findOrFail($id);
        $view = [
            'title' => $this->title,
            'subtitle' => 'Edit Transaksi',
            'item' => $item,
            'id' => $id,
            'url' => [
                'update' => 'booking.update',
            ],
        ];
        return response()->json([
            'status' => true,
            'view' => view('booking.edit')->with($view)->render(),
        ]);
    }

    public function show($id)
    {
        $item = $this->model->with(['customer', 'vehicle', 'pickupStaff', 'returnStaff'])->findOrFail($id);
        $view = [
            'title' => $this->title,
            'subtitle' => 'Detail Transaksi',
            'item' => $item
        ];
        return response()->json([
            'status' => true,
            'view' => view('booking.show')->with($view)->render()
        ]);
    }

    public function invoice($id)
    {
        $item = $this->model->with(['customer', 'vehicle', 'pickupStaff', 'returnStaff'])->findOrFail($id);
        $settings = \App\Models\Setting::all()->pluck('value', 'key');

        $pdf = \PDF::loadView('booking.invoice', compact('item', 'settings'));
        return $pdf->stream('Invoice-' . str_pad($item->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function extend(Request $request, $id)
    {
        $request->validate([
            'new_end_date' => 'required|date_format:d-m-Y',
        ]);

        try {
            DB::beginTransaction();
            $booking = Booking::findOrFail($id);
            $newEnd = Carbon::createFromFormat('d-m-Y', $request->new_end_date)->startOfDay();

            if ($newEnd->lte($booking->end_date)) {
                return response()->json(['status' => false, 'msg' => 'Tanggal baru harus setelah tanggal selesai saat ini.'], 422);
            }

            $additionalDays = $booking->end_date->diffInDays($newEnd);
            $additionalPrice = $booking->vehicle->rental_price * $additionalDays;

            $booking->end_date = $newEnd;
            $booking->price += $additionalPrice;
            $booking->payment_status = ($booking->total_paid >= $booking->price) ? 'paid' : 'partial';
            $booking->save();

            DB::commit();
            return response()->json(['status' => true, 'msg' => 'Masa sewa berhasil diperpanjang ' . $additionalDays . ' hari.']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => false, 'msg' => $e->getMessage()], 500);
        }
    }

    public function getRequest()
    {
        return request()->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'price' => 'required|numeric',
            'deposit' => 'nullable|numeric',
            'status' => 'required|in:pending,active,completed,cancelled',
            'notes' => 'nullable'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'rent_range' => 'required',
            'dp_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable'
        ]);

        try {
            DB::beginTransaction();

            $vehicle = Vehicle::findOrFail($request->vehicle_id);
            if ($vehicle->status !== 'available') {
                return response()->json(responseFailed('Kendaraan tidak tersedia'), 422);
            }

            // Parse Date Range (Format: DD/MM/YYYY - DD/MM/YYYY)
            $range = explode(' - ', $request->rent_range);
            $start = Carbon::createFromFormat('d/m/Y', trim($range[0]))->startOfDay();
            $end = Carbon::createFromFormat('d/m/Y', trim($range[1]))->startOfDay();

            $days = $start->diffInDays($end) ?: 1;

            $totalPrice = $vehicle->rental_price * $days;
            $dp = $request->dp_amount ?? 0;

            $booking = Booking::create([
                'customer_id' => $request->customer_id,
                'vehicle_id' => $request->vehicle_id,
                'start_date' => $start,
                'end_date' => $end,
                'price' => $totalPrice,
                'dp_amount' => $dp,
                'total_paid' => $dp,
                'status' => 'pending',
                'payment_status' => ($dp >= $totalPrice) ? 'paid' : (($dp > 0) ? 'partial' : 'unpaid'),
                'notes' => $request->notes
            ]);

            DB::commit();
            return response()->json(responseSuccess($booking, 'Booking berhasil dibuat. Durasi: ' . $days . ' hari. Total: Rp ' . number_format($totalPrice)));
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(responseFailed($e->getMessage()), 500);
        }
    }

    public function pickup(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $booking = Booking::findOrFail($id);

            // Aturan Bisnis: Harus LUNAS saat pengambilan
            if ($booking->total_paid < $booking->price) {
                $remaining = $booking->price - $booking->total_paid;

                // Cek apakah ada input pelunasan di request
                if ($request->has('pay_remaining') && $request->pay_remaining == 1) {
                    $booking->total_paid = $booking->price;
                    $booking->payment_status = 'paid';
                    $booking->save();
                } else {
                    return response()->json(responseFailed('Peminjaman gagal. Sisa pembayaran Rp ' . number_format($remaining) . ' harus dilunasi saat pickup.'), 422);
                }
            }

            $request->validate([
                'pickup_km' => 'required|numeric',
                'pickup_fuel' => 'required|numeric|min:0|max:100',
            ]);

            $media = [];
            $fields = ['front', 'left', 'right', 'back'];
            foreach ($fields as $field) {
                if ($request->hasFile('pickup_photo_' . $field . '_file')) {
                    $media['pickup_photo_' . $field] = uploadImage($request->file('pickup_photo_' . $field . '_file'), 'bookings/pickup');
                }
            }

            $booking->update(array_merge([
                'status' => 'active',
                'pickup_time' => Carbon::now(),
                'pickup_by' => auth()->id(),
                'pickup_km' => $request->pickup_km,
                'pickup_fuel' => $request->pickup_fuel
            ], $media));

            $booking->vehicle->update(['status' => 'rented', 'current_km' => $request->pickup_km]);

            DB::commit();
            return response()->json(responseSuccess($booking, 'Pickup berhasil. Status pembayaran: LUNAS.'));
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(responseFailed($e->getMessage()), 500);
        }
    }

    public function return(Request $request, $id)
    {
        $request->validate([
            'return_km' => 'required|numeric',
            'return_fuel' => 'required|numeric|min:0|max:100',
            'penalty' => 'nullable|numeric',
            'penalty_reason' => 'required_if:penalty,>0',
        ]);

        try {
            DB::beginTransaction();
            $booking = Booking::with('vehicle')->findOrFail($id);

            // Cek Pelunasan
            $totalTagihan = $booking->price + ($request->penalty ?? 0);
            if ($booking->total_paid < $totalTagihan) {
                if ($request->has('pay_remaining') && $request->pay_remaining == 1) {
                    $booking->total_paid = $totalTagihan;
                    $booking->payment_status = 'paid';
                } else {
                    $remaining = $totalTagihan - $booking->total_paid;
                    return response()->json(responseFailed('Pengembalian gagal. Sisa pembayaran Rp ' . number_format($remaining) . ' harus dilunasi.'), 422);
                }
            }

            $media = [];
            $fields = ['front', 'left', 'right', 'back'];
            foreach ($fields as $field) {
                if ($request->hasFile('return_photo_' . $field . '_file')) {
                    $media['return_photo_' . $field] = uploadImage($request->file('return_photo_' . $field . '_file'), 'bookings/return');
                }
            }

            $booking->update(array_merge([
                'status' => 'completed',
                'return_time' => Carbon::now(),
                'return_by' => auth()->id(),
                'return_km' => $request->return_km,
                'return_fuel' => $request->return_fuel,
                'penalty' => $request->penalty ?? 0,
                'penalty_reason' => $request->penalty_reason,
            ], $media));

            // Update Master Vehicle Photo from Last Return
            $updateVehicle = [
                'status' => 'available',
                'current_km' => $request->return_km,
            ];
            foreach ($fields as $field) {
                if (isset($media['return_photo_' . $field])) {
                    $updateVehicle['photo_' . $field] = $media['return_photo_' . $field];

                    // Copy file to vehicles folder for master photo consistency
                    $source = storage_path('app/public/bookings/return/' . $media['return_photo_' . $field]);
                    $dest = storage_path('app/public/vehicles/' . $media['return_photo_' . $field]);
                    if (file_exists($source)) {
                        copy($source, $dest);
                    }
                }
            }
            $booking->vehicle->update($updateVehicle);

            DB::commit();
            return response()->json(responseSuccess($booking, 'Pengembalian berhasil. Unit kembali tersedia.'));
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(responseFailed($e->getMessage()), 500);
        }
    }
}
