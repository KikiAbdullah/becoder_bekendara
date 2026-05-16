# Fleetora — Full Product Requirements Document (PRD)

Version: 1.0
Status: Draft MVP
Platform: Web-Based
Architecture: Monolith Modular
Target Stack:

-   Laravel 7
-   PHP 7.4
-   MariaDB
-   Blade Template
-   Bootstrap/AdminLTE

---

# 1. Executive Summary

Fleetora adalah sistem rental mobil dan motor berbasis web yang dirancang untuk membantu owner rental mengelola operasional armada secara sederhana, cepat, dan minim human error.

Sistem ini fokus pada:

-   booking kendaraan
-   manajemen armada
-   maintenance kendaraan
-   histori kendaraan
-   inspeksi kendaraan
-   reminder otomatis
-   monitoring kendaraan
-   laporan operasional

Fleetora bukan ERP kompleks.
Produk ini dibuat untuk:

> mengurangi kekacauan operasional bisnis rental kendaraan.

---

# 2. Product Vision

Menjadi platform operasional rental kendaraan yang:

-   mudah digunakan
-   cepat dipelajari
-   stabil untuk operasional harian
-   membantu owner mengontrol armada
-   meminimalkan kendaraan rusak karena maintenance terlambat
-   mempermudah audit kendaraan

---

# 3. Product Goals

## 3.1 Business Goals

-   Mengurangi proses manual operasional rental
-   Mengurangi kendaraan overdue maintenance
-   Mengurangi konflik kerusakan kendaraan
-   Mempermudah monitoring kendaraan
-   Meningkatkan efisiensi armada
-   Menjadi fondasi SaaS rental management

---

## 3.2 User Goals

### Owner Rental

-   Mengetahui status semua kendaraan
-   Mengetahui kendaraan yang sedang disewa
-   Tidak lupa maintenance
-   Mengetahui pemasukan dan pengeluaran
-   Memiliki histori kendaraan lengkap

### Staff Operasional

-   Membuat booking lebih cepat
-   Mengurangi double booking
-   Mempermudah serah terima kendaraan
-   Mempermudah inspeksi kendaraan

---

# 4. Non Goals

Fitur berikut tidak termasuk MVP:

-   AI predictive maintenance
-   Machine learning analytics
-   Dynamic pricing
-   Marketplace kendaraan
-   IoT engine cut-off
-   Payroll driver
-   ERP accounting lengkap
-   Multi-company ecosystem
-   Insurance automation penuh
-   Advanced telemetry

---

# 5. User Persona

# Persona 1 — Owner Rental Kecil

## Karakteristik

-   Memiliki 5–20 kendaraan
-   Operasional masih manual
-   Banyak menggunakan WhatsApp
-   Tidak memiliki tim IT
-   Membutuhkan sistem sederhana

## Pain Points

-   Lupa jadwal maintenance
-   Sulit tracking kendaraan
-   Histori kendaraan berantakan
-   Sering double booking
-   Tidak tahu profit kendaraan

---

# Persona 2 — Owner Rental Menengah

## Karakteristik

-   Memiliki 20–100 kendaraan
-   Memiliki staff operasional
-   Membutuhkan laporan rutin
-   Membutuhkan kontrol armada

## Pain Points

-   Kendaraan idle
-   Biaya maintenance membengkak
-   Sulit audit kerusakan
-   Sulit monitoring armada

---

# Persona 3 — Staff Operasional

## Karakteristik

-   Mengelola booking
-   Serah terima kendaraan
-   Input data kendaraan
-   Tidak terlalu teknis

## Pain Points

-   Form terlalu rumit
-   Banyak pencatatan manual
-   Sulit mencari histori kendaraan

---

# 6. Product Philosophy

Fleetora dibuat berdasarkan prinsip:

## 6.1 Simplicity First

Sistem harus mudah digunakan bahkan oleh owner non-teknis.

---

## 6.2 Operational Speed

Operasional harus dapat dilakukan dengan cepat.

---

## 6.3 Minimize Human Error

Sistem membantu owner mengurangi kesalahan operasional.

---

## 6.4 Clear Status Visibility

Status kendaraan harus terlihat jelas.

---

## 6.5 Mobile Friendly

Mayoritas owner akan membuka dashboard dari HP.

---

# 7. User Roles

# 7.1 Owner

## Permissions

-   Full access dashboard
-   Vehicle management
-   Booking management
-   Customer management
-   Maintenance management
-   Financial reports
-   Settings
-   User management

