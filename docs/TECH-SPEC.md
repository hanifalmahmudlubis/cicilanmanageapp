# Tech Spec — Cicilan Manager

## Stack

| Bagian | Pilihan | Alasan |
|---|---|---|
| Backend | Laravel 13, PHP 8.3+ | Sesuai keahlian; auth, validasi, dan storage sudah tersedia |
| DB | SQLite (default) / MySQL | Nol konfigurasi; bisa diganti lewat `.env` |
| UI | Blade + CSS polos | Tanpa Node/Vite build |
| PDF | `barryvdh/laravel-dompdf` | Render Blade → PDF, mendukung gambar |
| Excel | `phpoffice/phpspreadsheet` | Bisa menyisipkan gambar ke sel (`Drawing`) |

## Arsitektur & alur

```mermaid
flowchart LR
  B[Browser] -->|form + CSRF| R[routes/web.php<br>middleware auth]
  R --> C[Controllers]
  C -->|validate| V[Request validation]
  C -->|scoped query: user->installments| M[(SQLite<br>users / installments / payments)]
  C -->|store bukti| S[(storage/app/private/proofs)]
  C -->|Excel| X[PhpSpreadsheet]
  C -->|PDF| P[DomPDF + Blade]
  X --> S
  P --> S
```

**Otorisasi:** setiap query cicilan dimulai dari `auth()->user()->installments()`, sedangkan pembayaran diakses lewat cicilannya. Data milik orang lain menghasilkan `ModelNotFoundException` → **404**, sehingga tidak ada IDOR.

## Data model

```mermaid
erDiagram
  users ||--o{ installments : owns
  installments ||--o{ payments : has
  installments {
    bigint id
    bigint user_id FK
    string name
    string creditor "nullable"
    bigint monthly_amount "rupiah"
    int tenor_months
    date start_date
    text notes "nullable"
  }
  payments {
    bigint id
    bigint installment_id FK
    date paid_at
    bigint amount "rupiah"
    string proof_path "nullable, disk local (private)"
    text notes "nullable"
  }
```

Nilai turunan (tidak disimpan): `total = monthly_amount × tenor_months`, `paid = Σ payments.amount`, `remaining = max(total − paid, 0)`, `months_paid = min(floor(paid / monthly_amount), tenor)`, `next_due = start_date + months_paid bulan` (null jika lunas).

FK memakai `cascadeOnDelete`. Saat cicilan dihapus, file bukti dihapus terlebih dahulu di controller.

## Routes

| Method | URI | Fungsi |
|---|---|---|
| GET/POST | `/login`, `/register` | Auth (guest) |
| POST | `/logout` | Logout |
| GET | `/` | Dashboard (daftar cicilan) |
| GET/POST | `/installments/create`, `/installments` | Tambah cicilan |
| GET | `/installments/{id}` | Detail + daftar pembayaran + form bayar |
| GET/PUT | `/installments/{id}/edit`, `/installments/{id}` | Ubah cicilan |
| DELETE | `/installments/{id}` | Hapus cicilan (beserta bukti) |
| POST | `/installments/{id}/payments` | Tambah pembayaran + upload bukti |
| DELETE | `/installments/{id}/payments/{pid}` | Hapus pembayaran (beserta bukti) |
| GET | `/installments/{id}/payments/{pid}/proof` | Stream gambar bukti (pemilik saja) |
| GET | `/installments/{id}/export/excel` | Unduh .xlsx |
| GET | `/installments/{id}/export/pdf` | Unduh .pdf |

## Validasi

- Cicilan: `name` required|max:120, `creditor` nullable|max:120, `monthly_amount` required|integer|min:1, `tenor_months` required|integer|1..360, `start_date` required|date, `notes` nullable|max:1000.
- Pembayaran: `paid_at` required|date, `amount` required|integer|min:1, `proof` nullable|image|mimes:jpg,jpeg,png|max:5120 (KB), `notes` nullable|max:1000.

## Keamanan

- Bukti disimpan di disk `local` (`storage/app/private`), bukan `public`, dan hanya disajikan lewat route yang sudah dicek kepemilikannya.
- Nama file dibuat acak oleh Laravel (`store()`), bukan nama asli dari pengguna, sehingga terhindar dari path traversal.
- DomPDF memakai `isRemoteEnabled=false` (default), dan gambar di-embed sebagai data URI dari file lokal.
- Output Blade memakai `{{ }}` (auto-escape) untuk mencegah XSS.

## Testing

`php artisan test`: feature test untuk auth guard, CRUD, upload bukti, isolasi antar-pengguna (404), dan ekspor (content-type xlsx/pdf).
