# Finalisasi Kandidat Data Siap Diimpor

**Tanggal:** 3 Desember 2026  
**Acuan:** `laporan-kandidat-budaya-terkurasi-2026-12-03.md`  
**Tujuan:** menetapkan subset yang belum tersimpan dan layak diajukan untuk impor, tanpa melakukan penulisan.

## Batas pemeriksaan

Pemeriksaan menggunakan 15 kandidat berstatus “Siap ditinjau untuk impor” dalam laporan terkurasi, skema tabel yang sedang ada, sumber yang sudah tercantum di laporan, serta pemeriksaan duplikasi terarah. Pemindaian 38 provinsi tidak diulang dan tidak dilakukan pengayaan sumber massal.

Database hanya dibaca. Tidak ada `INSERT`, `UPDATE`, `DELETE`, perubahan skema, perubahan fitur, atau unduhan foto.

ID provinsi berikut diambil dari `SELECT id_provinsi, nama_provinsi FROM provinsi`. Tabel budaya selain cagar budaya memiliki kolom `id_provinsi`. Tabel `cagar_budaya` **tidak** memiliki kolom ID provinsi; tabel itu menyimpan nama provinsi pada kolom teks `provinsi`. `foto_cagar_budaya` terhubung melalui `cagar_budaya_id`.

## Daftar yang layak diajukan untuk impor

Daftar ini memuat tujuh kandidat baru yang sumbernya mendukung nama, kategori, dan provinsi, serta tidak ditemukan kecocokan duplikat pada tabel tujuan dalam pemeriksaan baca-saja. Ini bukan izin untuk melakukan impor sebelum persetujuan pengguna.

