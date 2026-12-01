# Analisis Kebutuhan Sistem: TokoKita

**Platform E-Commerce Multi-Toko untuk Pemberdayaan UMKM**  
**Stack Teknologi:** Laravel 10 (PHP 8.1+) & MySQL  
**Dokumen:** `01-deskripsi-sistem.md`

---

## 1. Gambaran Umum Sistem

### 1.1 Latar Belakang dan Tujuan
Pelaku Usaha Mikro, Kecil, dan Menengah (UMKM) sering menghadapi kendala dalam memasarkan produk secara digital, mencatat pesanan secara terstruktur, serta memantau kinerja penjualan secara akurat. Pencatatan manual melalui pesan singkat dan buku kas berisiko menimbulkan kesalahan stok, keterlambatan konfirmasi pembayaran, serta sulitnya menyusun laporan keuangan dan penjualan.

**TokoKita** dibangun sebagai aplikasi web *e-commerce* multi-toko (*multi-vendor marketplace*) berbasis **Laravel 10** dan **MySQL** untuk menjembatani pemilik usaha kecil (*merchant*/penjual) dengan pembeli umum. Sistem ini memungkinkan pemilik UMKM membuka toko online secara mandiri, mengelola katalog produk, memproses pesanan dari awal hingga diterima pembeli, menerima pembayaran secara terverifikasi, dan memperoleh laporan operasional serta kinerja bisnis yang siap pakai untuk pengambilan keputusan.

### 1.2 Ruang Lingkup Sistem
Ruang lingkup aplikasi TokoKita mencakup empat pilar utama:
1. **Manajemen Toko & Katalog UMKM:** Pendaftaran toko, verifikasi toko, pengaturan profil toko, pengelolaan kategori, produk, harga, stok, dan variasi/diskon.
2. **Transaksi Belanja & Pembayaran:** Pencarian produk di etalase publik, keranjang belanja multi-toko, perhitungan ongkos kirim, *checkout*, pembayaran digital (*payment gateway* dan/atau transfer terverifikasi), serta pencatatan dana toko.
3. **Operasional Pesanan & Pengiriman:** Pengelolaan siklus status pesanan, pengurangan/pengembalian stok otomatis, pencetakan faktur/label pengiriman, input nomor resi, penyelesaian pesanan, hingga ulasan pembeli.
4. **Pelaporan & Pengawasan Bisnis:** *Dashboard* analitik dan ekspor laporan (penjualan, pendapatan, produk terlaris, stok kritis, performa pesanan) bagi pemilik toko serta pengawasan transaksi dan pencairan dana (*payout*) oleh Admin Platform.

### 1.3 Arsitektur dan Lingkungan Teknologi
- **Backend Framework:** Laravel 10 (arsitektur MVC + *Service Layer* untuk logika transaksi & pelaporan).
- **Database:** MySQL 8.0+ (mendukung transaksi ACID, *foreign key constraints*, dan penguncian baris `SELECT ... FOR UPDATE` untuk integritas stok).
- **Frontend:** Laravel Blade + Tailwind CSS / Bootstrap 5 + Alpine.js / Livewire (opsional untuk interaktivitas keranjang & filter).
- **Integrasi Pembayaran:** *Payment Gateway* (seperti Midtrans Snap / Xendit) sebagai metode utama pembayaran otomatis berbasis *webhook*, dilengkapi pencatatan status transaksi yang dapat diaudit.
- **Pelaporan & Dokumen:** Ekspor PDF (misalnya `barryvdh/laravel-dompdf`) untuk faktur/laporan cetak dan Excel/CSV (misalnya `maatwebsite/excel`) untuk olah data lanjutan.
- **Penyimpanan Berkas:** Laravel Filesystem (`storage/app/public`) untuk gambar produk, logo toko, bukti pendukung komplain, dan dokumen verifikasi.

---

## 2. Identifikasi Aktor / Pengguna Sistem

Sistem TokoKita membagi hak akses ke dalam empat peran (*role*) utama dengan batas tanggung jawab yang tegas:

