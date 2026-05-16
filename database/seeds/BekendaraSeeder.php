<?php

use Illuminate\Database\Seeder;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Maintenance;
use Carbon\Carbon;

class BekendaraSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Vehicles (10 Units)
        $vehicles = [
            ['plate_number' => 'B 1234 ABC', 'brand' => 'Toyota', 'type' => 'Avanza', 'year' => 2022, 'color' => 'Black', 'transmission' => 'manual', 'fuel_type' => 'Bensin', 'seat_capacity' => 7, 'rental_price' => 350000, 'current_km' => 15000, 'status' => 'available'],
            ['plate_number' => 'B 5678 DEF', 'brand' => 'Honda', 'type' => 'Brio', 'year' => 2021, 'color' => 'White', 'transmission' => 'automatic', 'fuel_type' => 'Bensin', 'seat_capacity' => 5, 'rental_price' => 300000, 'current_km' => 25000, 'status' => 'available'],
            ['plate_number' => 'B 9012 GHI', 'brand' => 'Mitsubishi', 'type' => 'Pajero Sport', 'year' => 2023, 'color' => 'Grey', 'transmission' => 'automatic', 'fuel_type' => 'Solar', 'seat_capacity' => 7, 'rental_price' => 1200000, 'current_km' => 5000, 'status' => 'available'],
            ['plate_number' => 'B 3456 JKL', 'brand' => 'Suzuki', 'type' => 'Ertiga', 'year' => 2020, 'color' => 'Silver', 'transmission' => 'manual', 'fuel_type' => 'Bensin', 'seat_capacity' => 7, 'rental_price' => 350000, 'current_km' => 45000, 'status' => 'maintenance'],
            ['plate_number' => 'B 7788 XYZ', 'brand' => 'Toyota', 'type' => 'Innova Reborn', 'year' => 2022, 'color' => 'White', 'transmission' => 'automatic', 'fuel_type' => 'Solar', 'seat_capacity' => 7, 'rental_price' => 750000, 'current_km' => 12000, 'status' => 'rented'],
            ['plate_number' => 'B 1122 MNO', 'brand' => 'Daihatsu', 'type' => 'Sigra', 'year' => 2021, 'color' => 'Red', 'transmission' => 'manual', 'fuel_type' => 'Bensin', 'seat_capacity' => 7, 'rental_price' => 250000, 'current_km' => 30000, 'status' => 'available'],
            ['plate_number' => 'B 4455 PQR', 'brand' => 'Toyota', 'type' => 'Fortuner', 'year' => 2023, 'color' => 'Black', 'transmission' => 'automatic', 'fuel_type' => 'Solar', 'seat_capacity' => 7, 'rental_price' => 1100000, 'current_km' => 8000, 'status' => 'available'],
            ['plate_number' => 'B 6677 STU', 'brand' => 'Honda', 'type' => 'HR-V', 'year' => 2022, 'color' => 'Blue', 'transmission' => 'automatic', 'fuel_type' => 'Bensin', 'seat_capacity' => 5, 'rental_price' => 600000, 'current_km' => 18000, 'status' => 'available'],
            ['plate_number' => 'B 8899 VWX', 'brand' => 'Toyota', 'type' => 'Agya', 'year' => 2021, 'color' => 'Yellow', 'transmission' => 'manual', 'fuel_type' => 'Bensin', 'seat_capacity' => 5, 'rental_price' => 250000, 'current_km' => 22000, 'status' => 'available'],
            ['plate_number' => 'B 9900 ZZZ', 'brand' => 'Mitsubishi', 'type' => 'Xpander', 'year' => 2022, 'color' => 'Grey', 'transmission' => 'automatic', 'fuel_type' => 'Bensin', 'seat_capacity' => 7, 'rental_price' => 450000, 'current_km' => 14000, 'status' => 'available'],
        ];

        foreach ($vehicles as $v) { Vehicle::create($v); }

        // 2. Seed Customers (5 Customers)
        $customers = [
            ['name' => 'Andi Pratama', 'phone' => '081234567890', 'address' => 'Jakarta Selatan', 'ktp_number' => '3171234567890001'],
            ['name' => 'Budi Santoso', 'phone' => '085123456789', 'address' => 'Jakarta Barat', 'ktp_number' => '3171234567890002'],
            ['name' => 'Citra Dewi', 'phone' => '082233445566', 'address' => 'Jakarta Utara', 'ktp_number' => '3171234567890003'],
            ['name' => 'Doni Kusuma', 'phone' => '083344556677', 'address' => 'Jakarta Timur', 'ktp_number' => '3171234567890004'],
            ['name' => 'Eka Putri', 'phone' => '084455667788', 'address' => 'Tangerang', 'ktp_number' => '3171234567890005'],
        ];

        foreach ($customers as $c) { Customer::create($c); }

        // 3. Seed Bookings
        // Active Booking
        Booking::create([
            'customer_id' => 1,
            'vehicle_id' => 5, // Innova
            'start_date' => Carbon::now()->subDays(2),
            'end_date' => Carbon::now()->addDays(2),
            'price' => 3000000,
            'dp_amount' => 1000000,
            'total_paid' => 1000000,
            'status' => 'active',
            'payment_status' => 'partial',
            'pickup_km' => 11800,
            'pickup_fuel' => 100
        ]);

        // Completed Booking
        Booking::create([
            'customer_id' => 2,
            'vehicle_id' => 1, // Avanza
            'start_date' => Carbon::now()->subDays(10),
            'end_date' => Carbon::now()->subDays(7),
            'price' => 1050000,
            'total_paid' => 1050000,
            'status' => 'completed',
            'payment_status' => 'paid',
            'pickup_km' => 14500,
            'return_km' => 15000,
            'pickup_fuel' => 100,
            'return_fuel' => 90
        ]);

        // 4. Seed Maintenance for alert demo
        Maintenance::create([
            'vehicle_id' => 4, // Suzuki Ertiga
            'title' => 'Ganti Oli Terakhir',
            'date' => Carbon::now()->subMonths(6),
            'km_at_maintenance' => 39000, // Current KM is 45000 (diff 6000 > 5000) -> will trigger alert
            'cost' => 450000,
            'status' => 'completed'
        ]);
    }
}