---

# 7.2 Staff

## Permissions

-   Booking management
-   Vehicle pickup
-   Vehicle return
-   Vehicle inspection
-   Customer input

---

# 7.3 Mechanic (Optional)

## Permissions

-   View maintenance tasks
-   Update maintenance status
-   Add maintenance logs

---

# 8. System Modules

# 8.1 Dashboard Module

# 8.2 Vehicle Management Module

# 8.3 Booking Management Module

# 8.4 Customer Management Module

# 8.5 Vehicle Inspection Module

# 8.6 Maintenance Management Module

# 8.7 Financial Summary Module

# 8.8 Tracking Module

# 8.9 Notification Module

# 8.10 Settings Module

---

# 9. Dashboard Module

# Objective

Menampilkan kondisi operasional bisnis secara cepat.

---

# Features

## 9.1 Vehicle Status Cards

Menampilkan:

-   Total kendaraan
-   Kendaraan tersedia
-   Kendaraan disewa
-   Kendaraan maintenance
-   Kendaraan overdue

---

## 9.2 Financial Summary

Menampilkan:

-   Pemasukan hari ini
-   Pemasukan bulan ini
-   Pengeluaran maintenance
-   Total booking aktif

---

## 9.3 Upcoming Reminders

Menampilkan:

-   Servis mendekat
-   Pajak hampir habis
-   STNK hampir expired

---

## 9.4 Recent Activities

Menampilkan:

-   Booking terbaru
-   Kendaraan kembali
-   Maintenance selesai
-   Damage report terbaru

---

# 10. Vehicle Management Module

# Objective

Mengelola seluruh data kendaraan.

---

# Features

## 10.1 Vehicle List

Menampilkan:

-   Plat nomor
-   Merk
-   Tipe
-   Tahun
-   Status
-   Kilometer

---

## 10.2 Add Vehicle

Input:

-   Plat nomor
-   Merk
-   Tipe
-   Tahun
-   Warna
-   Nomor mesin
-   Nomor rangka
-   Kilometer awal

---

## 10.3 Vehicle Status

Status kendaraan:

-   Available
-   Rented
-   Maintenance
-   Inactive

---

## 10.4 Vehicle Documents

Dokumen:

-   STNK
-   Pajak
-   Asuransi

---

## 10.5 Vehicle Gallery

Media:

-   Foto kendaraan
-   Foto kerusakan

---

## 10.6 Vehicle History

Menampilkan:

-   Histori booking
-   Histori maintenance
-   Histori kerusakan
-   Histori inspeksi

---

# 11. Booking Management Module

# Objective

Mengelola seluruh transaksi rental.

---

# Features

## 11.1 Create Booking

Input:

-   Customer
-   Kendaraan
-   Tanggal mulai
-   Tanggal selesai
-   Harga
-   Deposit
-   Catatan

---

## 11.2 Booking Validation

Sistem otomatis memvalidasi:

-   Kendaraan tersedia
-   Kendaraan tidak maintenance
-   Kendaraan tidak overdue

---

## 11.3 Booking Status

Status:

-   Pending
-   Active
-   Completed
-   Cancelled

---

## 11.4 Booking Calendar

Menampilkan jadwal kendaraan.

---

## 11.5 Vehicle Pickup

Checklist:

-   Foto kendaraan
-   Kilometer awal
-   BBM awal
-   Kondisi kendaraan

---

## 11.6 Vehicle Return

Checklist:

-   Kilometer akhir
-   BBM akhir
-   Foto kendaraan terbaru
-   Kerusakan baru
-   Denda
-   Overtime

---

## 11.7 Auto Vehicle Status Update

Saat booking aktif:

-   vehicle → rented

Saat booking selesai:

-   vehicle → available

Jika overdue maintenance:

-   vehicle → maintenance

---

# 12. Customer Management Module

# Objective

Mengelola data customer.

---

# Features

## 12.1 Customer Data

Data:

-   Nama
-   Nomor HP
-   Alamat
-   Nomor KTP
-   Nomor SIM
-   Foto KTP
-   Foto SIM

---

## 12.2 Customer History

Menampilkan:

-   Histori rental
-   Histori kerusakan
-   Total transaksi

---

## 12.3 Blacklist Customer

Owner dapat memblokir customer.

---

## 12.4 Customer Notes

Catatan internal customer.

---

# 13. Vehicle Inspection Module

# Objective

Mengurangi konflik kerusakan kendaraan.

---

# Features

