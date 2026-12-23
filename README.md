# LAB INVENTORY

# Modul Full Admin – LAB INVENTORY

Identitas Pengembang
Nama: Melati Nur Malasari

NIM: K3521042

Bagian yang Dikerjakan: Full Admin

Nama: Rai

NIM: K3522064

Bagian yang Dikerjakan: Full User
## Overview
<img width="1893" height="924" alt="image" src="https://github.com/user-attachments/assets/9efbce83-210b-4946-89e0-b00bf9cfb118" />

Modul Full Admin merupakan bagian utama dari sistem LAB INVENTORY yang dirancang untuk mendukung pengelolaan inventaris dan administrasi laboratorium secara terintegrasi. Modul ini memberikan hak akses kepada administrator untuk mengelola data barang, memantau transaksi peminjaman dan pengembalian, mengelola laporan, serta menangani administrasi Surat Bebas Laboratorium.

Melalui modul ini, proses administrasi yang sebelumnya dilakukan secara manual dapat dikelola melalui satu sistem terpusat sehingga pencatatan data menjadi lebih terstruktur, akurat, dan mudah dipantau.

## Fitur dan Fungsionalitas

### 1. Dashboard Administrator
<img width="1904" height="861" alt="image" src="https://github.com/user-attachments/assets/a57a52ea-97b2-4364-83f0-f36921119ffe" />

Dashboard berfungsi sebagai halaman utama administrator untuk memperoleh gambaran umum mengenai kondisi inventaris dan aktivitas laboratorium.

Fungsionalitas:
- Menampilkan ringkasan data inventaris.
- Menampilkan jumlah kategori dan lokasi.
- Memberikan informasi terkait aktivitas pengelolaan laboratorium.
- Memudahkan administrator dalam memantau kondisi sistem.

### 2. Inventory Management
<img width="1920" height="877" alt="image" src="https://github.com/user-attachments/assets/21155cdb-5556-4f50-95fb-d2e52d6f5544" />

Fitur ini digunakan untuk mengelola seluruh data inventaris yang dimiliki laboratorium, mulai dari pencatatan barang hingga pemantauan kondisi dan ketersediaan stok.

Fungsionalitas:
- Create, Read, Update, Delete (CRUD) data inventaris.
- Pengelolaan kode dan informasi barang.
- Pengelompokan inventaris berdasarkan kategori dan lokasi.
- Pencatatan jumlah barang berdasarkan kondisi baik, rusak ringan, rusak berat, dan dalam perbaikan.
- Pengelolaan foto dan deskripsi inventaris.
- Pencarian, filter, dan pengurutan data inventaris.
- Pemantauan jumlah stok tersedia.

### 3. Category & Location Management
<img width="1920" height="751" alt="image" src="https://github.com/user-attachments/assets/780b0c9f-cef3-4c1b-b80a-8b9b07552834" />
<img width="1920" height="726" alt="image" src="https://github.com/user-attachments/assets/5c4bd071-63e1-4676-8006-14e4541e6e1a" />

Fitur ini mendukung pengelolaan klasifikasi dan lokasi penyimpanan barang agar data inventaris lebih terorganisir.

Fungsionalitas:
- Pengelolaan data kategori inventaris.
- Pengelolaan data lokasi penyimpanan.
- Penambahan, perubahan, dan penghapusan data.
- Integrasi kategori dan lokasi dengan data inventaris.

### 4. Loan Management
<img width="1920" height="859" alt="image" src="https://github.com/user-attachments/assets/e189dabc-a009-4879-92b4-6b3947ab8736" />

Fitur ini berfungsi untuk mengelola seluruh proses pengajuan peminjaman barang yang dilakukan oleh pengguna.

Fungsionalitas:
- Menampilkan daftar dan detail pengajuan peminjaman.
- Memproses persetujuan peminjaman.
- Memproses penolakan peminjaman.
- Menyimpan alasan penolakan agar dapat diketahui oleh pengguna.
- Memeriksa ketersediaan stok sebelum persetujuan diberikan.

**Mekanisme pengelolaan stok:**
- Stok tersedia berkurang secara otomatis ketika pengajuan disetujui.
- Stok tidak mengalami perubahan ketika pengajuan ditolak.
- Proses persetujuan dilakukan dengan pemeriksaan ketersediaan barang untuk menjaga konsistensi data.

### 5. Return Management
<img width="1920" height="856" alt="image" src="https://github.com/user-attachments/assets/5b03fccd-fae5-4928-a497-4b039d16e8e5" />