| No | Aktor | Status Autentikasi | Deskripsi & Peran Utama |
|---|---|---|---|
| 1 | **Pengunjung (Guest)** | Belum masuk (*Unauthenticated*) | Pengguna umum yang mengakses etalase TokoKita untuk mencari produk, melihat detail produk, melihat profil toko, dan membaca ulasan. Tidak dapat melakukan *checkout* sebelum masuk/mendaftar. |
| 2 | **Pembeli Umum (Buyer/Customer)** | Terautentikasi (`role: customer`) | Pengguna terdaftar yang dapat mengelola alamat pengiriman, mengisi keranjang belanja, melakukan *checkout*, membayar pesanan, melacak pengiriman, mengonfirmasi pesanan diterima, mengajukan komplain/pembatalan, serta memberi ulasan produk. |
| 3 | **Pemilik Toko UMKM (Seller/Merchant)** | Terautentikasi (`role: seller`, memiliki entitas `Store` aktif) | Pelaku UMKM yang mendaftarkan dan mengelola satu toko online. Berwenang mengatur profil toko, mengelola produk & stok, memproses pesanan masuk, menginput resi, memantau saldo toko, mengajukan penarikan dana (*payout*), dan mengakses laporan kinerja toko miliknya. *(Catatan: Pemilik toko juga dapat berbelanja sebagai pembeli apabila diizinkan oleh kebijakan akun, namun tidak boleh membeli produk dari tokonya sendiri).* |
| 4 | **Administrator Platform (Admin)** | Terautentikasi (`role: admin`) | Pengelola sistem TokoKita yang memverifikasi pendaftaran toko UMKM baru, mengelola data master (kategori global, daftar kurir/wilayah), mengawasi seluruh transaksi, memproses permintaan pencairan dana toko, memoderasi pelanggaran produk/ulasan, dan melihat laporan agregat platform. |

---

## 3. Analisis Kebutuhan Fungsional (Functional Requirements)

Kebutuhan fungsional dikelompokkan berdasarkan modul sistem dan diberi kode identifikasi (`FR-XX-NN`) serta prioritas **MoSCoW** (*Must Have*, *Should Have*, *Could Have*).

### 3.1 Modul Autentikasi & Manajemen Akun (`FR-AUTH`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-AUTH-01` | Sistem menyediakan registrasi pengguna baru (nama lengkap, email unik, nomor HP, kata sandi) dengan verifikasi email. | Pengunjung | Must Have |
| `FR-AUTH-02` | Sistem menyediakan login aman berbasis email/kata sandi dengan proteksi *rate limiting* dan fitur *Lupa Kata Sandi* (reset via email). | Semua Pengguna | Must Have |
| `FR-AUTH-03` | Pembeli dapat mengelola profil pribadi dan menyimpan lebih dari satu alamat pengiriman beserta penanda alamat utama (*default*). | Pembeli | Must Have |
| `FR-AUTH-04` | Sistem membatasi akses halaman dan aksi (*Route Middleware* & *Laravel Policy*) sesuai peran dan kepemilikan sumber daya (*resource ownership*). | Sistem | Must Have |

### 3.2 Modul Pembukaan & Pengelolaan Toko UMKM (`FR-STORE`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-STORE-01` | Pengguna terdaftar dapat mengajukan pembukaan toko baru dengan mengisi nama toko, *slug* URL toko, deskripsi, kategori usaha, alamat asal pengiriman (kota/kecamatan), nomor telepon toko, dan rekening bank untuk pencairan dana. | Pembeli / Calon Penjual | Must Have |
| `FR-STORE-02` | Pengajuan toko berstatus `pending` dan harus ditinjau/disetujui (atau ditolak dengan alasan) oleh Admin sebelum toko tampil di etalase publik. | Admin | Must Have |
| `FR-STORE-03` | Pemilik toko dapat memperbarui profil toko (logo, banner, deskripsi, alamat pengiriman, jam operasional, dan status toko **Buka / Tutup Sementara**). | Pemilik Toko | Must Have |
| `FR-STORE-04` | Pemilik toko dapat mengaktifkan atau menonaktifkan jasa ekspedisi/kurir yang didukung oleh tokonya (misalnya JNE, J&T, SiCepat, atau Kurir Lokal Toko). | Pemilik Toko | Should Have |
| `FR-STORE-05` | Toko yang berstatus **Tutup Sementara** atau **Nonaktif/Suspended** tidak mengizinkan transaksi *checkout* baru dari pembeli, namun tetap wajib menyelesaikan pesanan yang sudah berjalan. | Sistem | Must Have |

