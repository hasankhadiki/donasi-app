# 🕌 Web Donasi - Frontend Feature Requirements

Dokumen ini menjelaskan kebutuhan fitur frontend untuk aplikasi web donasi / crowdfunding.

Referensi: https://waqf.id/

Target pengguna:
- Guest (tanpa login)
- Donatur (login)

Backend:
- Laravel API
- Midtrans Payment Gateway

---

Menu utama:
- Home
- Campaigns
- Berita
- Laporan
- Login/Register / Akun

# 🎯 1. ROLE USER

## 1.1 Guest
- Bisa melihat daftar campaign
- Bisa melihat detail campaign
- Bisa melakukan donasi tanpa login
- Bisa upload bukti transfer manual
- Bisa download laporan penggunaan dana (jika tersedia) pada halaman detail campaign

## 1.2 Donatur (Login)
- Semua fitur Guest
- Bisa melihat riwayat donasi
- Bisa update profil
- Bisa update password

---

# 🏠 2. HALAMAN UTAMA (HOME)

## Fitur:
- Hero banner slider dari list campaign terbaru
- Highlight campaign urgent
- form donasi cepat (nominal, metode pembayaran, nama, nomor HP, pesan) -> lihat nomor 5 untuk detail form

API:
- GET /api/campaigns
- GET /api/campaigns/urgent

---

# 📋 3. HALAMAN LIST CAMPAIGN

## Fitur:
- List campaign (pagination)
- Search
- Filter kategori
- Filter urgent
- Sorting (terbaru, terpopuler)

Data ditampilkan:
- Thumbnail
- Judul
- Target dana
- Dana terkumpul
- Progress bar
- Sisa hari
- Jumlah donatur

API:
- GET /api/campaigns?page=1&search=...

---

# 📄 4. HALAMAN DETAIL CAMPAIGN

## Fitur:
- Banner campaign
- Judul
- Deskripsi lengkap
- Target dana
- Total terkumpul
- Progress bar
- Jumlah donatur
- Deadline
- Tombol "Donasi Sekarang"

Tab tambahan:
- List donasi terbaru
- Laporan penggunaan dana

API:
- GET /api/campaigns/{slug}
- GET /api/campaigns/{id}/donations
- GET /api/campaigns/{id}/reports

---

# 💰 5. HALAMAN DONASI

## Form Donasi:

Field:
- Nominal (preset + custom input)
- Pilih metode pembayaran:
    - Midtrans
    - Transfer Manual
- Opsi Cover Fee
- Opsi Donasi Anonim
- Pesan (optional)
- Nama (jika guest)
- Nomor HP (jika guest)

## Logic:
- Tampilkan estimasi:
    - Nominal donasi
    - Fee
    - Total pembayaran

API:
- POST /api/donations

Response:
- snap_token (jika midtrans)
- total_amount

---

# 💳 6. FLOW PEMBAYARAN MIDTRANS

1. User klik bayar
2. Snap popup muncul
3. User bayar
4. Frontend polling status donasi
5. Redirect ke halaman sukses/gagal

Polling:
- GET /api/donations/{id}

Status:
- pending
- paid
- failed

---

# 🏦 7. TRANSFER MANUAL

## Setelah buat donasi:
Tampilkan:
- Nominal transfer (termasuk kode unik)
- Nomor rekening
- Instruksi transfer

## Upload Bukti Transfer:
- Upload gambar
- Preview sebelum kirim

API:
- POST /api/donations/{id}/upload-proof

---

# ✅ 8. HALAMAN STATUS DONASI

Menampilkan:
- Status pembayaran
- Nominal
- Metode pembayaran
- Tanggal
- Tombol kembali ke campaign

Status UI:
- Pending → warna kuning
- Paid → warna hijau
- Failed → warna merah

API:
- GET /api/donations/{id}

---

# 👤 9. AUTHENTICATION

## Register
- Nama
- Email
- Nomor HP
- Alamat
- Password
- Konfirmasi password

API:
- POST /api/auth/register

## Login
- Nomor HP
- Password

API:
- POST /api/auth/login

## Forgot Password
- Input email

API:
- POST /api/auth/forgot-password

## Reset Password
- Nomor HP
- Token
- Password baru

API:
- POST /api/auth/reset-password

---

# 👤 10. AKUN DONATUR

## Menu:
- Riwayat Donasi
- Update Profil
- Update Password
- Logout

---

# 📜 11. RIWAYAT DONASI

Tampilkan:
- Campaign
- Nominal
- Status
- Tanggal
- Tombol detail

API:
- GET /api/donations/my

---

# ⚙️ 12. UPDATE PROFILE

Field:
- Nama
- Email
- Nomor HP
- Alamat

API:
- PUT /api/auth/update-profile

---

# 🔐 13. UPDATE PASSWORD

Field:
- Password lama
- Password baru
- Konfirmasi password

API:
- PUT /api/auth/update-password

---

# 📊 14. STATE MANAGEMENT (FRONTEND)

Disarankan:
- Gunakan Pinia / Vuex
- Simpan token auth
- Simpan data user
- Refresh token otomatis

---

# 🎨 15. UX YANG DISARANKAN

- Progress bar animasi
- Countdown deadline campaign
- Nominal format rupiah
- Auto refresh status setelah bayar
- Skeleton loading
- Notifikasi toast

---

# 🔒 16. VALIDASI FRONTEND

- Minimal donasi 1000
- Nomor HP valid
- Email valid
- File upload max 2MB
- Format gambar JPG/PNG

---

# 🚀 17. FUTURE ENHANCEMENT (OPTIONAL)

- Share campaign (WA, Facebook)
- Copy link
- Dark mode
- PWA support
- QRIS preview
- Invoice PDF
- Donatur leaderboard

---

# 🏁 SELESAI

Frontend ini sudah cukup untuk:

✅ Crowdfunding dasar
✅ Midtrans payment
✅ Transfer manual
✅ Guest & login
✅ Transparansi laporan