## 13.1 Before Rental Inspection

Input:

-   Foto depan
-   Foto belakang
-   Foto samping
-   Catatan kerusakan

---

## 13.2 After Rental Inspection

Input:

-   Foto terbaru
-   Kerusakan baru
-   Estimasi biaya

---

## 13.3 Damage Report

Data:

-   Jenis kerusakan
-   Lokasi kerusakan
-   Foto kerusakan
-   Biaya estimasi

---

# 14. Maintenance Management Module

# Objective

Mengelola maintenance kendaraan.

---

# Maintenance Types

## 14.1 Kilometer-Based

Contoh:

-   Ganti oli tiap 5000 KM
-   Tune up tiap 10000 KM
-   Ban tiap 40000 KM

---

## 14.2 Time-Based

Contoh:

-   Pajak tahunan
-   Servis berkala

---

# Features

## 14.3 Maintenance Rules

Owner dapat menentukan:

-   jenis maintenance
-   interval kilometer
-   interval waktu

---

## 14.4 Maintenance Reminder

Sistem otomatis memberi reminder.

---

## 14.5 Maintenance Status

Status:

-   Normal
-   Due Soon
-   Overdue

---

## 14.6 Maintenance Logs

Data:

-   Tanggal
-   Kendaraan
-   Jenis maintenance
-   Biaya
-   Catatan

---

## 14.7 Booking Restriction

Kendaraan overdue maintenance:

-   tidak bisa dibooking

---

# 15. Financial Summary Module

# Objective

Memberikan gambaran finansial sederhana.

---

# Features

## 15.1 Income Summary

Menampilkan:

-   Pendapatan harian
-   Pendapatan bulanan

---

## 15.2 Expense Summary

Menampilkan:

-   Maintenance
-   Operasional

---

## 15.3 Vehicle Profitability

Menampilkan:

-   Kendaraan paling profitable
-   Kendaraan paling boros

---

# 16. Tracking Module

# Objective

Monitoring kendaraan sederhana.

---

# Features

## 16.1 Last Known Location

Menampilkan lokasi terakhir kendaraan.

---

## 16.2 Vehicle Status

Status:

-   Online
-   Offline
-   Active

---

## 16.3 Tracking Alerts

Alert:

-   Keluar area
-   Offline terlalu lama

---

# 17. Notification Module

# Objective

Mengurangi komunikasi manual.

---

# Channels

## 17.1 WhatsApp

## 17.2 Email (Optional)

---

# Notifications

## 17.3 Booking Confirmation

## 17.4 Reminder Pengembalian

## 17.5 Reminder Maintenance

## 17.6 Reminder Pajak

## 17.7 Invoice Reminder

---

# 18. Settings Module

# Features

## 18.1 Company Settings

-   Nama perusahaan
-   Logo
-   Kontak
-   Alamat

---

## 18.2 Role Management

-   Owner
-   Staff
-   Mechanic

---

## 18.3 Notification Settings

Pengaturan reminder.

---

# 19. Core User Flows

# 19.1 Booking Flow

```text
Pilih customer
↓
Pilih kendaraan
↓
Pilih tanggal rental
↓
Sistem validasi kendaraan
↓
Booking dibuat
```

---

# 19.2 Vehicle Pickup Flow

```text
Booking aktif
↓
Checklist kendaraan
↓
Foto kendaraan
↓
Input kilometer awal
↓
Kendaraan keluar
```

---

# 19.3 Vehicle Return Flow

```text
Kendaraan kembali
↓
Input kilometer akhir
↓
Foto kendaraan
↓
Input kerusakan
↓
Sistem cek maintenance
↓
Selesai
```

---

# 19.4 Maintenance Flow

```text
KM kendaraan bertambah
↓
Threshold maintenance tercapai
↓
Reminder maintenance muncul
↓
Status kendaraan overdue
↓
Booking diblokir
↓
Maintenance selesai
↓
Kendaraan aktif kembali
```

---

# 20. Database Design

# Core Tables

```text
users
roles
role_user
vehicles
vehicle_documents
vehicle_images
customers
customer_documents
bookings
booking_payments
vehicle_inspections
vehicle_damages
maintenances
maintenance_rules
maintenance_logs
expenses
tracking_logs
notifications
activity_logs
```

---

# 21. Technical Architecture

# Architecture Style

Monolith Modular Architecture

---

# Backend Stack

-   Laravel 7
-   PHP 7.4
-   REST API
-   Eloquent ORM