### 3.3 Modul Katalog, Kategori & Produk (`FR-PROD`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-PROD-01` | Admin mengelola daftar kategori produk global secara terstruktur (mendukung kategori induk dan sub-kategori). | Admin | Must Have |
| `FR-PROD-02` | Pemilik toko dapat menambah, mengubah, mengarsipkan/menonaktifkan, dan menghapus (*soft delete*) produk miliknya. Atribut produk mencakup: nama produk, kategori, SKU, harga normal, harga diskon/promo (opsional), berat (gram), stok, deskripsi, kondisi, dan batas minimum pemesanan. | Pemilik Toko | Must Have |
| `FR-PROD-03` | Pemilik toko dapat mengunggah beberapa foto produk (maksimal misal 5 gambar per produk) dan menentukan satu gambar utama (*thumbnail*). | Pemilik Toko | Must Have |
| `FR-PROD-04` | Pemilik toko dapat mendefinisikan variasi produk (misalnya ukuran atau warna) dengan harga dan stok terpisah per varian. | Pemilik Toko | Should Have |
| `FR-PROD-05` | Sistem menyediakan penanda otomatis **Stok Menipis** (*low stock alert*) apabila stok produk mencapai atau di bawah ambang batas minimum yang ditetapkan pemilik toko. | Pemilik Toko, Sistem | Should Have |
| `FR-PROD-06` | Pengunjung dan pembeli dapat mencari produk di etalase publik berdasarkan kata kunci, filter kategori, rentang harga, lokasi toko, rating, serta mengurutkan hasil (terbaru, terlaris, harga termurah/termahal). | Pengunjung, Pembeli | Must Have |
| `FR-PROD-07` | Halaman toko menampilkan profil toko, daftar produk aktif milik toko tersebut, rating rata-rata toko, dan pencarian internal toko. | Pengunjung, Pembeli | Must Have |

### 3.4 Modul Keranjang Belanja & Checkout (`FR-CART`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-CART-01` | Pembeli dapat menambahkan produk ke keranjang belanja, mengubah jumlah (*quantity*), memilih/membatalkan centang item untuk *checkout*, atau menghapus item. | Pembeli | Must Have |
| `FR-CART-02` | Keranjang belanja mengelompokkan produk berdasarkan toko asal. Apabila pembeli melakukan *checkout* produk dari beberapa toko sekaligus, sistem otomatis memecah transaksi menjadi beberapa **Pesanan (Order) terpisah per toko** dalam satu grup tagihan pembayaran (*Payment/Invoice Group*). | Pembeli, Sistem | Must Have |
| `FR-CART-03` | Sistem memvalidasi ketersediaan stok, status aktif produk, dan status buka toko pada saat item dimasukkan ke keranjang dan divalidasi ulang secara atomik saat *checkout*. | Sistem | Must Have |
| `FR-CART-04` | Pada halaman *checkout*, pembeli memilih alamat pengiriman, memilih layanan kurir per toko beserta estimasi ongkos kirim berdasarkan berat total produk dan jarak/kota tujuan, serta dapat menambahkan catatan untuk penjual. | Pembeli | Must Have |
| `FR-CART-05` | Sistem menghitung rincian biaya secara transparan: subtotal per toko, ongkos kirim per toko, biaya layanan/platform (jika ada), dan total tagihan akhir. | Sistem | Must Have |