Fitur pengembalian digunakan untuk mencatat dan mengelola proses pengembalian barang yang telah dipinjam.

Fungsionalitas:
- Pencatatan pengembalian barang.
- Mendukung pengembalian secara bertahap (partial return) maupun pengembalian penuh.
- Pencatatan jumlah dan tanggal pengembalian.
- Pencatatan kondisi barang saat dikembalikan.
- Pencatatan keterangan kerusakan apabila ditemukan.

Setiap pengembalian akan memperbarui jumlah stok inventaris sesuai dengan jumlah barang yang dikembalikan.

### 6. Inventory Reporting

Fitur ini menyediakan fasilitas pelaporan untuk membantu administrator dalam memperoleh dan mendokumentasikan informasi inventaris.

Fungsionalitas:
- Penyajian data laporan inventaris.
- Ekspor laporan ke format PDF.
- Ekspor data ke format CSV.

### 7. Laboratory Clearance Certificate
<img width="1920" height="867" alt="image" src="https://github.com/user-attachments/assets/d80f657f-c257-41ba-a53d-d9b5a9730163" />

Fitur Surat Bebas Laboratorium merupakan fasilitas administrasi untuk membantu proses penerbitan surat keterangan bebas tanggungan peminjaman bagi mahasiswa.

Mekanisme sistem:
1. Administrator memilih mahasiswa yang akan diperiksa.
2. Sistem melakukan pemeriksaan terhadap status peminjaman mahasiswa.
3. Apabila masih terdapat barang yang belum dikembalikan, sistem akan menolak penerbitan surat.
4. Apabila seluruh tanggungan telah diselesaikan, administrator dapat menerbitkan surat.
5. Surat yang diterbitkan dapat diunduh dalam format PDF.
6. Data penerbitan surat disimpan sebagai riwayat administrasi.

### 8. Guest Borrowing (No Login Required)
<img width="1920" height="859" alt="image" src="https://github.com/user-attachments/assets/c5b8d7aa-1bc0-4c87-8dc1-063753015070" />


## Data Validation & Business Rules

Untuk menjaga integritas dan konsistensi data, modul Full Admin menerapkan sejumlah aturan validasi, di antaranya:

- Kode inventaris harus bersifat unik.
- Total jumlah inventaris minimal satu.
- Jumlah barang harus berupa bilangan bulat dan tidak bernilai negatif.
- Jumlah peminjaman minimal satu.
- Tanggal peminjaman tidak boleh mendahului tanggal saat ini.
- Tanggal pengembalian harus setelah tanggal peminjaman.
- Jumlah barang yang dikembalikan tidak boleh melebihi sisa barang yang dipinjam.
- Penerbitan Surat Bebas Laboratorium hanya dapat dilakukan apabila mahasiswa tidak memiliki tanggungan peminjaman.

## Technical Implementation

Modul Full Admin dikembangkan dengan memanfaatkan teknologi berikut:

| Teknologi | Penggunaan |
|---|---|
| Laravel | Backend application framework |
| PHP | Backend programming language |
| Blade Template | Antarmuka aplikasi |
| Database | Penyimpanan dan pengelolaan data |
| DomPDF | Pembuatan dokumen PDF |

## Contribution

Pengembangan modul Full Admin mencakup implementasi fitur pengelolaan inventaris, kategori, lokasi, peminjaman, pengembalian, pelaporan, validasi data, serta penerbitan Surat Bebas Laboratorium.

Modul ini menjadi bagian dari pengembangan sistem LAB INVENTORY yang bertujuan mendukung digitalisasi administrasi dan pengelolaan inventaris laboratorium.

# Modul Full User – LAB INVENTORY

## Overview

Modul Full User merupakan bagian dari sistem LAB INVENTORY yang dirancang untuk memudahkan mahasiswa, dosen, dan peminjam tamu dalam mengakses informasi inventaris serta melakukan proses peminjaman barang laboratorium.

Modul ini menyediakan fasilitas untuk melihat katalog inventaris, mencari barang berdasarkan kategori dan ketersediaan, mengajukan peminjaman, mengunggah dokumen persyaratan, serta memantau status dan riwayat transaksi peminjaman.

Melalui modul ini, pengguna dapat memperoleh informasi inventaris dan melakukan proses peminjaman secara lebih praktis dan terstruktur tanpa harus melakukan pencatatan secara manual.