---

# Frontend Stack

-   Blade Template
-   Bootstrap 4
-   AdminLTE
-   jQuery

---

# Database

-   MariaDB

---

# Queue System

Laravel Queue

Digunakan untuk:

-   WhatsApp notification
-   Email notification
-   Background jobs

---

# Scheduler

Laravel Scheduler

Digunakan untuk:

-   Reminder maintenance
-   Reminder pajak
-   Reminder booking

---

# File Storage

Digunakan untuk:

-   Foto kendaraan
-   Damage report
-   Dokumen customer

Storage:

-   local storage
-   S3 compatible storage

---

# Authentication

-   Laravel Auth
-   Session authentication
-   Role-based access

---

# 22. UI/UX Principles

# Principles

## 22.1 Fast Access

Dashboard harus cepat dipahami.

---

## 22.2 Minimal Clicks

Operasional harus minim klik.

---

## 22.3 Clear Status Visibility

Status kendaraan harus jelas.

---

## 22.4 Mobile Friendly

Harus nyaman dibuka dari HP.

---

# UI Guidelines

## Gunakan

-   Card dashboard sederhana
-   Tabel jelas
-   Badge status warna jelas
-   Form pendek

---

## Hindari

-   Dashboard terlalu ramai
-   Chart berlebihan
-   Nested menu kompleks

---

# 23. Security Requirements

# Requirements

## Password Hashing

Menggunakan bcrypt.

---

## CSRF Protection

Menggunakan Laravel CSRF middleware.

---

## Validation

Semua input wajib tervalidasi.

---

## Activity Logging

Mencatat:

-   siapa melakukan apa
-   kapan

---

## Soft Delete

Untuk menghindari kehilangan data.

---

# 24. Performance Requirements

# Requirements

## Dashboard Load

< 3 detik

---

## Pagination

Semua tabel besar wajib pagination.

---

## Image Optimization

Upload gambar dikompres.

---

## Database Indexing

Index wajib pada:

-   booking dates
-   vehicle status
-   maintenance status
-   customer phone

---

# 25. Suggested Laravel Packages

# Permissions

## spatie/laravel-permission

---

# Activity Log

## spatie/laravel-activitylog

---

# Backup

## spatie/laravel-backup

---

# Image Processing

## intervention/image

---

# 26. Deployment Recommendation

# Recommended Server

## VPS Minimum

-   2 CPU
-   4 GB RAM
-   80 GB SSD

---

# Recommended Stack

-   Nginx
-   PHP-FPM
-   MariaDB
-   Supervisor
-   Redis (optional)

---

# Backup Strategy

## Daily

-   database backup
-   uploaded files backup

---

# 27. KPI & Success Metrics

# Operational Metrics

-   Pengurangan overdue maintenance
-   Pengurangan double booking
-   Pengurangan konflik kerusakan

---

# Business Metrics

-   Total booking
-   Kendaraan aktif
-   Repeat customer
-   Monthly revenue

---

# 28. Product Roadmap

# Phase 1 — MVP

## Features

-   Dashboard
-   Vehicle management
-   Booking management
-   Customer management
-   Maintenance management
-   Vehicle inspection
-   Financial summary
-   WhatsApp reminder

---

# Phase 2

## Features

-   Mobile app
-   Realtime tracking
-   GPS integration
-   E-signature

---

# Phase 3

## Features

-   Advanced analytics
-   Customer scoring
-   AI damage detection

---

# Phase 4

## Features

-   IoT integration
-   Predictive maintenance
-   Enterprise multi-branch

---

# 29. Risks & Mitigation

# Risk 1 — Feature Creep

## Mitigation

Fokus pada fitur operasional inti.

---

# Risk 2 — Dashboard Terlalu Kompleks

## Mitigation

Prioritaskan kesederhanaan.

---

# Risk 3 — Human Error

## Mitigation

Gunakan validasi dan checklist.

---

# Risk 4 — Data Kendaraan Tidak Konsisten

## Mitigation

Wajibkan inspeksi kendaraan.

---

# 30. Final Product Direction

Fleetora bukan dibuat untuk menjadi software rental paling kompleks.

Fleetora dibuat untuk:

-   membantu owner rental bekerja lebih tenang
-   mengurangi kekacauan operasional
-   menjaga kesehatan armada
-   mempermudah monitoring kendaraan
-   mempercepat operasional harian

Fokus utama sistem:

-   cepat
-   simpel
-   stabil
-   jelas
-   minim human error
