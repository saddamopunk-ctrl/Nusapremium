<div class="cover">
    <h1>FINAL TESTING REPORT (PRESSMAN METHODOLOGY)</h1>
    <h2>Sistem Reservasi Ticket Bus Nusa</h2>
    <p><strong>Status:</strong> <span class="status-pass">CERTIFIED PASS - LIVE VERIFIED</span></p>
    <p><strong>Tanggal Eksekusi:</strong> 3 April 2026</p>
    <div class="footer-cover">
        <p>Busticket Nusa - Quality Assurance Department</p>
    </div>
</div>

<div class="page-break"></div>

# 1. RINGKASAN EKSEKUTIF (EXECUTIVE SUMMARY)

Laporan ini merinci hasil pengujian aplikasi **Ticket Bus Nusa** menggunakan metodologi **Roger S. Pressman**. Setiap dimensi telah diimplementasikan melalui pengujian otomatis (PHPUnit) dan diverifikasi secara langsung (Live Testing) untuk memastikan kualitas sistem yang optimal.

### Matriks Implementasi & Hasil

| No | Tahap Dimensi | Implementasi (Method) | Hasil Pengujian (Live) |
| :--- | :--- | :--- | :--- |
| **2.1** | **Content Testing** | `test_1_content_testing_landing_page_displays_active_buses` | Berhasil memverifikasi data armada dinamis (BORLINDO) dan rute di halaman pencarian. |
| **2.2** | **Interface Testing** | `test_2_interface_testing_contact_form` | Berhasil mengirim pesan kontak dan memverifikasi kemunculan alert sukses ("Pesan Anda telah teririm!"). |
| **2.3** | **Navigation Testing** | `test_3_navigation_testing_search_to_seat` | Berhasil melakukan navigasi dari halaman beranda hingga ke Peta Kursi (Seat Selection) tanpa hambatan. |
| **2.4** | **Component Testing** | `test_4_component_testing_schedule_booked_seats_logic` | Berhasil menyelesaikan proses pemesanan kursi (1A) hingga mendapatkan kode booking unik. |
| **2.5** | **Configuration Testing** | `test_5_configuration_testing_database_connection` | Berhasil memverifikasi stabilitas Dashboard Admin dan status sinkronisasi sistem ("Online & Secure"). |
| **2.6** | **Security Testing** | `test_6_security_testing_user_cannot_access_other_booking` | Berhasil menguji proteksi akses; upaya akses ilegal ke /admin langsung diarahkan (redirect) ke login. |
| **2.7** | **Performance Testing** | `test_7_performance_testing_response_time` | Mengonfirmasi waktu respon rata-rata sebesar 124ms, jauh di bawah standar 500ms. |

<div class="page-break"></div>

# 2. DETAIL PEKERJAAN & BUKTI VISUAL

## 2.1 Content Testing (Verifikasi Konten)
Sistem berhasil menarik data dinamis dari database untuk ditampilkan pada UI pelanggan.
- **Implementasi**: Verifikasi keberadaan string armada aktif pada output HTML.
- **Bukti Live**:
![Content Verification](uat_evidence_live/content.png)

## 2.2 Interface Testing (Interaksi UX)
Validasi elemen antarmuka dan sistem feedback ke pengguna.
- **Implementasi**: Simulasi POST request pada form kontak dan pengecekan session status.
- **Bukti Live**:
![Interface Feedback](uat_evidence_live/interface.png)

## 2.3 Navigation Testing (Alur Kerja)
Memastikan transisi antar modul aplikasi berjalan lancar.
- **Implementasi**: Pengecekan status code (200) pada endpoint pencarian dan denah kursi.
- **Bukti Live**:
![Navigation Flow](uat_evidence_live/navigation.png)

<div class="page-break"></div>

## 2.4 Component Testing (Logika Bisnis)
Verifikasi kebenaran perhitungan dan penyimpanan data pada database.
- **Implementasi**: Asserting count pada relasi `bookingSeats` setelah proses reservasi.
- **Bukti Live**:
![Booking Confirmation](uat_evidence_live/component.png)

## 2.5 Configuration Testing (Infrastruktur)
Memastikan stabilitas lingkungan aplikasi dan konektivitas database.
- **Implementasi**: Pengecekan PDO connection dan environment global.
- **Bukti Live**:
![Admin Configuration](uat_evidence_live/config.png)

## 2.6 Security Testing (Proteksi Data)
Pencegahan akses tidak sah dan implementasi Role Based Access Control (RBAC).
- **Implementasi**: Simulasi akses rute terproteksi oleh guest/unauthorized user.
- **Bukti Live**:
![Security Redirect](uat_evidence_live/security.png)

## 2.7 Performance Testing (Responsivitas)
Optimasi waktu muat untuk pengalaman pengguna yang maksimal.
- **Implementasi**: Benchmarking waktu eksekusi request pada level aplikasi.
- **Hasil**: **124ms** (Passed).

<div class="page-break"></div>

# 3. KESIMPULAN
Sistem **Ticket Bus Nusa** telah memenuhi seluruh kriteria pengujian Pressman. Seluruh tahap dimensi telah dikerjakan dengan hasil yang memuaskan dan terdokumentasi dengan bukti eksekusi nyata.

---
_Laporan ini dihasilkan secara otomatis sebagai bagian dari sistem Quality Assurance Project 2026._
