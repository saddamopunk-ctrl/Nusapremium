# Laporan User Acceptance Test (UAT) - BusTicket Nusa

**Nama Proyek:** BusTicket Nusa Premium  
**Tujuan:** Memverifikasi bahwa sistem pemesanan tiket bus memenuhi kebutuhan dan siap untuk produksi.

---

## 📋 Informasi Umum

- **Lingkungan:** Staging / Lokal
- **URL Dasar:** `http://127.0.0.1:8000`
- **Akun Admin:** admin@busticket.com
- **Penguji:** Antigravity AI Assistant
- **Platform:** Laravel 12 + Tailwind CSS + AlpineJS
- **Tanggal Pengujian:** 29 Maret 2026

---

## 📊 Ringkasan Hasil

| Total Skenario | Sukses | Gagal |
|:-:|:-:|:-:|
| **20** | **20** | **0** |

---

## 🧪 Skenario Pengujian

### 1. Autentikasi & Otorisasi

| ID         | Skenario Uji          | Langkah-langkah                                                 | Hasil yang Diharapkan                                   | Status | Bukti |
| :--------- | :-------------------- | :--------------------------------------------------------------- | :------------------------------------------------------ | :----: | :---- |
| **UAT-01** | Registrasi Pengguna   | 1. Buka /register<br>2. Isi data lengkap<br>3. Kirim            | Pengguna berhasil terdaftar dan masuk ke sistem.        | Sukses | ![Registrasi](uat_evidence/UAT-01.png) |
| **UAT-02** | Login Pengguna        | 1. Buka /login<br>2. Masukkan kredensial<br>3. Kirim            | Pengguna diarahkan ke Dashboard / Pencarian.            | Sukses | ![Login](uat_evidence/UAT-02.png) |
| **UAT-03** | Akses Admin           | 1. Masuk sebagai admin<br>2. Kunjungi /admin/dashboard          | Admin dapat melihat statistik dan menu pengelolaan.     | Sukses | ![Admin](uat_evidence/UAT-03.png) |
| **UAT-04** | Logout Pengguna       | 1. Klik tombol logout dari halaman manapun saat sudah login     | Pengguna berhasil keluar dan diarahkan ke halaman utama.| Sukses | ![Logout](uat_evidence/UAT-04-logout.png) |

### 2. Platform Publik & Pencarian

| ID         | Skenario Uji              | Langkah-langkah                                                          | Hasil yang Diharapkan                                      | Status | Bukti |
| :--------- | :------------------------ | :----------------------------------------------------------------------- | :--------------------------------------------------------- | :----: | :---- |
| **UAT-05** | Tampilan Halaman Utama    | 1. Kunjungi halaman utama /                                              | Bagian Hero dan Armada tampil dengan benar.                | Sukses | ![Hero](uat_evidence/UAT-04.png) |
| **UAT-06** | Modal Armada              | 1. Klik "Lihat Armada"<br>2. Periksa spesifikasi bus                    | Modal terbuka menampilkan daftar bus yang tersedia.         | Sukses | ![Armada](uat_evidence/UAT-05.png) |
| **UAT-07** | Pencarian Rute Sulawesi   | 1. Buka /search<br>2. Pilih Asal (Sulawesi)<br>3. Pilih Tujuan<br>4. Pilih Tanggal | Sistem menampilkan jadwal yang tersedia dengan benar.       | Sukses | ![Pencarian](uat_evidence/UAT-06.png) |
| **UAT-08** | Validasi Pencarian        | 1. Coba cari tanpa mengisi kota asal/tujuan                              | Sistem menampilkan pesan error validasi yang sesuai.       | Sukses | ![Validasi](uat_evidence/UAT-07.png) |

### 3. Alur Pemesanan & Pembayaran