| Nama yang diusulkan | Tabel / kolom nama | Provinsi / ID database | Deskripsi yang didukung sumber | URL sumber | Bukti pemetaan provinsi |
|---|---|---|---|---|---|
| Rumah Limas | `rumah_adat.nama_rumah` | Sumatera Selatan / **37** | Rumah panggung tradisi Palembang, berciri atap limas dan lantai bertingkat (*kekijing*). | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/heritage/rumah-limas/); [kandidat Wikidata Q7419640](https://www.wikidata.org/wiki/Q7419640) | Halaman Indonesia.travel menyebut Rumah Limas Palembang sebagai rumah adat Provinsi Sumatera Selatan. Klaim pemetaan Wikidata ke Kepulauan Bangka Belitung ditolak. |
| Calung | `alat_musik.nama_alat_musik` | Jawa Barat / **9** | Alat musik bambu tradisional Sunda yang dimainkan dengan dipukul. | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/culture/calung/); [kandidat Wikidata Q4201135](https://www.wikidata.org/wiki/Q4201135) | Sumber menyebut Calung sebagai warisan budaya Jawa Barat dan alat musik tradisional Sunda. |
| Calung Banten | `alat_musik.nama_alat_musik` | Banten / **3** | Calung Banten menggunakan alat bambu yang dimainkan dengan dipukul; sumber membahas tradisi musik Banten. | [Indonesia.travel — Seni Calung](https://www.indonesia.travel/id/id/travel-ideas/culture/seni-calung/) | Sumber secara eksplisit menempatkan tradisi yang dijelaskan di Banten. Pertahankan provinsi dan nama pembeda agar tidak tertukar dengan kandidat Calung Jawa Barat. |
| Angklung | `alat_musik.nama_alat_musik` | Jawa Barat / **9** | Alat musik bambu yang dimainkan dengan digoyangkan; sumber mengaitkannya dengan masyarakat Sunda. | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/culture/angklung/); [UNESCO ICH](https://ich.unesco.org/en/RL/indonesian-angklung-00393) | Indonesia.travel menyebut asal Jawa Barat. UNESCO ICH adalah pengakuan warisan budaya takbenda, bukan status Cagar Budaya nasional. |
| Sate Bandeng | `makanan_khas.nama_makanan` | Banten / **3** | Hidangan ikan bandeng yang diolah tanpa duri; sumber menempatkannya di Banten, termasuk Serang. | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-banten/); [kandidat Wikidata Q17055540](https://www.wikidata.org/wiki/Q17055540) | Halaman makanan khas Banten secara langsung menyebut hidangan dan lokasi di Serang, Banten. |
| Ayam Iloni | `makanan_khas.nama_makanan` | Gorontalo / **7** | Hidangan ayam berbumbu rempah; sumber mencantumkannya sebagai makanan khas Gorontalo. | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-gorontalo/); [kandidat Wikidata Q119436877](https://www.wikidata.org/wiki/Q119436877) | Halaman daftar makanan khas Gorontalo menyebut Ayam Iloni secara eksplisit. |
| Ilabulo | `makanan_khas.nama_makanan` | Gorontalo / **7** | Kudapan berbahan sagu, hati/ampela ayam, rempah, dan santan yang dibungkus daun pisang; sumber mencantumkannya sebagai makanan khas Gorontalo. | [Indonesia.travel](https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-gorontalo/); [kandidat Wikidata Q119541509](https://www.wikidata.org/wiki/Q119541509) | Halaman daftar makanan khas Gorontalo menyebut Ilabulo secara eksplisit. |

Semua tabel tujuan di atas memiliki kolom nama, `deskripsi`, dan `asal_daerah`; kolom `id_provinsi` tersedia pada lima tabel kategori tersebut. Kolom gambar dan kolom rincian lain tidak perlu diisi tanpa sumber yang sesuai. Nilai deskripsi pada daftar ini dibatasi pada yang didukung sumber.

## Rekap jumlah kandidat baru

### Per kategori

| Tabel | Jumlah |
|---|---:|
| `pakaian_adat` | 0 |
| `rumah_adat` | 1 |
| `tarian_daerah` | 0 |
| `alat_musik` | 3 |
| `makanan_khas` | 3 |
| `cagar_budaya` | 0 |
| Foto cagar budaya | 0 |
| **Total** | **7** |

### Per provinsi

| Provinsi | ID database | Jumlah |
|---|---:|---:|
| Aceh | 1 | 0 |
| Bali | 2 | 0 |
| Banten | 3 | 2 |
| Bengkulu | 4 | 0 |
| DI Yogyakarta | 5 | 0 |
| DKI Jakarta | 6 | 0 |
| Gorontalo | 7 | 2 |
| Jambi | 8 | 0 |
| Jawa Barat | 9 | 2 |
| Jawa Tengah | 10 | 0 |
| Jawa Timur | 11 | 0 |
| Kalimantan Barat | 12 | 0 |
| Kalimantan Selatan | 13 | 0 |
| Kalimantan Tengah | 14 | 0 |
| Kalimantan Timur | 15 | 0 |
| Kalimantan Utara | 16 | 0 |
| Kepulauan Bangka Belitung | 17 | 0 |
| Kepulauan Riau | 18 | 0 |
| Lampung | 19 | 0 |
| Maluku | 20 | 0 |
| Maluku Utara | 21 | 0 |
| Nusa Tenggara Barat | 22 | 0 |
| Nusa Tenggara Timur | 23 | 0 |
| Papua | 24 | 0 |
| Papua Barat | 25 | 0 |
| Papua Barat Daya | 26 | 0 |
| Papua Pegunungan | 27 | 0 |
| Papua Selatan | 28 | 0 |
| Papua Tengah | 29 | 0 |
| Riau | 30 | 0 |
| Sulawesi Barat | 31 | 0 |
| Sulawesi Selatan | 32 | 0 |
| Sulawesi Tengah | 33 | 0 |
| Sulawesi Tenggara | 34 | 0 |
| Sulawesi Utara | 35 | 0 |
| Sumatera Barat | 36 | 0 |
| Sumatera Selatan | 37 | 1 |
| Sumatera Utara | 38 | 0 |
| **Total** |  | **7** |

## Kandidat yang sudah ada di database — tidak diimpor ulang

Pencarian duplikasi dilakukan dengan query terarah pada tabel dan provinsi tujuan. Baris yang sudah ada tidak diubah atau ditimpa.

| Kandidat dari daftar 15 | Data yang ditemukan | Keputusan |
|---|---|---|
| Baju Bodo — pakaian adat, Sulawesi Selatan (ID 32) | `pakaian_adat`: “Baju bodo”, ID 32; deskripsi dan asal daerah Sulawesi Selatan sudah terisi. | Lewati; jangan INSERT atau UPDATE. |
| Rumah Gadang — rumah adat, Sumatera Barat (ID 36) | `rumah_adat`: “Rumah Gadang”, ID 36; deskripsi dan asal daerah Sumatera Barat sudah terisi. | Lewati; jangan INSERT atau UPDATE. |
| Saman — tarian, Aceh (ID 1) | `tarian_daerah`: “Saman”, ID 1. | Lewati; jangan INSERT atau UPDATE. |
| Rendang — makanan, Sumatera Barat (ID 36) | `makanan_khas`: “rendang”, ID 36. | Lewati; jangan INSERT atau UPDATE. |
| Kompleks Candi Borobudur — cagar budaya, Jawa Tengah (ID 10) | `cagar_budaya`: “Borobudur Temple Compounds”, provinsi Jawa Tengah, kategori `Kawasan`, sumber UNESCO. `nomor_register` kosong dan `status_penetapan` menyatakan status nasional belum diverifikasi. | Lewati sebagai duplikat; jangan mengubah status atau data lama. Status Warisan Dunia tidak membuktikan registrasi nasional. |

## Ditunda dari 15 kandidat siap ditinjau

| Kandidat | Provinsi / ID | Alasan ditunda |
|---|---|---|
| Tari Bali | Bali / 2 | Sumber mendukung tiga genre (Wali, Bebali, Balih-balihan) sebagai tradisi kolektif, bukan satu tarian bernama “Tari Bali”. Perlu memilih objek tarian spesifik sebelum mengisi `nama_tarian`. |
| Pura Taman Ayun | Bali / 2 | UNESCO mengonfirmasi sebagai bagian Lanskap Budaya Bali, tetapi itu tidak membuktikan pendaftaran nasional sebagai Cagar Budaya. Registri nasional belum dapat diverifikasi. |
| Lanskap Budaya Provinsi Bali | Bali / 2 | Status UNESCO World Heritage terkonfirmasi, tetapi status registrasi nasional Cagar Budaya belum terkonfirmasi. Jangan menyamakan kedua status. |

### Foto

Tidak ada foto yang disetujui untuk impor pada tahap ini. Foto Borobudur yang sudah ada tetap ditunda: API Wikimedia menyatakan *Public domain*, sedangkan halaman file mencantumkan CC BY-SA 3.0 dan GFDL. Konflik lisensi/atribusi belum direkonsiliasi, sehingga foto tersebut belum layak dipublikasikan atau ditambahkan sebagai baris baru di `foto_cagar_budaya`. File lokal tidak dihapus, diganti, atau diunduh ulang.

Klaim foto Commons lainnya tidak otomatis valid; kesesuaian objek, halaman sumber asli, fotografer/pengunggah, dan lisensi harus diperiksa satu per satu sebelum digunakan.

## Keputusan tahap ini

Dari 15 kandidat yang ditinjau: **7** layak diajukan sebagai data baru, **5** sudah tersimpan dan harus dilewati, serta **3** ditunda karena jenis objek atau status nasional belum cukup jelas. Tujuh kandidat baru memenuhi pemeriksaan sumber/lokasi dan tidak ditemukan sebagai duplikat pada tabel tujuan. **Belum ada data yang ditulis ke database.** Menunggu persetujuan pengguna sebelum menjalankan impor.