### 3.5 Modul Pembayaran & Keuangan Toko (`FR-PAY`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-PAY-01` | Sistem menyediakan pembayaran online melalui *Payment Gateway* (Virtual Account bank, QRIS, e-Wallet) dengan pembuatan token/tautan pembayaran dan batas waktu kedaluwarsa (*expired time*, misal 24 jam). | Pembeli, Sistem | Must Have |
| `FR-PAY-02` | Sistem menyediakan *endpoint webhook/callback* untuk menerima notifikasi status pembayaran secara *real-time* dari *Payment Gateway* dengan validasi *signature key*. | Sistem | Must Have |
| `FR-PAY-03` | Sistem mendukung opsi pencatatan pembayaran **Transfer Manual (verifikasi Admin)** atau **COD (Bayar di Tempat)** sebagai alternatif jika diaktifkan pada toko/platform. | Pembeli, Admin, Pemilik Toko | Could Have |
| `FR-PAY-04` | Setelah pembayaran terkonfirmasi lunas (`paid`), sistem mengubah status pesanan terkait menjadi `Menunggu Konfirmasi Toko / Perlu Diproses` dan mencatat dana masuk pada buku besar platform (*escrow/pending balance*). | Sistem | Must Have |
| `FR-PAY-05` | Ketika pesanan berstatus `Selesai` (dikonfirmasi pembeli atau selesai otomatis setelah masa tunggu), dana hasil penjualan (dikurangi biaya administrasi platform jika diterapkan) masuk ke **Saldo Dapat Ditarik (*Available Balance*)** milik toko. | Sistem | Must Have |
| `FR-PAY-06` | Pemilik toko dapat melihat riwayat mutasi saldo dan mengajukan permintaan penarikan dana (*withdrawal/payout*) ke rekening bank toko yang terdaftar. | Pemilik Toko | Must Have |
| `FR-PAY-07` | Admin memverifikasi dan memproses permintaan penarikan dana toko serta mengunggah/mencatat nomor referensi transfer agar status penarikan berubah menjadi `Selesai`. | Admin | Must Have |

### 3.6 Modul Pengelolaan Pesanan & Operasional Toko (`FR-ORD`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-ORD-01` | Pemilik toko dapat melihat daftar pesanan masuk yang difilter berdasarkan status (Perlu Diproses, Dikemas, Dikirim, Selesai, Dibatalkan/Komplain) serta mencari berdasarkan nomor invoice atau nama pembeli. | Pemilik Toko | Must Have |
| `FR-ORD-02` | Pemilik toko dapat menerima/memproses pesanan yang sudah dibayar (`Diproses/Dikemas`) dan mencetak **Faktur (Invoice)** maupun **Label Pengiriman** dalam format cetak/PDF. | Pemilik Toko | Must Have |
| `FR-ORD-03` | Pemilik toko dapat mengubah status pesanan menjadi `Dikirim` dengan menginput nama kurir dan nomor resi pengiriman. | Pemilik Toko | Must Have |
| `FR-ORD-04` | Pemilik toko dapat menolak/membatalkan pesanan sebelum dikirim (misalnya karena kendala operasional) dengan wajib mengisi alasan pembatalan; sistem mengembalikan stok produk dan memicu proses pengembalian dana (*refund*) pembeli. | Pemilik Toko, Sistem | Must Have |
| `FR-ORD-05` | Pembeli dapat memantau status pesanan secara bertahap beserta riwayat perubahan status (*order timeline*), serta dapat membatalkan pesanan secara langsung selama pesanan belum dibayar (`Menunggu Pembayaran`). | Pembeli | Must Have |
| `FR-ORD-06` | Pembeli dapat menekan tombol **Pesanan Diterima / Selesai** setelah barang sampai. Apabila pembeli tidak mengonfirmasi dalam batas waktu tertentu setelah pengiriman (misalnya 3x24 jam atau 7 hari setelah dikirim dan tidak ada komplain), sistem menyelesaikan pesanan secara otomatis via *scheduler*. | Pembeli, Sistem | Should Have |
| `FR-ORD-07` | Pembeli dapat mengajukan komplain/pengembalian apabila barang rusak atau tidak sesuai sebelum pesanan diselesaikan, dengan menyertakan deskripsi dan bukti foto untuk ditinjau oleh Penjual/Admin. | Pembeli, Pemilik Toko, Admin | Should Have |

