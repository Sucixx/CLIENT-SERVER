# Laporan Hasil Impor 7 Data Budaya

**Tanggal:** 3 Desember 2026  
**Acuan:** `laporan-finalisasi-kandidat-siap-impor-2026-12-03.md`  
**Hasil:** berhasil mengimpor tepat tujuh baris baru. Semua INSERT dijalankan dalam satu transaksi dan setelahnya diverifikasi dengan SELECT.

## Data yang berhasil diimpor

| No. | Nama | Tabel tujuan | ID baris baru | Provinsi | ID provinsi | Sumber |
|---:|---|---|---:|---|---:|---|
| 1 | Rumah Limas | `rumah_adat` | 2 | Sumatera Selatan | 37 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/heritage/rumah-limas/) |
| 2 | Calung | `alat_musik` | 2 | Jawa Barat | 9 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/culture/calung/) |
| 3 | Calung Banten | `alat_musik` | 3 | Banten | 3 | [Indonesia.travel — Seni Calung](https://www.indonesia.travel/id/id/travel-ideas/culture/seni-calung/) |
| 4 | Angklung | `alat_musik` | 4 | Jawa Barat | 9 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/culture/angklung/) |
| 5 | Sate Bandeng | `makanan_khas` | 2 | Banten | 3 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-banten/) |
| 6 | Ayam Iloni | `makanan_khas` | 3 | Gorontalo | 7 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-gorontalo/) |
| 7 | Ilabulo | `makanan_khas` | 4 | Gorontalo | 7 | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-gorontalo/) |

Nama, deskripsi, `asal_daerah`, dan `id_provinsi` pada seluruh baris dibaca kembali dari database setelah impor dan cocok dengan data yang disetujui. ID provinsi diverifikasi melalui tabel `provinsi`.

## Jumlah baris sebelum dan sesudah

| Tabel | Sebelum | Sesudah | Ditambahkan |
|---|---:|---:|---:|
| `rumah_adat` | 1 | 2 | 1 |
| `alat_musik` | 1 | 4 | 3 |
| `makanan_khas` | 1 | 4 | 3 |
| **Total pada tabel tujuan** | **3** | **10** | **7** |

## Pemeriksaan dan batas penyimpanan

- Pemeriksaan duplikasi tepat sebelum INSERT tidak menemukan data yang sama pada pasangan tabel/provinsi yang disetujui. Setelah impor, setiap nama/provinsi memiliki tepat satu hasil.
- Lima data lama yang sudah ada—Baju Bodo, Rumah Gadang, Saman, Rendang, dan Borobudur—tidak dimasukkan ulang atau diubah. Tiga kandidat yang ditunda juga tidak disentuh.
- Kolom kategori tidak memiliki kolom sumber. URL sumber dipertahankan dalam laporan ini, bukan ditambahkan ke tabel. Data hanya ditulis ke kolom yang tersedia: `id_provinsi`, kolom nama kategori, `deskripsi`, dan `asal_daerah`.
- `cagar_budaya` dan `foto_cagar_budaya` tidak disentuh. Tidak ada foto diunduh, diganti, atau dimasukkan.
- Kolom tabel sebelum dan sesudah proses tetap sama. Tidak ada perubahan skema, fitur website, konfigurasi XAMPP, atau file kode; importer tidak diubah sehingga `php -l` tidak diperlukan.

**Kesimpulan:** tepat 7 dari 7 data yang disetujui berhasil ditambahkan dan diverifikasi. Tidak ada operasi UPDATE atau DELETE. Impor dihentikan setelah tahap ini.
