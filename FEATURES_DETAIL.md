# 🚗 Bekendara - Fleet Management System

Bekendara adalah platform operasional rental dan armada kendaraan yang membantu owner mengelola booking, maintenance, kendaraan, dan histori armada dalam satu sistem yang sederhana dan mudah digunakan.

## 🌟 Fitur Utama

### 1. 📋 Manajemen Armada (Vehicle)
*   **Inventaris Lengkap**: Mencatat data teknis armada (Brand, Tipe, Transmisi, Bahan Bakar, Kapasitas Kursi).
*   **Audit Legalitas**: Pemantauan masa berlaku Pajak dan STNK dengan indikator warna (Active, Expiring Soon, Expired).
*   **Galeri Visual**: Menampilkan foto unit dari 4 sisi (Depan, Kiri, Kanan, Belakang) dengan fitur **Lightbox** untuk tampilan full-screen.
*   **Monitoring Odometer**: Melacak kilometer unit secara real-time yang terintegrasi dengan jadwal servis.
*   **Status Unit**: Indikator status otomatis (Available, Rented, Maintenance, Inactive).

### 2. 👥 Manajemen Pelanggan (Customer)
*   **Database Terpusat**: Menyimpan data identitas lengkap (Nama, No. HP/WA, Alamat).
*   **Verifikasi Dokumen**: Fitur upload foto KTP dan SIM dengan preview langsung.
*   **Sistem Blacklist**: Menandai pelanggan bermasalah untuk mencegah risiko penyewaan di masa depan.
*   **Profil & Riwayat**: Halaman profil detail yang menampilkan statistik transaksi dan riwayat sewa per pelanggan.

### 3. 📅 Manajemen Transaksi (Booking)
*   **Smart Booking Form**: 
    *   **Live Price Calculator**: Menghitung total biaya otomatis berdasarkan tarif harian dan durasi sewa.
    *   **Quick Add Customer**: Tambah data pelanggan baru langsung dari form booking tanpa pindah menu.
*   **Sistem Pickup (Serah Terima)**:
    *   Pencatatan Odometer dan Level BBM saat keluar.
    *   Dokumentasi foto kondisi unit (4 sisi) saat unit diserahkan.
    *   Audit staff yang menyerahkan unit.
*   **Sistem Return (Pengembalian)**:
    *   **Strict Payment**: Unit tidak bisa dikembalikan jika status pembayaran belum lunas.
    *   **Penalty Tracking**: Pencatatan denda (kerusakan/keterlambatan) dengan alasan wajib diisi.
    *   **Auto-Update Gallery**: Foto kondisi saat kembali otomatis mengupdate foto master di menu Armada.
*   **Perpanjang Sewa (Extend)**: Menambah durasi sewa yang sedang berjalan dengan kalkulasi biaya tambahan otomatis.
*   **Invoice Profesional**: Generasi invoice PDF instan dengan branding perusahaan dan rincian biaya lengkap.

### 4. 🛠 Manajemen Perawatan (Maintenance)
*   **Log Servis Berkala**: Mencatat setiap kegiatan perawatan (Ganti Oli, Service Rutin, Ganti Ban, dll).
*   **Smart Odometer Sync**: Saat status servis "Selesai", sistem otomatis memperbarui kilometer terakhir pada data master Armada.
*   **Alert Maintenance**: Sistem memberikan peringatan jika unit sudah mencapai batas interval kilometer untuk servis berikutnya.

### 5. 📊 Sistem Pelaporan (Reports)
Seluruh laporan tersedia dalam format tampilan web dan ekspor langsung ke **PDF Profesional**:
*   **Laporan Keuangan**: Ringkasan Pendapatan vs Pengeluaran (Laba/Rugi) berdasarkan periode tertentu.
*   **Laporan Kendaraan**: Statistik performa setiap unit (Berapa kali disewa, total profit yang dihasilkan per unit).
*   **Laporan Maintenance**: Rekapitulasi biaya dan riwayat perbaikan armada.

### 6. ⚙️ Pengaturan Global (Settings)
*   **Identitas Rental**: Kelola Nama Rental, Alamat, No. Telepon, dan Email Support.
*   **Custom Branding**: Upload Logo Rental yang akan muncul secara otomatis pada Kop Surat Invoice dan seluruh Laporan PDF.
*   **Footer Note**: Atur catatan kaki/term & conditions yang muncul pada setiap cetakan dokumen.

---

## 🛠 Teknologi yang Digunakan
*   **Framework**: Laravel 7
*   **Frontend**: Materialize Admin Template (Bootstrap 5 based)
*   **Database**: MySQL
*   **Library Utama**:
    *   **DomPDF**: Untuk pembuatan dokumen PDF.
    *   **GLightbox**: Untuk galeri foto interaktif.
    *   **DataTables**: Untuk manajemen tabel data besar dengan fitur server-side.
    *   **Select2 & Daterangepicker**: Untuk input data yang user-friendly.

---
*© 2026 Bekendara - Kelola Armada Tanpa Ribet.*