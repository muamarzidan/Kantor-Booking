# Kantor-Booking — Fitur Berdasarkan Halaman

Dokumen ini merangkum fitur yang sudah ada di project dengan format per halaman (page scope), termasuk role pengguna, fitur utama, dan gambaran tampilan UI.

## Ringkasan Role

- `Guest`: belum login, akses halaman auth/public.
- `User` (Authenticated + Verified): karyawan/peminjam yang mengajukan booking dan melihat riwayat.
- `Super Admin`: pengelola sistem lewat Filament (`/admin`).

---

## Halaman Public / Guest

### 1) Landing Page

- **Route/Page**: `/`
- **Role**: `Guest`, `User` (jika sudah login bisa ke dashboard)
- **Fitur**:
  - Navigasi ke login dan register.
  - Tombol cepat ke dashboard jika user sudah autentikasi.
  - Halaman informasi default Laravel starter.
- **Tampilan/UI**:
  - Layout landing modern default Laravel (light/dark aware).
  - Header kanan atas berisi tombol `Log in`, `Register`, atau `Dashboard`.
- **File utama**: `resources/views/welcome.blade.php`

### 2) Login Page

- **Route/Page**: `GET /login`, submit `POST /login`
- **Role**: `Guest`
- **Fitur**:
  - Login dengan email + password.
  - Opsi `Remember me`.
  - Rate limiting login attempt (proteksi brute-force).
  - Link ke `Forgot your password?`.
- **Tampilan/UI**:
  - Form sederhana berbasis komponen Breeze (`x-guest-layout`).
  - Validasi error per field (`email`, `password`).
- **File utama**:
  - `resources/views/auth/login.blade.php`
  - `app/Http/Requests/Auth/LoginRequest.php`

### 3) Register Page

- **Route/Page**: `GET /register`, submit `POST /register`
- **Role**: `Guest`
- **Fitur**:
  - Registrasi akun baru: name, email, password, confirm password.
  - Validasi input dan redirect ke flow user.
- **Tampilan/UI**:
  - Form register default Breeze dengan komponen input reusable.
- **File utama**: `resources/views/auth/register.blade.php`

### 4) Forgot Password Page

- **Route/Page**: `GET /forgot-password`, submit `POST /forgot-password`
- **Role**: `Guest`
- **Fitur**:
  - Request reset password via email.
  - Menampilkan status sukses/gagal pengiriman link.
- **Tampilan/UI**:
  - Form 1 field email dengan tombol `Email Password Reset Link`.
- **File utama**: `resources/views/auth/forgot-password.blade.php`

### 5) Reset Password Page

- **Route/Page**: `GET /reset-password/{token}`, submit `POST /reset-password`
- **Role**: `Guest` (pemilik token reset)
- **Fitur**:
  - Reset password menggunakan token.
  - Validasi email + password baru + konfirmasi password.
- **Tampilan/UI**:
  - Form reset dengan hidden token.
- **File utama**: `resources/views/auth/reset-password.blade.php`

---

## Halaman User (Authenticated)

### 6) Dashboard Peminjaman Aset (Main User Page)

- **Route/Page**: `GET /dashboard`
- **Role**: `User` (wajib `auth` + `verified`)
- **Fitur inti**:
  - Lihat katalog aset.
  - Ajukan peminjaman aset (booking request).
  - Cek ketersediaan lewat calendar view.
  - Filter dan pencarian aset (advanced filters).
  - Lihat notifikasi update booking (approve/reject) dan tandai dibaca.
  - Export bukti booking ke PDF.
  - Validasi konflik tanggal booking (anti double-booking).
  - Real-time availability indicator pada kartu aset.
- **Fitur pendukung**:
  - Alert sukses/error auto-hide 5 detik + tombol close manual.
  - Modal detail event kalender (style Filament-like, bukan `alert()/confirm()` browser).
  - Quick filters untuk status ketersediaan aset.
- **Tampilan/UI**:
  - Header halaman + action button.
  - Section Kalender FullCalendar (toggle show/hide, filter per aset, warna status event).
  - Grid card aset dengan badge status (tersedia/dipinjam/perbaikan/upcoming booking).
  - Modal booking + modal detail event.
  - Alert/notification berwarna (success, error, unread badge).
- **File utama**:
  - `resources/views/dashboard.blade.php`
  - `app/Http/Controllers/UserDashboardController.php`
  - `app/Http/Requests/StoreBookingRequest.php`
  - `app/Actions/Booking/CreateBookingAction.php`
  - `app/Rules/NoBookingConflict.php`

### 7) Calendar Data API (Support untuk Dashboard)

- **Route/Page**:
  - `GET /api/calendar/bookings`
  - `GET /api/calendar/assets`
- **Role**: `User` (auth + verified)
- **Fitur**:
  - Menyediakan JSON event booking untuk FullCalendar.
  - Filter event berdasarkan `asset_id`.
  - Mapping warna event berdasarkan status booking.
- **Tampilan/UI**:
  - Tidak ada halaman visual langsung; dipakai oleh widget kalender di Dashboard.
- **File utama**:
  - `app/Http/Controllers/CalendarController.php`
  - `routes/web.php`

### 8) Profile Management Page