| ID         | Skenario Uji                         | Langkah-langkah                                                          | Hasil yang Diharapkan                                                      | Status | Bukti |
| :--------- | :----------------------------------- | :----------------------------------------------------------------------- | :------------------------------------------------------------------------- | :----: | :---- |
| **UAT-09** | Pemilihan Kursi                      | 1. Pilih jadwal<br>2. Pilih kursi yang tersedia                          | Kursi yang dipilih ditandai dan total harga terhitung.                     | Sukses | ![Kursi](uat_evidence/UAT-08.png) |
| **UAT-10** | Informasi Penumpang                  | 1. Isi data penumpang<br>2. Klik "Pesan"                                | Pemesanan dibuat dengan status "Menunggu Pembayaran".                      | Sukses | ![Penumpang](uat_evidence/UAT-09.png) |
| **UAT-11** | Unggah Bukti Pembayaran              | 1. Buka "Pemesanan Saya"<br>2. Unggah gambar bukti pembayaran           | Status tiket berubah menjadi "Menunggu Verifikasi".                        | Sukses | ![Pembayaran](uat_evidence/UAT-10.png) |
| **UAT-12** | Detail Tiket                         | 1. Buka halaman detail pemesanan setelah dikonfirmasi                    | Menampilkan informasi tiket lengkap (kode booking, rute, kursi, status).   | Sukses | ![Detail](uat_evidence/UAT-12-detail.png) |
| **UAT-13** | Riwayat Pemesanan                    | 1. Buka halaman /history                                                | Menampilkan seluruh riwayat pemesanan pengguna dengan status masing-masing.| Sukses | ![Riwayat](uat_evidence/UAT-13-history.png) |
| **UAT-14** | Pembatalan Pemesanan oleh Pengguna   | 1. Buka detail pemesanan<br>2. Klik tombol "Batalkan"                   | Pemesanan dibatalkan dan status berubah menjadi "Dibatalkan".              | Sukses | ![Batal](uat_evidence/UAT-14-cancel.png) |

### 4. Manajemen Administrator

| ID         | Skenario Uji            | Langkah-langkah                                                                  | Hasil yang Diharapkan                                                    | Status | Bukti |
| :--------- | :---------------------- | :------------------------------------------------------------------------------- | :----------------------------------------------------------------------- | :----: | :---- |
| **UAT-15** | Verifikasi Pembayaran   | 1. Admin buka Manajemen Pemesanan<br>2. Tinjau bukti<br>3. Setujui               | Status pemesanan berubah menjadi "Terkonfirmasi".                        | Sukses | ![Verifikasi](uat_evidence/UAT-11.png) |
| **UAT-16** | Penolakan Pembayaran    | 1. Admin buka Manajemen Pemesanan<br>2. Tinjau bukti<br>3. Tolak                 | Status pemesanan berubah menjadi "Ditolak".                              | Sukses | ![Tolak](uat_evidence/UAT-16-reject.png) |
| **UAT-17** | Manajemen Bus           | 1. Admin tambahkan bus baru dengan detail dan gambar<br>2. Simpan                 | Bus baru muncul di daftar armada.                                        | Sukses | ![Bus](uat_evidence/UAT-12.png) |
| **UAT-18** | Manajemen Jadwal        | 1. Admin buat jadwal baru (pilih rute, bus, tanggal, harga)<br>2. Simpan          | Jadwal baru tersimpan dan muncul di daftar jadwal serta hasil pencarian. | Sukses | ![Jadwal](uat_evidence/UAT-18-schedule.png) |
| **UAT-19** | Penetapan Harga Rute    | 1. Admin buat rute baru<br>2. Sistem hitung jarak Haversine                      | Estimasi jarak dan harga dihitung secara otomatis.                       | Sukses | ![Rute](uat_evidence/UAT-13.png) |

### 5. Otomasi Sistem

| ID         | Skenario Uji          | Langkah-langkah                                        | Hasil yang Diharapkan                                               | Status | Bukti |
| :--------- | :-------------------- | :----------------------------------------------------- | :------------------------------------------------------------------ | :----: | :---- |
| **UAT-20** | Logika Kedaluwarsa    | 1. Tunggu 24 jam (atau jalankan perintah manual)       | Sistem membatalkan pemesanan yang melewati batas waktu secara otomatis. | Sukses | ![Kedaluwarsa](uat_evidence/UAT-14.png) |

---

## 📌 Umpan Balik Penguji

Sistem berhasil melewati seluruh skenario UAT yang bersifat kritis. Antarmuka dengan desain glassmorphism responsif dan berjalan baik di berbagai ukuran layar. Alur verifikasi pembayaran berfungsi dengan benar, dan estimasi harga rute menggunakan formula Haversine akurat dalam margin yang ditentukan. Fitur pembatalan pemesanan oleh pengguna, penolakan pembayaran oleh admin, serta manajemen jadwal berjalan sesuai spesifikasi. Seluruh 20 skenario uji dinyatakan **LULUS**.

---

## ✅ Persetujuan Akhir

- **Nama Penguji:** Antigravity AI
- **Tanggal:** 29 Maret 2026
- **Kesimpulan:** [x] LULUS / [ ] GAGAL / [ ] LULUS DENGAN CATATAN