## Fitur dan Fungsionalitas

### 1. User Authentication
<img width="1536" height="976" alt="Screenshot 2026-12-23 225216" src="https://github.com/user-attachments/assets/f613a503-eab6-48f0-9ea1-1df772e4c1e3" />


Fitur autentikasi pengguna berfungsi untuk mengatur proses masuk dan keluar mahasiswa serta dosen ke dalam sistem LAB INVENTORY.

Fungsionalitas:
- Menyediakan halaman login pengguna.
- Memvalidasi email dan kata sandi pengguna.
- Mengarahkan pengguna ke dashboard sesuai dengan hak aksesnya.
- Menyediakan fitur logout.
- Menerapkan pembatasan akses berdasarkan role mahasiswa dan dosen.
- Melindungi halaman dan data transaksi agar hanya dapat diakses oleh pengguna yang berwenang.

### 2. User Dashboard
<img width="1536" height="976" alt="Screenshot 2026-12-23 225235" src="https://github.com/user-attachments/assets/8f3dc3f8-53ff-4a06-a897-98e4a18a6cfb" />

Dashboard pengguna berfungsi sebagai halaman utama yang memberikan gambaran umum mengenai informasi akun, ketersediaan inventaris, dan aktivitas peminjaman.

Fungsionalitas:
- Menampilkan informasi pengguna yang sedang login.
- Menampilkan ringkasan jumlah inventaris yang tersedia.
- Menampilkan total jumlah barang yang tersedia.
- Menampilkan jumlah kategori inventaris.
- Menyediakan akses menuju katalog inventaris.
- Memudahkan pengguna dalam mengakses fitur peminjaman.

### 3. Inventory Catalog
<img width="1536" height="976" alt="Screenshot 2026-12-23 225242" src="https://github.com/user-attachments/assets/57413e6a-15df-4bbf-b78f-1e449415fa31" />

Fitur katalog inventaris berfungsi untuk memberikan akses kepada pengguna dalam melihat daftar barang yang dimiliki laboratorium beserta informasi ketersediaannya.

Fungsionalitas:
- Menampilkan daftar barang inventaris.
- Menampilkan nama dan kode inventaris.
- Menampilkan kategori barang.
- Menampilkan lokasi penyimpanan barang.
- Menampilkan jumlah barang yang tersedia.
- Menampilkan kondisi barang.
- Menampilkan foto dan deskripsi inventaris.
- Menyediakan informasi ketersediaan barang sebelum pengguna mengajukan peminjaman.
- Mencari barang berdasarkan nama inventaris.
- Mencari barang berdasarkan kode inventaris.
- Menyaring barang berdasarkan kategori.
- Menyaring barang berdasarkan ketersediaan.
- Menampilkan hasil pencarian sesuai dengan kata kunci dan filter.

### 4. Inventory Detail
<img width="1536" height="976" alt="image" src="https://github.com/user-attachments/assets/158e57f5-8464-4ba8-aca4-0ee42cf7ee22" />

Fitur detail inventaris berfungsi untuk memberikan informasi lebih lengkap mengenai barang yang dipilih pengguna dari katalog inventaris.

Fungsionalitas:
- Menampilkan nama dan kode barang.
- Menampilkan foto inventaris.
- Menampilkan deskripsi barang.
- Menampilkan kategori dan lokasi penyimpanan.
- Menampilkan kondisi barang.
- Menampilkan jumlah barang yang tersedia.
- Memberikan informasi sebagai pertimbangan sebelum mengajukan peminjaman.

### 5. Loan Application
<img width="1536" height="976" alt="Screenshot 2026-12-23 225317" src="https://github.com/user-attachments/assets/4ada4268-99bc-45db-a1e4-01e727b8e6ae" />

Fitur pengajuan peminjaman berfungsi untuk memfasilitasi mahasiswa dan dosen dalam mengajukan permohonan peminjaman barang laboratorium melalui sistem.

Fungsionalitas:
- Menyediakan formulir pengajuan peminjaman.
- Memungkinkan pengguna memilih barang yang ingin dipinjam.
- Mendukung pengajuan beberapa jenis barang dalam satu transaksi.
- Menentukan jumlah barang yang ingin dipinjam.
- Menentukan tanggal peminjaman.
- Menentukan tanggal rencana pengembalian.
- Menambahkan catatan atau keperluan peminjaman.
- Mengunggah dokumen surat peminjaman.
- Memvalidasi data pengajuan sebelum disimpan.
- Menyimpan pengajuan dengan status menunggu persetujuan (*pending*).

