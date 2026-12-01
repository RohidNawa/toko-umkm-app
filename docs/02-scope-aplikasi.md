# Penentuan Scope Aplikasi Skripsi (1 Semester): TokoKita

**Referensi:** [01-deskripsi-sistem.md](file:///d:/laragon/www/toko-umkm-app/docs/01-deskripsi-sistem.md)  
**Stack Teknologi:** Laravel 10 (PHP 8.1+) & MySQL 8.0+  
**Dokumen:** `02-scope-aplikasi.md`

---

## 1. Tujuan & Prinsip Penentuan Scope

Berdasarkan analisis kebutuhan pada dokumen `01-deskripsi-sistem.md`, cakupan sistem penuh sebuah *marketplace* memiliki banyak fitur lanjutan. Untuk memastikan aplikasi **TokoKita** memiliki **bobot teknis dan kompleksitas bisnis yang layak untuk skripsi S1** sekaligus **realistis diselesaikan dalam 1 semester (16 minggu efektif)** oleh pengembang tunggal, penetapan *scope* mengikuti prinsip berikut:

1. **Kedalaman pada Proses Inti (Core Complexity):** Mempertahankan kompleksitas rekayasa perangkat lunak yang kuat—yaitu arsitektur *multi-vendor* (*order splitting*), integritas transaksi ACID (`DB::transaction` + `lockForUpdate`), kartu stok otomatis (*stock ledger*), sistem saldo *escrow* & pencairan dana, manajemen varian/diskon, serta siklus pesanan & komplain.
2. **Kekayaan Modul Pelaporan (Business Intelligence untuk UMKM):** Mengimplementasikan **12 jenis laporan** (melebihi syarat minimal 10 laporan) dalam kombinasi format **Dashboard KPI interaktif, Grafik visual, Cetak/PDF, dan Excel (`.xlsx`)**.
3. **Kontrol Ketergantungan Eksternal:** Menggunakan mode *sandbox* untuk *payment gateway* dan data referensi ongkos kirim berbasis tabel wilayah lokal agar pengembangan dan pengujian tidak terhambat biaya API pihak ketiga.
4. **Menghindari Feature Creep:** Fitur di luar jalur utama transaksi, operasional toko, dan pelaporan dikeluarkan secara eksplisit (*Out-of-Scope*).

---

## 2. Scope Modul Pengelolaan Sistem (In-Scope)

Seluruh modul berikut **wajib dibangun** dan memiliki alur pengelolaan yang saling terintegrasi:

### 2.1 Modul Autentikasi, Otorisasi & Profil (`MOD-01`)
- Registrasi pengguna umum, verifikasi email, login, *reset password* (berbasis Laravel Breeze/Fortify yang disesuaikan).
- RBAC (*Role-Based Access Control*) untuk 3 peran terautentikasi: `customer` (Pembeli), `seller` (Pemilik Toko), dan `admin` (Administrator Platform).
- Isolasi data ketat antar-toko menggunakan *Laravel Middleware* dan *Policy* (`StorePolicy`, `ProductPolicy`, `OrderPolicy`).
- Pengelolaan multi-alamat pengiriman pembeli (alamat utama/cadangan) berbasis provinsi/kota/kecamatan.

### 2.2 Modul Onboarding & Pengelolaan Toko UMKM (`MOD-02`)
- Pendaftaran toko UMKM oleh pengguna terverifikasi (1 pengguna maksimal 1 toko) dengan data profil, alamat asal pengiriman, dan rekening bank pencairan dana.
- Alur persetujuan pembukaan toko oleh Admin (`pending` -> `approved` / `rejected` dengan catatan alasan).
- Pengelolaan profil toko (logo, banner, deskripsi, jam operasional), tombol **Buka / Tutup Sementara**, serta penonaktifan toko (*suspend*) oleh Admin.
- Aktivasi jasa kurir yang didukung masing-masing toko dari daftar kurir master.

### 2.3 Modul Katalog, Varian, Promo & Kartu Stok (`MOD-03`)
- Manajemen kategori produk **2 tingkat** (Kategori Induk dan Sub-Kategori) oleh Admin.
- Manajemen produk oleh Pemilik Toko: CRUD, *soft delete*, status (Aktif / Draft / Arsip), SKU, berat (gram), multi-foto (maks. 5 gambar + penentuan *thumbnail*), serta penentuan **ambang batas stok minimum (*low stock threshold*)**.
- **Varian Produk (1–2 atribut, misal Ukuran & Warna):** Setiap varian memiliki SKU, harga, dan stok tersendiri; produk tanpa varian tetap berjalan mulus melalui struktur varian default atau mode tunggal.
- **Manajemen Diskon / Promo Produk:** Pemilik toko dapat menetapkan harga promo atau persentase diskon dengan **rentang tanggal berlaku** (`promo_start_at` – `promo_end_at`) yang aktif/nonaktif otomatis sesuai waktu sistem.
- **Kartu Stok Otomatis (`stock_movements`):** Setiap perubahan stok (tambah stok manual/restock, pengurangan saat *checkout*, pengembalian saat batal/kedaluwarsa) tercatat lengkap dengan referensi transaksi dan saldo stok sebelum–sesudah.
- Etalase publik dengan pencarian kata kunci, filter kategori, rentang harga, lokasi kota toko, rating, serta pengurutan (terbaru, terlaris, harga terendah/tertinggi).

### 2.4 Modul Keranjang Multi-Toko & Checkout Atomik (`MOD-04`)
- Keranjang belanja mengelompokkan item berdasarkan toko asal, mendukung pemilihan centang (*selective checkout*), perubahan kuantitas, dan validasi agar pemilik toko tidak dapat membeli produknya sendiri.
- **Multi-Vendor Order Splitting:** Saat *checkout* lintas toko, sistem membuat 1 *Payment Group* (total tagihan gabungan) yang membungkus N *Order* terpisah per toko.
- **Kalkulasi Ongkos Kirim Terstruktur:** Pemilihan alamat tujuan dan layanan kurir per toko dengan tarif dihitung berdasarkan kota asal toko, kota tujuan pembeli, layanan kurir, dan total berat paket (pembulatan kilogram).
- **Reservasi Stok Atomik:** Saat pesanan dibuat, sistem mengunci baris stok (`lockForUpdate()`) dalam transaksi database, memvalidasi ulang status toko/produk/promo, dan mengurangi stok secara langsung untuk mencegah *overselling*.

### 2.5 Modul Pembayaran, Escrow Saldo & Pencairan Dana (`MOD-05`)
- **Integrasi Payment Gateway (Midtrans Snap Sandbox):** Pembayaran Virtual Account, QRIS, atau e-Wallet dengan *payment token*, batas waktu kedaluwarsa (24 jam), serta *webhook endpoint* yang memverifikasi *signature key* dan menjamin idempotensi.
- **Opsi Alternatif Transfer Bank Manual (Verifikasi Admin):** Disediakan sebagai *fallback* pengujian lokal apabila mode *gateway* tidak dipakai (pembeli mengunggah bukti transfer, Admin menyetujui/menolak).
- **Escrow & Buku Besar Saldo Toko (`store_balance_ledgers`):**
  - Saat pembayaran lunas, dana dicatat sebagai dana tertahan (*pending/escrow*).
  - Saat pesanan berstatus `completed`, sistem memotong komisi/biaya admin platform (persentase dikonfigurasi oleh Admin, misal 2% atau 0% sesuai setting) dan memindahkan nominal bersih ke **Saldo Dapat Ditarik (*Available Balance*)**.
- **Manajemen Penarikan Dana (*Withdrawal/Payout*):** Pemilik toko mengajukan penarikan saldo ke rekening terdaftar; Admin memverifikasi, memproses transfer, dan menginput nomor referensi/bukti transfer.

### 2.6 Modul Operasional Pesanan, Pengiriman & Komplain (`MOD-06`)
- Siklus hidup pesanan lengkap: `pending_payment` -> `paid` -> `processing` -> `shipped` -> `completed`, serta jalur `cancelled`, `complained`, dan `refunded`.
- **Operasional Penjual:** Terima & kemas pesanan, cetak **Faktur/Invoice PDF** dan **Label Pengiriman PDF**, input nama kurir & nomor resi, serta penolakan pesanan sebelum kirim (wajib alasan; stok kembali otomatis).
- **Otomatisasi Penjadwalan (`Laravel Scheduler`):**
  - Pembatalan otomatis pesanan `pending_payment` yang melewati batas waktu bayar + pengembalian stok.
  - Penyelesaian otomatis pesanan `shipped` setelah melewati batas waktu tunggu konfirmasi pembeli (misal 7 hari tanpa komplain).
- **Modul Komplain & Retur Sederhana:** Pembeli dapat mengajukan komplain pada pesanan `shipped` sebelum selesai dengan memilih jenis kendala, deskripsi, dan unggahan foto bukti; Penjual merespons dan Admin dapat memutuskan penyelesaian (`selesai untuk toko` atau `refund ke pembeli`).

### 2.7 Modul Ulasan, Rating & Notifikasi (`MOD-07`)
- Rating (1–5 bintang) dan ulasan produk (beserta foto opsional) hanya dapat dikirim oleh pembeli dengan pesanan berstatus `completed`.
- Penjual dapat memberi 1 balasan resmi per ulasan; rata-rata rating produk dan toko diperbarui otomatis.
- Notifikasi *in-app* (ikon lonceng pada header menggunakan Laravel Database Notifications) untuk perubahan status pesanan, pesanan baru, stok menipis, dan status pencairan dana, ditambah email notifikasi untuk peristiwa utama (verifikasi akun, pembayaran berhasil, resi terbit).

### 2.8 Modul Administrasi Platform (`MOD-08`)
- Verifikasi pengajuan toko baru & manajemen status toko (*active* / *suspended*).
- Manajemen pengguna (blokir/aktifkan akun).
- Manajemen data master: Kategori produk (2 level), Kurir & Tarif Ongkos Kirim per kota/zona, serta Pengaturan Global Platform (nama platform, persentase biaya admin, jam kedaluwarsa bayar, hari konfirmasi otomatis).
- Moderasi produk/ulasan bermasalah serta penanganan sengketa komplain dan persetujuan *payout*.

---

## 3. Daftar Fitur Out-of-Scope (Dikeluarkan dari Scope 1 Semester)

Untuk menjaga fokus dan ketepatan jadwal 1 semester, fitur berikut **tidak termasuk** dalam implementasi:
1. Aplikasi *mobile native* (Android/iOS) maupun API penuh untuk aplikasi seluler terpisah.
2. Fitur *live chat* berbasis WebSocket antara pembeli dan penjual.
3. Integrasi API *live-tracking* kurir otomatis dan pemanggilan *auto-pickup* logistik berbayar.
4. Sistem rekomendasi produk berbasis *Machine Learning* / AI atau pencarian berbasis Elasticsearch.
5. Dukungan multi-bahasa (selain Bahasa Indonesia) dan multi-mata uang (selain `IDR`).
6. Sistem akuntansi akrual penuh (jurnal umum, buku besar neraca, perhitungan pajak PPN/PPh otomatis).
7. Fitur *flash sale* berskala tinggi dengan *queue* terdistribusi, *voucher* bertumpuk kompleks, atau program afiliasi/reseller.

---

## 4. Scope Modul Pelaporan & Analitik (12 Jenis Laporan)

Sesuai kebutuhan minimal 10 jenis laporan dalam beragam format, TokoKita mengimplementasikan **12 jenis laporan terstruktur** (9 laporan operasional & bisnis untuk Pemilik Toko UMKM + 3 laporan pengawasan eksekutif untuk Admin Platform) ditambah **2 dokumen cetak operasional**.

### 4.1 Tabel Spesifikasi 12 Laporan Utama

| Kode | Nama Laporan | Pengguna | Format Output | Metrik / Kolom Utama & Filter |
|---|---|---|---|---|
| `LAP-01` | **Dashboard KPI & Ringkasan Kinerja Toko** | Pemilik Toko | **Dashboard Web + Grafik Interaktif** (Line Chart & Donut Chart) | Kartu KPI (omzet periode ini, pesanan perlu diproses, pesanan dikirim, produk stok kritis), grafik tren pendapatan 30 hari / 12 bulan, grafik komposisi status pesanan, daftar 5 produk terlaris. *Filter:* periode (hari ini, 7 hari, 30 hari, bulan berjalan). |
| `LAP-02` | **Laporan Penjualan & Pendapatan Periodik** | Pemilik Toko | **Tabel Web + Grafik Batang/Garis + Cetak/PDF + Excel** | Rekap penjualan dikelompokkan per hari/bulan: tanggal, jumlah pesanan selesai, total item terjual, omzet kotor (subtotal), total diskon produk, total potongan biaya platform, dan **pendapatan bersih toko**. *Filter:* rentang tanggal, pengelompokan (harian/bulanan). |
| `LAP-03` | **Laporan Rincian Transaksi Pesanan** | Pemilik Toko | **Tabel Web + Cetak/PDF + Excel** | Daftar rinci per nomor pesanan: tanggal transaksi, nomor invoice, nama pembeli, kurir & resi, status pesanan, subtotal produk, ongkos kirim, biaya admin, pendapatan bersih. *Filter:* rentang tanggal, status pesanan, kurir. |
| `LAP-04` | **Laporan Peringkat & Performa Produk Terlaris** | Pemilik Toko | **Tabel Web + Grafik Horizontal Bar (Top 10) + Cetak/PDF + Excel** | Nama produk/varian, SKU, kategori, harga aktif, jumlah dilihat (*views*), jumlah unit terjual, total nilai penjualan, persentase kontribusi omzet, rata-rata rating. *Filter:* rentang tanggal, kategori, urutan (qty/omzet). |
| `LAP-05` | **Laporan Penjualan per Kategori Produk** | Pemilik Toko | **Tabel Web + Grafik Pie/Donut + Cetak/PDF + Excel** | Rekap performa tiap kategori di toko: jumlah produk aktif, total unit terjual, total omzet per kategori, dan persentase pangsa penjualan. *Filter:* rentang tanggal. |
| `LAP-06` | **Laporan Status Persediaan & Stok Kritis** | Pemilik Toko | **Widget Peringatan Dashboard + Tabel Web + Cetak/PDF + Excel** | Daftar seluruh produk & varian: SKU, nama produk/varian, kategori, stok saat ini, ambang batas minimum, status stok (`Aman`, `Menipis`, `Habis`), dan estimasi nilai aset persediaan (`stok × harga`). *Filter:* kategori, status stok. |
| `LAP-07` | **Laporan Riwayat Pergerakan Stok (Kartu Stok)** | Pemilik Toko | **Tabel Web + Cetak/PDF + Excel** | Jejak audit keluar-masuk stok: waktu mutasi, produk/varian, jenis mutasi (`Restock`, `Penjualan`, `Batal/Refund`, `Penyesuaian`), jumlah perubahan (`+/-`), stok awal, stok akhir, nomor referensi pesanan, keterangan. *Filter:* rentang tanggal, produk, jenis mutasi. |
| `LAP-08` | **Laporan Mutasi Saldo Toko & Pencairan Dana** | Pemilik Toko | **Tabel Web + Grafik Arus Dana (Masuk vs Ditarik) + Cetak/PDF + Excel** | Rincian arus kas toko: tanggal, tipe mutasi (`Penjualan Masuk`, `Biaya Platform`, `Penarikan Dana`, `Refund`), nominal kredit/debit, saldo berjalan, serta rekap status pengajuan *payout* (pending/selesai/ditolak + nomor referensi transfer). *Filter:* rentang tanggal, tipe mutasi. |
| `LAP-09` | **Laporan Pembatalan, Komplain & Retur Pesanan** | Pemilik Toko | **Tabel Web + Grafik Donut Alasan Batal + Cetak/PDF + Excel** | Metrik *order completion rate* vs *cancellation rate*, daftar pesanan batal/komplain/refund, pihak pembatal (pembeli/penjual/sistem kedaluwarsa), alasan, dan total nilai transaksi yang batal/di-*refund*. *Filter:* rentang tanggal, status akhir. |
| `LAP-10` | **Dashboard Eksekutif & Pertumbuhan Platform** | Admin | **Dashboard Web + Grafik Multi-Series** (Line & Bar Chart) | KPI platform: total GMV, total transaksi berhasil, jumlah toko aktif & menunggu verifikasi, jumlah pembeli terdaftar, pendapatan biaya admin platform; grafik tren GMV bulanan, grafik pertumbuhan pengguna/toko baru, dan grafik distribusi kategori teratas. |
| `LAP-11` | **Laporan Rekapitulasi Transaksi & Kinerja Antar-Toko** | Admin | **Tabel Web + Grafik Bar Top 10 Toko + Cetak/PDF + Excel** | Pemeringkatan & rekap per toko UMKM: nama toko, kota, jumlah produk aktif, jumlah pesanan selesai, total GMV toko, total pendapatan komisi platform dari toko terkait, dan rata-rata rating toko. *Filter:* rentang tanggal, status toko, kota. |
| `LAP-12` | **Laporan Realisasi Pencairan Dana (*Payout*) Platform** | Admin | **Tabel Web + Cetak/PDF + Excel** | Monitoring arus pencairan dana seluruh toko: tanggal pengajuan, nama toko, bank & nomor rekening tujuan, nominal pengajuan, status (`Menunggu`, `Disetujui/Selesai`, `Ditolak`), tanggal diproses, admin pemroses, dan nomor referensi transfer. *Filter:* rentang tanggal, status pencairan, toko. |

### 4.2 Dokumen Cetak Operasional Tambahan (Cetak/PDF)
Selain 12 laporan analitik dan manajerial di atas, sistem menyediakan **2 dokumen cetak PDF operasional** pada modul transaksi:
1. **Faktur Penjualan (*Invoice* Pesanan PDF):** Dapat diunduh Pembeli dan Pemilik Toko sebagai bukti sah transaksi.
2. **Label Pengiriman (*Shipping Label* PDF):** Dapat dicetak Pemilik Toko untuk ditempel pada paket pengiriman (memuat kode pesanan, alamat pengirim, alamat penerima, kurir, dan daftar ringkas isi paket).

### 4.3 Standar Implementasi Format Laporan
- **Grafik Interaktif:** Dibangun menggunakan **Chart.js** (atau ApexCharts) yang menerima data teragregasi dari `ReportService` dalam format JSON, mendukung *hover tooltip* nilai Rupiah dan persentase.
- **Format Cetak / PDF (`barryvdh/laravel-dompdf`):** Setiap laporan PDF memiliki *kop* identitas toko (untuk laporan penjual) atau *kop* TokoKita (untuk laporan admin), judul laporan, periode filter yang aktif, waktu cetak, tabel data terformat rapi, baris total/rekapitulasi, serta penomoran halaman.
- **Format Excel (`maatwebsite/excel`):** Menghasilkan file `.xlsx` dengan *header* kolom jelas, format angka/tanggal yang dapat langsung diolah di Microsoft Excel, dan baris ringkasan total di bagian akhir.

---

## 5. Rencana Kerja & Linimasa Skripsi (16 Minggu)

Pembagian beban kerja dirancang agar seluruh *scope* di atas dapat diselesaikan dan diuji secara sistematis dalam 1 semester:

| Fase | Minggu | Fokus Pekerjaan & Deliverables |
|---|---|---|
| **Fase 1: Analisis & Perancangan** | Minggu 1–2 | Finalisasi analisis kebutuhan & *scope*, perancangan ERD & skema migrasi MySQL (`20+` tabel), *use case*, *activity/sequence diagram*, serta perancangan antarmuka (*wireframe*). |
| **Fase 2: Fondasi, RBAC & Katalog** | Minggu 3–5 | Setup Laravel 10 + Auth (`Breeze`), implementasi RBAC & *Policy*, modul onboarding & verifikasi toko, master kategori & kurir, CRUD produk, multi-foto, varian produk, promo/diskon tanggal, dan kartu stok (`stock_movements`). |
| **Fase 3: Etalase, Keranjang & Checkout** | Minggu 6–8 | Halaman etalase publik (cari, filter, urutkan), halaman toko, keranjang belanja multi-toko, kalkulasi ongkos kirim, *checkout* dengan *order splitting* dan transaksi atomik `lockForUpdate()`. |
| **Fase 4: Pembayaran, Operasional & Komplain** | Minggu 9–11 | Integrasi Midtrans Snap Sandbox + *webhook* (+ opsi transfer manual), buku besar saldo toko (*escrow*) & pengajuan *payout*, manajemen status pesanan, cetak Invoice & Label PDF, Laravel Scheduler, ulasan/rating, notifikasi, dan modul komplain. |
| **Fase 5: Modul Pelaporan (12 Laporan)** | Minggu 12–13 | Pembangunan `ReportService`, integrasi Chart.js pada Dashboard Toko & Admin (`LAP-01`, `LAP-10`), pembangunan 10 laporan tabel + ekspor PDF & Excel (`LAP-02` s.d. `LAP-09`, `LAP-11`, `LAP-12`). |
| **Fase 6: Pengujian & Penyusunan Naskah** | Minggu 14–16 | Penulisan *Feature Test* (PHPUnit/Pest) untuk alur kritis (*checkout*, stok, *webhook*, otorisasi lintas toko), pengujian UAT/Blackbox, perbaikan *bug*, serta finalisasi laporan skripsi dan materi sidang. |

---

## 6. Kriteria Keberhasilan Scope

Aplikasi **TokoKita** dinyatakan memenuhi target scope skripsi 1 semester apabila:
1. Seluruh alur transaksi *end-to-end* berjalan tanpa celah otorisasi antar-toko maupun inkonsistensi stok pada skenario uji konkuren.
2. Pemilik toko UMKM dapat menjalankan operasional penuh dari pembukaan toko, pengelolaan produk/varian/stok, pemrosesan pesanan, hingga penarikan saldo.
3. Seluruh **12 jenis laporan** berfungsi dengan data transaksi nyata/seeder serta dapat ditampilkan pada dashboard/grafik dan diekspor ke format **PDF** maupun **Excel** tanpa galat format atau perhitungan.