### 3.7 Modul Ulasan, Rating & Notifikasi (`FR-REV`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-REV-01` | Pembeli yang telah menyelesaikan pesanan (`Selesai`) dapat memberikan rating bintang (1–5) dan ulasan teks/foto untuk produk yang dibeli (maksimal 1 ulasan per item pesanan). | Pembeli | Must Have |
| `FR-REV-02` | Pemilik toko dapat memberikan satu balasan resmi pada setiap ulasan pembeli di tokonya. | Pemilik Toko | Should Have |
| `FR-REV-03` | Sistem menghitung ulang rata-rata rating produk dan rata-rata rating toko secara otomatis setiap kali ada ulasan baru. | Sistem | Must Have |
| `FR-REV-04` | Sistem mengirimkan notifikasi (*in-app notification* dan/atau email) untuk kejadian penting: pesanan baru masuk (ke Penjual), pembayaran berhasil/kedaluwarsa (ke Pembeli), pesanan dikirim & resi terbit (ke Pembeli), status pencairan dana (ke Penjual). | Sistem | Should Have |

### 3.8 Modul Pelaporan & Analitik Bisnis (`FR-REP`)
Modul ini menjadi komponen kunci untuk membantu pemilik UMKM memantau kinerja bisnis serta memenuhi kebutuhan pelaporan administratif.

| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-REP-01` | **Dashboard Kinerja Toko:** Menampilkan ringkasan KPI *real-time* bagi pemilik toko: total omzet periode berjalan, jumlah pesanan masuk, jumlah pesanan perlu diproses, jumlah produk stok menipis, grafik tren penjualan harian/bulanan, dan daftar 5 produk terlaris. | Pemilik Toko | Must Have |
| `FR-REP-02` | **Laporan Penjualan & Pendapatan Toko:** Menyajikan rekap transaksi penjualan berdasarkan rentang tanggal (harian, mingguan, bulanan, tahunan, atau *custom range*) dan filter status pesanan, mencakup jumlah pesanan, subtotal produk, ongkos kirim, diskon, biaya platform, dan pendapatan bersih. | Pemilik Toko | Must Have |
| `FR-REP-03` | **Laporan Produk Terlaris & Performa Katalog:** Menampilkan daftar produk berdasarkan jumlah unit terjual, total nilai penjualan, jumlah dilihat (*views*), dan rata-rata rating untuk membantu evaluasi stok dan strategi pemasaran UMKM. | Pemilik Toko | Must Have |
| `FR-REP-04` | **Laporan Persediaan / Stok Produk:** Menampilkan status stok seluruh produk dan varian (aman, menipis, habis) serta riwayat pergerakan stok masuk/keluar akibat penjualan atau pembatalan. | Pemilik Toko | Must Have |
| `FR-REP-05` | **Laporan Status Pesanan & Pembatalan:** Merekap distribusi status pesanan, tingkat keberhasilan transaksi (*completion rate*), serta ringkasan alasan pembatalan/komplain dalam periode tertentu. | Pemilik Toko | Should Have |
| `FR-REP-06` | **Laporan Mutasi Saldo & Pencairan Dana:** Menyajikan riwayat pemasukan bersih per pesanan selesai, potongan biaya platform (jika ada), dan status seluruh pengajuan pencairan dana ke rekening toko. | Pemilik Toko | Must Have |
| `FR-REP-07` | **Ekspor Laporan:** Seluruh laporan utama pada `FR-REP-02` s.d. `FR-REP-06` dapat diekspor menjadi dokumen **PDF** (siap cetak/arsip resmi) dan **Excel/CSV** (untuk analisis lanjutan). | Pemilik Toko, Admin | Must Have |
| `FR-REP-08` | **Dashboard & Laporan Agregat Platform (Admin):** Menampilkan total GMV (*Gross Merchandise Value*), jumlah toko aktif/menunggu verifikasi, jumlah pembeli, total transaksi lintas toko, pendapatan komisi platform (jika diterapkan), serta laporan arus pencairan dana (*payout*). | Admin | Must Have |

### 3.9 Modul Administrasi & Pengawasan Platform (`FR-ADM`)
| Kode | Kebutuhan Fungsional | Aktor | Prioritas |
|---|---|---|---|
| `FR-ADM-01` | Admin mengelola data master pengguna (melihat daftar pengguna, menonaktifkan/memblokir akun bermasalah). | Admin | Must Have |
| `FR-ADM-02` | Admin memverifikasi pendaftaran toko baru serta berhak menangguhkan (*suspend*) toko yang melanggar ketentuan. | Admin | Must Have |
| `FR-ADM-03` | Admin mengelola data master kategori produk, daftar kurir yang didukung sistem, dan konfigurasi global platform (misalnya persentase biaya admin/komisi, batas waktu bayar, batas waktu konfirmasi otomatis). | Admin | Must Have |
| `FR-ADM-04` | Admin memoderasi produk atau ulasan yang dilaporkan tidak pantas serta menjadi penengah dalam penyelesaian sengketa komplain antara Pembeli dan Pemilik Toko. | Admin | Should Have |

---

## 4. Analisis Kebutuhan Non-Fungsional (Non-Functional Requirements)

| Kode | Kategori | Deskripsi & Standar Kriteria |
|---|---|---|
| `NFR-SEC-01` | **Keamanan Autentikasi & Otorisasi** | Kata sandi wajib di-hash menggunakan `Bcrypt` atau `Argon2id` (bawaan Laravel). Setiap *endpoint* dilindungi oleh autentikasi sesi/token, CSRF protection untuk form web, serta otorisasi berbasis *Middleware* dan *Laravel Policy* agar pemilik toko **A** tidak dapat mengakses atau memodifikasi produk, pesanan, saldo, maupun laporan milik toko **B** (*strict multi-tenant isolation*). |
| `NFR-SEC-02` | **Keamanan Data & Webhook** | Seluruh kueri database menggunakan Eloquent ORM / *Query Builder parameter binding* untuk mencegah SQL Injection; output Blade di-escape untuk mencegah XSS; unggahan gambar divalidasi tipe MIME dan ukuran maksimum (misal maks. 2 MB per berkas); *webhook* pembayaran wajib memverifikasi *signature key* dan idempotensi agar tidak memproses pembayaran ganda. |
| `NFR-REL-01` | **Integritas Transaksi & Stok (ACID)** | Proses *checkout*, pengurangan stok, pembaruan status pembayaran, dan pencatatan saldo toko wajib dibungkus dalam `DB::transaction()` dengan mekanisme penguncian baris (`lockForUpdate()`) pada tabel produk/varian untuk mencegah kondisi *race condition* (*overselling* saat dua pembeli membeli stok terakhir secara bersamaan). |
| `NFR-REL-02` | **Auditabilitas & Retensi Data** | Entitas kritis (`users`, `stores`, `products`, `orders`) menggunakan *Soft Deletes* dan *snapshot* data transaksi (menyimpan salinan nama produk, harga satuan, berat, serta alamat pengiriman pada tabel `order_items` / `orders`) sehingga perubahan harga atau penghapusan produk di masa depan tidak merusak akurasi faktur dan laporan historis. |
| `NFR-PERF-01` | **Kinerja & Optimasi Kueri** | Waktu respons halaman etalase dan dasbor dalam kondisi beban normal ditargetkan di bawah 2 detik. Menggunakan *eager loading* (`with()`) untuk mencegah *N+1 query problem*, *pagination* pada daftar produk/pesanan/laporan, serta indeks MySQL pada kolom yang sering difilter/di-join (`slug`, `store_id`, `category_id`, `order_number`, `status`, `created_at`). |
| `NFR-USA-01` | **Kegunaan & Responsivitas UI** | Antarmuka web responsif pada layar desktop (manajemen toko/laporan oleh penjual & admin) maupun perangkat seluler (belanja oleh pembeli). Pesan validasi, label status pesanan, dan format mata uang (`Rp`) disajikan konsisten dalam Bahasa Indonesia yang mudah dipahami pelaku UMKM. |
| `NFR-MNT-01` | **Keterpeliharaan Kode** | Kode sumber mengikuti standar PSR-12, memisahkan logika bisnis kompleks (seperti *CheckoutService*, *PaymentService*, *OrderService*, *ReportService*) dari *Controller*, dan menyediakan *Database Seeder* serta pengujian fitur (*Feature Tests*) untuk alur kritis. |
| `NFR-CMP-01` | **Kompatibilitas** | Dapat berjalan optimal pada PHP >= 8.1, MySQL >= 8.0 (atau MariaDB >= 10.6), dan mendukung peramban modern (Chrome, Edge, Firefox, Safari mobile/desktop). |

---

## 5. Aturan Bisnis Utama (Business Rules) & Alur Sistem

### 5.1 Aturan Bisnis (Business Rules)
1. **Satu Pengguna Satu Toko (Lingkup Skripsi):** Untuk menjaga kejelasan kepemilikan operasional, satu akun pengguna hanya dapat memiliki maksimal satu toko (`1:1`), dan pemilik toko dilarang membeli produk dari tokonya sendiri.
2. **Pemisahan Pesanan Per Toko (*Order Splitting*):** Satu transaksi pembayaran (*Payment Group*) dapat mencakup beberapa pesanan dari toko yang berbeda. Setiap toko menerima nomor pesanan (*order code*) dan jadwal pengiriman tersendiri agar pemrosesan, pembatalan, dan perhitungan saldo tidak saling mengganggu.
3. **Mekanisme Pengurangan & Pengembalian Stok:**
   - Stok produk dikurangi secara atomik pada saat *checkout* berhasil dibuat (`status: pending_payment`) untuk menahan stok bagi pembeli selama masa tunggu bayar (atau dikurangi saat terverifikasi bayar dengan validasi ulang—*pendekatan reservasi saat checkout dengan rilis otomatis saat kedaluwarsa lebih aman dari overselling*).
   - Apabila pembayaran kedaluwarsa (`expired`) atau pesanan dibatalkan sebelum dikirim, stok wajib dikembalikan secara otomatis ke produk/varian asal.
4. **Kunci Harga Historis (*Price Snapshot*):** Seluruh angka pada pesanan yang sudah dibuat mengacu pada harga produk dan ongkos kirim saat *checkout*, bukan harga produk terbaru di katalog.
5. **Pencairan Saldo Toko (Escrow Pattern):** Dana pembayaran pembeli ditampung terlebih dahulu oleh sistem platform dan baru diakui sebagai saldo yang dapat ditarik oleh pemilik toko setelah pesanan benar-benar berstatus `Selesai` (*completed*).

### 5.2 Diagram Siklus Hidup Pesanan (Order Lifecycle)

```mermaid
stateDiagram-v2
    [*] --> pending_payment : Checkout dibuat (Stok ditahan)
    pending_payment --> paid : Pembayaran terkonfirmasi (Webhook/Admin)
    pending_payment --> cancelled : Dibatalkan pembeli / Waktu bayar habis (Stok kembali)
    
    paid --> processing : Toko menerima & mengemas pesanan
    paid --> cancelled : Ditolak toko (Stok kembali + Refund)
    
    processing --> shipped : Toko input kurir & nomor resi
    processing --> cancelled : Dibatalkan toko sebelum kirim (Stok kembali + Refund)
    
    shipped --> completed : Pembeli konfirmasi diterima / Otomatis selesai
    shipped --> complained : Pembeli ajukan komplain
    
    complained --> completed : Komplain selesai (Dana ke toko)
    complained --> refunded : Komplain disetujui refund (Dana kembali ke pembeli)
    
    completed --> [*] : Saldo masuk Available Balance toko
    cancelled --> [*]
    refunded --> [*]