- **Route/Page**: `GET /profile`
- **Role**: `User`
- **Fitur**:
  - Update profile info (nama, email).
  - Re-send verification email.
  - Update password.
  - Delete account (dengan konfirmasi password).
- **Tampilan/UI**:
  - 3 panel card terpisah: Profile Information, Update Password, Delete Account.
  - Modal konfirmasi hapus akun.
- **File utama**:
  - `resources/views/profile/edit.blade.php`
  - `resources/views/profile/partials/update-profile-information-form.blade.php`
  - `resources/views/profile/partials/update-password-form.blade.php`
  - `resources/views/profile/partials/delete-user-form.blade.php`

### 9) Email Verification Page

- **Route/Page**: `GET /verify-email`
- **Role**: `User` yang belum verifikasi email
- **Fitur**:
  - Prompt verifikasi email.
  - Kirim ulang email verifikasi.
- **Tampilan/UI**:
  - Halaman auth standar Laravel/Breeze.
- **File utama**:
  - `resources/views/auth/verify-email.blade.php`
  - `routes/auth.php`

---

## Halaman Admin (Filament)

### 10) Admin Login (Filament)

- **Route/Page**: `/admin/login`
- **Role**: `Super Admin`
- **Fitur**:
  - Login khusus panel admin Filament.
  - Akses panel dibatasi role `Super Admin`.
- **Tampilan/UI**:
  - Halaman login bawaan Filament, tema primary Amber.
- **File utama**:
  - `app/Providers/Filament/AdminPanelProvider.php`
  - `app/Models/User.php` (`canAccessPanel`)

### 11) Admin Dashboard

- **Route/Page**: `/admin`
- **Role**: `Super Admin`
- **Fitur**:
  - Statistik ringkas: pending bookings, total aset, aset sedang dipinjam.
  - Widget akun + info panel.
- **Tampilan/UI**:
  - Dashboard card-based khas Filament.
  - Polling widget statistik berkala (`30s`).
- **File utama**:
  - `app/Filament/Widgets/StatsOverview.php`
  - `app/Providers/Filament/AdminPanelProvider.php`

### 12) Admin Assets Page

- **Route/Page**: `/admin/assets`
- **Role**: `Super Admin`
- **Fitur**:
  - CRUD aset (nama, tipe, status, serial, deskripsi, gambar).
  - Soft delete + filter trashed.
  - Search/sort pada tabel aset.
- **Tampilan/UI**:
  - Tabel data dengan badge type/status.
  - Form input aset dengan upload gambar.
- **File utama**:
  - `app/Filament/Resources/Assets/AssetResource.php`
  - `app/Filament/Resources/Assets/Schemas/AssetForm.php`
  - `app/Filament/Resources/Assets/Tables/AssetsTable.php`

### 13) Admin Bookings Page

- **Route/Page**: `/admin/bookings`
- **Role**: `Super Admin`
- **Fitur**:
  - Lihat semua booking user.
  - Approve / Reject booking langsung dari tabel.
  - Tambah `admin_note` saat approve/reject.
  - Edit booking manual.
  - Validasi konflik booking saat create/edit di admin form.
  - Notifikasi admin internal via Filament Notification.
- **Tampilan/UI**:
  - Tabel booking dengan badge status, kolom peminjam/barang/waktu.
  - Action button per row (`Setujui`, `Tolak`, `Edit`).
  - Form booking dengan select searchable + datetime picker.
- **File utama**:
  - `app/Filament/Resources/Bookings/BookingResource.php`
  - `app/Filament/Resources/Bookings/Schemas/BookingForm.php`
  - `app/Filament/Resources/Bookings/Tables/BookingsTable.php`
  - `app/Filament/Resources/Bookings/Pages/`

---

## Fitur Sistem Lintas Halaman (Cross-page / Non-UI)

### 14) Auto Asset Status Update

- **Role terdampak**: `User`, `Super Admin`
- **Fitur**:
  - Status aset otomatis sinkron dengan booking aktif.
  - Trigger saat booking berubah status + command periodik scheduler.
- **Komponen**:
  - `app/Observers/BookingObserver.php`
  - `app/Console/Commands/UpdateAssetStatusCommand.php`
  - `routes/console.php`

### 15) Authorization & Permission

- **Role terdampak**: semua role
- **Fitur**:
  - Proteksi route user dengan middleware `auth`, `verified`.
  - Proteksi admin panel dengan role `Super Admin` (Spatie Permission).
- **Komponen**:
  - `routes/web.php`, `routes/auth.php`
  - `config/permission.php`
  - `app/Models/User.php`

### 16) PDF Export Booking

- **Role terdampak**: `User`
- **Fitur**:
  - Export dokumen booking dari dashboard.
- **Komponen**:
  - `UserDashboardController@exportPdf`
  - Dependency `barryvdh/laravel-dompdf`

---

## Route Map Singkat (Referensi Cepat)

- Public: `/`, `/login`, `/register`, `/forgot-password`, `/reset-password/{token}`
- User: `/dashboard`, `/profile`, `/verify-email`, `/api/calendar/*`
- Admin: `/admin`, `/admin/assets`, `/admin/bookings`

---

## Catatan Scozpe

Dokumen ini hanya mencakup fitur yang **sudah ada di codebase saat ini**. Fitur enhancement lain yang belum diimplementasikan belum dimasukkan ke daftar halaman di atas.
