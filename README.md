# Register-SLik

Aplikasi Manajemen Permohonan SLIK (Sistem Layanan Informasi Keuangan) berbasis Web.

## Deskripsi

Aplikasi ini dibangun untuk mempermudah proses pendaftaran, monitoring, dan pengelolaan dokumen permohonan SLIK. Dilengkapi dengan fitur validasi data (Dukcapil), upload dokumen, dan pembuatan checklist PDF otomatis.

## Fitur Unggulan

- **Manajemen User & Role**: Mendukung role Super Admin, CS (Customer Service), Admin Kredit, AO (Account Officer), dan IT.
- **Berbagai Jenis Permohonan**:
  - Konvensional (Kredit Umum)
  - Karisma (Kredit Channeling) - *Dengan sequence nomor register khusus*
  - Calon Karyawan
  - Audit Internal
  - Perusahaan (Badan Usaha)
- **Generator Nomor Register Otomatis**: Format nomor register yang dinamis sesuai jenis permohonan dan reset setiap tahun.
- **Cetak Ceklis Dokumen**: Pembuatan PDF checklist dokumen otomatis dengan dukungan **Custom Logo** (diupload oleh Super Admin).
- **Validasi & Alert**:
  - Peringatan dini (Alert) jika NIK Pemohon atau Pasangan sudah pernah terdaftar.
  - Alur validasi Dukcapil (Valid/Invalid).
- **Pengaturan Aplikasi**: Pengelolaan logo instansi via dashboard Super Admin.

## Teknologi

- **Backend**: Laravel 11
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Database**: MySQL
- **PDF Generation**: dompdf

## Instalasi

1. Clone repositori ini:
   ```bash
   git clone https://github.com/k21wangz/Register-SLik.git
   cd Register-SLik
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```

3. Konfigurasi Environment:
   Copy file `.env.example` ke `.env` dan sesuaikan pengaturan database.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Migrasi Database:
   ```bash
   php artisan migrate --seed
   ```

5. Jalankan Server:
   ```bash
   php artisan serve
   ```

## Lisensi

[MIT](https://opensource.org/licenses/MIT)