```

### 5.3 Diagram Alur Transaksi & Pencatatan Bisnis

```mermaid
flowchart LR
    A["Pembeli pilih produk & Checkout"] --> B["Sistem validasi stok & buat Order per Toko"]
    B --> C["Sistem buat Tagihan Payment Gateway"]
    C --> D{"Status Bayar"}
    D -- "Kedaluwarsa / Batal" --> E["Order Batal & Stok Dikembalikan"]
    D -- "Lunas (Webhook Valid)" --> F["Order berstatus Dibayar & Notifikasi ke Toko"]
    F --> G["Pemilik Toko Kemas, Cetak Invoice & Kirim + Input Resi"]
    G --> H["Pembeli Terima Barang & Konfirmasi Selesai"]
    H --> I["Dana masuk Saldo Toko & Tercatat di Laporan Penjualan"]
    I --> J["Pemilik Toko Ajukan Penarikan Dana (Payout)"]
    J --> K["Admin Verifikasi & Transfer ke Rekening Toko"]
```

---

## 6. Batasan Sistem & Asumsi (Scope & Assumptions)

Untuk menjaga agar pengembangan aplikasi skripsi tetap terfokus, terukur, dan selesai tepat waktu, ditetapkan batasan berikut:
1. **Lingkup Platform Web:** TokoKita dibangun sebagai aplikasi web responsif (bukan aplikasi mobile native Android/iOS).
2. **Integrasi Eksternal (Mode Sandbox/Simulasi):** Integrasi *Payment Gateway* (misal Midtrans Sandbox) dan perhitungan ongkos kirim (misal API RajaOngkir atau tabel tarif ongkos kirim berbasis kota/kecamatan di database lokal) dapat berjalan menggunakan mode *sandbox* atau data referensi terstruktur apabila layanan berbayar tidak digunakan.
3. **Skema Pengiriman:** Sistem mencatat layanan kurir dan nomor resi yang diinput oleh pemilik toko, tanpa mewajibkan penjemputan kurir otomatis (*auto-pickup*) oleh API logistik, namun dapat menyediakan tautan atau pengecekan status dasar jika tersedia.
4. **Cakupan Mata Uang & Bahasa:** Sistem hanya mendukung mata uang Rupiah (`IDR`) dan antarmuka Bahasa Indonesia.
5. **Pengembalian Dana (*Refund*):** Apabila terjadi pembatalan pesanan yang sudah dibayar atau sengketa yang disetujui untuk *refund*, pencatatan pengembalian dana ditangani melalui proses verifikasi Admin dan dicatat pada riwayat transaksi/komplain.

---

## 7. Gambaran Awal Entitas Data Inti (Jembatan ke Perancangan Database)

Berdasarkan analisis kebutuhan di atas, struktur basis data MySQL pada Laravel 10 dirancang mengelompokkan entitas inti sebagai berikut:
- **Pengguna & Toko:** `users`, `user_addresses`, `stores`, `store_couriers`
- **Katalog Produk:** `categories`, `products`, `product_variants`, `product_images`, `stock_movements`
- **Belanja & Transaksi:** `carts`, `cart_items`, `payment_groups`, `orders`, `order_items`, `order_status_histories`, `payments`, `shipments`
- **Keuangan & Pencairan:** `store_balance_ledgers`, `withdrawals`
- **Interaksi & Pengawasan:** `reviews`, `complaints`, `notifications`, `platform_settings`

---

## 8. Ringkasan Pemenuhan Tujuan Skripsi
Dengan terpenuhinya spesifikasi kebutuhan fungsional, non-fungsional, dan aturan bisnis di atas, **TokoKita** tidak hanya berfungsi sebagai etalase jual-beli online, tetapi juga menyediakan siklus operasional UMKM yang utuh—mulai dari pengendalian stok, pemrosesan pesanan yang akuntabel, keamanan transaksi multi-toko, hingga pelaporan kinerja bisnis (omzet, laba bersih/saldo, produk terlaris, stok kritis, serta ekspor PDF/Excel) yang dapat dijadikan bahan evaluasi oleh pemilik usaha kecil.