### 6. Loan Document Upload
<img width="1536" height="976" alt="Screenshot 2026-12-23 225323" src="https://github.com/user-attachments/assets/2478c3e8-f45c-4b6b-9b84-831d302751ca" />

Fitur unggah dokumen berfungsi untuk memungkinkan pengguna melampirkan dokumen persyaratan yang diperlukan dalam proses pengajuan peminjaman.

Fungsionalitas:
- Menyediakan fasilitas unggah dokumen surat peminjaman.
- Mendukung format dokumen PDF, DOC, dan DOCX.
- Memvalidasi jenis dan ukuran file yang diunggah.

### 7. Loan Status Monitoring
<img width="1536" height="976" alt="Screenshot 2026-12-23 225250" src="https://github.com/user-attachments/assets/5c1e4127-301d-4a3f-b25e-a57304dadfac" />

Fitur pemantauan status peminjaman berfungsi untuk memberikan informasi mengenai perkembangan pengajuan dan transaksi peminjaman pengguna.

Fungsionalitas:
- Menampilkan status pengajuan peminjaman.
- Menampilkan informasi pengajuan yang menunggu persetujuan (*pending*).
- Menampilkan informasi pengajuan yang telah disetujui (*approved*).
- Menampilkan informasi pengajuan yang ditolak (*rejected*).
- Menampilkan informasi transaksi yang sedang dalam proses pengembalian sebagian (*partially returned*).
- Menampilkan informasi transaksi yang telah selesai (*returned*).

### 10. Loan History
<img width="1536" height="976" alt="Screenshot 2026-12-23 225257" src="https://github.com/user-attachments/assets/d0be6b12-21c0-4e66-a72f-f9055bc8d348" />

Fitur riwayat peminjaman berfungsi untuk menyediakan catatan seluruh transaksi peminjaman yang pernah dilakukan oleh pengguna.

Fungsionalitas:
- Menampilkan daftar riwayat peminjaman pengguna.
- Menampilkan tanggal peminjaman dan rencana pengembalian.
- Menampilkan barang yang pernah dipinjam.
- Menampilkan jumlah barang dalam setiap transaksi.
- Menampilkan status transaksi.
- Menyediakan informasi transaksi secara terperinci.
- Membatasi tampilan riwayat agar pengguna hanya dapat melihat transaksi miliknya sendiri.

### 11. Loan Detail
<img width="1536" height="976" alt="Screenshot 2026-12-23 225303" src="https://github.com/user-attachments/assets/8691d890-a551-4093-ac1e-101ff4f6d571" />

Fitur detail peminjaman berfungsi untuk menampilkan informasi lengkap mengenai suatu transaksi peminjaman.

Fungsionalitas:
- Menampilkan informasi transaksi peminjaman.
- Menampilkan daftar barang yang diajukan.
- Menampilkan jumlah setiap barang.
- Menampilkan tanggal peminjaman dan rencana pengembalian.
- Menampilkan status transaksi.
- Menampilkan informasi dokumen surat peminjaman.
- Memudahkan pengguna memeriksa rincian pengajuan dan transaksi.

## Technical Implementation

Modul Full User dikembangkan dengan memanfaatkan teknologi berikut:

| Teknologi | Penggunaan |
|---|---|
| Laravel | Backend application framework |
| PHP | Backend programming language |
| Blade Template | Antarmuka aplikasi |
| MySQL/MariaDB | Penyimpanan dan pengelolaan data |
| Bootstrap | Framework antarmuka pengguna |
| Stisla | Template dashboard dan antarmuka |
| Spatie Laravel Permission | Pengelolaan role dan hak akses |

## Contribution

Pengembangan modul Full User mencakup implementasi autentikasi pengguna, dashboard mahasiswa dan dosen, katalog inventaris, pencarian dan penyaringan barang, detail inventaris, pengajuan peminjaman, unggah dokumen persyaratan, peminjaman tamu tanpa login, pemantauan status transaksi, riwayat peminjaman, serta validasi dan keamanan akses pengguna.

Modul ini menjadi bagian dari pengembangan sistem LAB INVENTORY yang bertujuan memberikan kemudahan bagi mahasiswa, dosen, dan peminjam tamu dalam memperoleh informasi inventaris serta melakukan proses peminjaman barang laboratorium secara digital.
