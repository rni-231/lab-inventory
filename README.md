# LAB INVENTORY

# Modul Full Admin – LAB INVENTORY

Identitas Pengembang
Nama: Melati Nur Malasari

NIM: K3521042

Bagian yang Dikerjakan: Full Admin

Nama: Rai

NIM: 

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
