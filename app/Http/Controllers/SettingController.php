<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use DB;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->title = "Pengaturan";
        $this->subtitle = "Konfigurasi Rental";
    }

    public function index(Request $request)
    {
        $title = $this->title;
        $subtitle = $this->subtitle;
        $settings = Setting::all()->pluck('value', 'key');
        
        return view('settings.index', compact('title', 'subtitle', 'settings'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->except('_token');

            if ($request->hasFile('rental_logo_file')) {
                $data['rental_logo'] = uploadImage($request->file('rental_logo_file'), 'settings');
            }

            foreach ($data as $key => $value) {
                if ($key == 'rental_logo_file') continue;
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
