<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Maintenance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use DB;
use Carbon\Carbon;

class AppController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $data['title'] = "Dashboard";
        $data['subtitle'] = "Hi, " . auth()->user()->name;

        // Bekendara Stats
        $data['total_vehicle'] = Vehicle::count();
        $data['available_vehicle'] = Vehicle::where('status', 'available')->count();
        $data['rented_vehicle'] = Vehicle::where('status', 'rented')->count();
        $data['maintenance_vehicle'] = Vehicle::where('status', 'maintenance')->count();
        
        $data['total_customer'] = Customer::count();
        $data['active_booking'] = Booking::where('status', 'active')->count();
        
        // Income Stats
        $data['income_today'] = Booking::whereDate('created_at', Carbon::today())->sum('price');
        $data['income_month'] = Booking::whereMonth('created_at', Carbon::now()->month)->sum('price');

        // Recent Activities (Latest Bookings)
        $data['recent_bookings'] = Booking::with(['customer', 'vehicle'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('home')->with($data);
    }

    public function toggletheme()
    {
        $value = Cookie::get('nhTheme');
        if (empty($value)) {
            $lifetime = time() + 60 * 60 * 24 * 365;
            Cookie::queue('nhTheme', '1', $lifetime);
        } else {
            Cookie::queue(Cookie::forget('nhTheme'));
        }
        return back();
    }

    public function changepassword(Request $request)
    {
        if ($request->newpass <> "") {
            $user = Auth::user();
            if (Hash::check($request->current, $user->password)) {
                $user->password = $request->newpass;
                $user->save();
                
                return response()->json([
                    'status' => true,
                    'msg' => 'Password Saved Successfully',
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'msg' => 'Current Password didn\'t match',
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'msg' => 'New Password can\'t empty.',
            ]);
        }
    }
}
