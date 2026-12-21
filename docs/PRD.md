# PRD — Cicilan Manager

| | |
|---|---|
| Versi | 1.0 (MVP) |
| Tanggal | 21 Desember 2026 |
| Pemilik | Hanif Almahmud Lubis |
| Status | Diimplementasikan (MVP) |

## 1. Latar belakang & masalah

Cicilan (kredit HP, motor, paylater, pinjaman, dan sejenisnya) sering dicatat di catatan HP, chat, atau galeri foto. Akibatnya:

- Sulit tahu **sisa tagihan** dan **cicilan ke berapa** yang sudah dibayar.
- **Bukti transfer** tercecer di galeri sehingga sulit dicari ketika ada sengketa dengan kreditur.
- Tidak ada **laporan** yang bisa dikirim atau dicetak (Excel/PDF) lengkap dengan bukti.

## 2. Tujuan

1. Mencatat semua cicilan beserta pembayarannya di satu tempat.
2. Melampirkan **foto bukti bayar** pada setiap pembayaran.
3. Mengunduh **laporan Excel dan PDF** per cicilan, **lengkap dengan gambar bukti**.

**Metrik sukses (MVP):** pengguna bisa mencatat satu pembayaran beserta bukti dalam waktu kurang dari 30 detik, dan laporan PDF/Excel berisi semua pembayaran beserta gambarnya.

## 3. Pengguna

- **Individu** yang memiliki satu atau lebih cicilan. Setiap akun hanya bisa melihat datanya sendiri.

## 4. Ruang lingkup

### In scope (MVP)

| ID | Fitur |
|---|---|
| F1 | Registrasi, login, dan logout (email + password) |
| F2 | CRUD cicilan: nama, kreditur, nominal per bulan, tenor (bulan), tanggal mulai, catatan |
| F3 | Dashboard: daftar cicilan, progres (bayar ke-N dari tenor), total terbayar, sisa, jatuh tempo berikutnya, status Lunas/Aktif |
| F4 | Tambah dan hapus pembayaran: tanggal, nominal, catatan, **lampiran gambar bukti** (jpg/png, maks 5 MB) |
| F5 | Lihat gambar bukti (hanya pemilik) |
| F6 | Ekspor **Excel (.xlsx)** per cicilan: ringkasan + tabel pembayaran + gambar bukti di dalam sel |
| F7 | Ekspor **PDF** per cicilan: ringkasan + tabel pembayaran + lampiran gambar bukti |

### Out of scope (sengaja ditunda)

- Bunga/denda otomatis, jadwal angsuran dengan nominal yang berbeda tiap bulan.
- Pengingat jatuh tempo (email/WhatsApp/push).
- Lebih dari satu lampiran per pembayaran, lampiran PDF, OCR bukti transfer.
- Ekspor gabungan semua cicilan, multi-mata uang, role admin, reset password lewat email.

## 5. User stories & acceptance criteria

**US1 — Mendaftar & login.** Sebagai pengguna, saya ingin punya akun agar data saya privat.
- AC: email unik, password minimal 8 karakter; setelah daftar langsung masuk ke dashboard.
- AC: semua halaman selain login/daftar mengharuskan login.

**US2 — Menambah cicilan.** Sebagai pengguna, saya ingin mencatat cicilan baru.
- AC: nama, nominal per bulan (> 0), tenor (1–360), dan tanggal mulai wajib diisi.
- AC: total tagihan = nominal per bulan × tenor (ditampilkan, tidak diinput).

**US3 — Mencatat pembayaran dengan bukti.** Sebagai pengguna, saya ingin mencatat pembayaran dan menyimpan foto bukti.
- AC: tanggal dan nominal (> 0) wajib; bukti opsional, hanya jpg/jpeg/png maksimal 5 MB.
- AC: setelah disimpan, progres dan sisa tagihan langsung ter-update.
- AC: menghapus pembayaran juga menghapus file buktinya.

**US4 — Melihat status.** Sebagai pengguna, saya ingin melihat posisi semua cicilan sekaligus.
- AC: dashboard menampilkan terbayar, sisa, ke-N/tenor, jatuh tempo berikutnya, dan status.
- AC: halaman detail menampilkan **kartu angsuran**: satu kotak per bulan tenor, kotak yang sudah tertutup pembayaran diberi cap.
- AC: status **Lunas** jika total pembayaran ≥ total tagihan.

**US5 — Mengunduh laporan.** Sebagai pengguna, saya ingin mengunduh laporan untuk arsip atau diberikan ke kreditur.
- AC: tombol "Excel" menghasilkan file `.xlsx` berisi ringkasan, tabel pembayaran, dan gambar bukti di setiap baris.
- AC: tombol "PDF" menghasilkan file `.pdf` berisi ringkasan, tabel, dan gambar bukti.

**US6 — Privasi.** Sebagai pengguna, saya tidak ingin data atau bukti saya terlihat oleh orang lain.
- AC: mengakses cicilan, pembayaran, bukti, atau ekspor milik pengguna lain menghasilkan **404**.
- AC: file bukti tidak dapat diakses lewat URL publik.

## 6. Kebutuhan non-fungsional

- **Keamanan:** password di-hash (bcrypt), CSRF di semua form, validasi server-side, file bukti disimpan di disk privat, dan otorisasi berdasarkan kepemilikan data.
- **Akurasi uang:** nominal disimpan sebagai **integer rupiah**, bukan float.
- **Kemudahan dijalankan:** cukup PHP 8.2+ dan SQLite, tanpa build frontend.
- **Responsif:** bisa dipakai dari browser HP.

## 7. Asumsi & risiko

| Asumsi / risiko | Dampak | Mitigasi |
|---|---|---|
| Nominal cicilan sama setiap bulan | Cicilan dengan nominal bervariasi tidak terwakili | Ditunda ke versi berikutnya (jadwal angsuran) |
| Pembayaran bisa parsial atau dobel | "Bulan ke-N" salah jika dihitung dari jumlah transaksi | N dihitung dari uang: `floor(terbayar / nominal per bulan)` |
| Gambar besar membuat PDF/Excel membesar | File laporan berat | Batas 5 MB per gambar; kompresi ditunda |
| SQLite untuk penggunaan personal/kecil | Kurang cocok untuk banyak pengguna bersamaan | Ganti `DB_CONNECTION` ke MySQL tanpa mengubah kode |
