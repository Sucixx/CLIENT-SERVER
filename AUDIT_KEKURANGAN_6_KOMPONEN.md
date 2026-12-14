# Audit Kelengkapan Data dan Gambar — 38 Provinsi

**Tanggal audit awal:** 14 Desember 2026  
**Sumber data:** database lokal `budaya_pulihan`.  
**Dump SQL:** `budaya_pulihan.sql` tidak ditemukan di workspace. Karena itu hasil ini mengaudit isi database lokal yang dikonfigurasi proyek, bukan salinan dump yang tidak tersedia.  
**Pemeriksaan aset:** setiap path `gambar` dan `nama_file` yang terisi diperiksa sebagai file lokal relatif ke root proyek. Audit ini memeriksa keberadaan file, bukan kesesuaian isi gambar atau lisensinya.

## Pembaruan status setelah pengayaan

Status berikut diverifikasi ulang setelah 17 path gambar kategori dilengkapi dan entri Tandako ditambahkan untuk Gorontalo, 25 entri budaya bergambar ditambahkan di 17 provinsi, lalu 14 foto berlisensi ditautkan ke entri yang sebelumnya belum memiliki gambar. Foto cagar budaya kemudian dilengkapi untuk delapan objek; satu objek, Bekas Tangga 12 (Lokasi), masih belum memiliki foto yang dapat diverifikasi. Matriks dan rincian audit awal di bawah tetap merupakan **snapshot sebelum batch pengayaan**, bukan kondisi terbaru.

| Komponen | Entri saat ini | Entri dengan gambar yang lolos validasi tampilan | Path kosong | Path rusak/ditolak | Provinsi ≥1 gambar valid | Provinsi tanpa gambar valid |
|---|---:|---:|---:|---:|---:|---:|
| Rumah adat | 22 | 19 | 3 | 0 | 19 | 19 |
| Pakaian adat | 16 | 5 | 11 | 0 | 4 | 34 |
| Tarian daerah | 23 | 12 | 11 | 0 | 12 | 26 |
| Alat musik | 26 | 11 | 15 | 0 | 11 | 27 |
| Makanan khas | 33 | 19 | 14 | 0 | 15 | 23 |
| **Lima kategori** | **120** | **66** | **54** | **0** | — | — |
| Cagar budaya | 12 objek | 10 foto lolos validasi di 8 provinsi | 1 objek tanpa baris foto | 1 foto ditolak oleh validasi tampilan | 8 | 30 |

Secara keseluruhan masih ada **166 dari 228 kombinasi provinsi-komponen** yang belum memenuhi syarat minimal satu entri dengan gambar valid. Saat ini Gorontalo satu-satunya provinsi yang memenuhi keenam komponen sekaligus. Selain 25 entri bergambar yang ditambahkan pada batch sebelumnya, 14 foto baru kini ditautkan ke entri yang sudah ada: Rumah adat di Jawa Tengah, Kalimantan Barat, Kalimantan Utara, Lampung, Maluku, Maluku Utara, Nusa Tenggara Barat, Papua Pegunungan, Sulawesi Selatan, dan Sumatera Utara; Pakaian adat di Sulawesi Selatan; serta Alat musik di Bali, Banten, dan Bengkulu. Delapan foto cagar budaya terverifikasi juga ditambahkan untuk Benteng Marlborough, Benteng Indrapatra, Benteng Speelwijk, Museum Fatahillah, Candi Barong, Kompleks Pesanggrahan Ambarukmo, Istana Gunung Tabur, dan Kompleks Percandian Gedongsongo. Sumber dan status penggunaan dicatat di [ASSET_SOURCES.csv](./ASSET_SOURCES.csv); kredit foto tercatat di [assets/CREDITS.md](./assets/CREDITS.md) dan [assets/CREDITS-foto-otomatis.md](./assets/CREDITS-foto-otomatis.md).

Catatan cagar budaya: ada sebelas baris foto tertaut. Sepuluh file lolos validasi tampilan; satu path foto Borobudur sengaja ditolak oleh validasi tampilan proyek sampai sumbernya ditinjau/diizinkan. Hanya Bekas Tangga 12 (Lokasi) yang belum mempunyai baris foto tertaut karena foto yang dapat diverifikasi belum ditemukan.

### Pemeriksaan kecocokan foto tertaut

Pemeriksaan silang terbaru menemukan sumber untuk seluruh 66 path gambar yang tertaut pada lima tabel kategori; tidak ada yang ditandai `ditolak` atau `tidak digunakan` di daftar sumber. Foto yang sebelumnya diketahui tidak sesuai—misalnya foto Mie Aceh berlokasi di Tangerang, Papeda dari Seram, dan gambar Tari Tide-Tide berupa iklan—tidak tertaut sebagai gambar yang ditampilkan. Empat belas foto yang baru ditambahkan diperiksa metadata dan visualnya. Pemeriksaan ini belum merupakan tinjauan visual satu per satu terhadap seluruh foto lama, sehingga kecocokan semua foto lama belum dapat dijamin.

## Cara membaca matriks

- Lima komponen pertama ditulis **file valid / jumlah entri**. Contoh `1/3` berarti tiga entri tersedia, satu memiliki path gambar yang menunjuk ke file yang ada, dan dua entri tidak memiliki path gambar.
- `0/0` berarti belum ada entri untuk komponen tersebut; `0/n` berarti ada `n` entri, tetapi belum ada path gambar yang valid.
- Kolom cagar ditulis **objek cagar / foto valid / objek tanpa foto**. Foto dihitung dari relasi `foto_cagar_budaya.cagar_budaya_id`; objek tanpa foto berarti tidak mempunyai baris foto tertaut.
- “Kosong” mencakup `NULL` atau string kosong/whitespace. Path yang terisi tetapi file lokalnya tidak ada dihitung sebagai **file hilang**.

## Matriks per provinsi (snapshot audit awal)

| ID | Provinsi | Rumah adat | Pakaian adat | Tarian daerah | Alat musik | Makanan khas | Cagar (objek/foto/tanpa foto) |
|---:|---|---:|---:|---:|---:|---:|---:|
| 1 | Aceh | 0/0 | 0/0 | 0/1 | 0/0 | 0/1 | 1/0/1 |
| 2 | Bali | 0/1 | 0/1 | 0/1 | 0/1 | 0/1 | 0/0/0 |
| 3 | Banten | 0/0 | 0/0 | 0/0 | 0/1 | 0/1 | 1/0/1 |
| 4 | Bengkulu | 0/1 | 0/1 | 0/1 | 0/1 | 0/1 | 1/0/1 |
| 5 | DI Yogyakarta | 0/0 | 0/0 | 0/1 | 0/0 | 0/1 | 2/0/2 |
| 6 | DKI Jakarta | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 1/0/1 |
| 7 | Gorontalo | 1/1 | 2/3 | 0/2 | 1/3 | 5/7 | 2/2/0 |
| 8 | Jambi | 0/0 | 0/0 | 0/0 | 0/1 | 0/0 | 0/0/0 |
| 9 | Jawa Barat | 0/0 | 0/1 | 0/1 | 0/2 | 0/0 | 0/0/0 |
| 10 | Jawa Tengah | 0/1 | 0/0 | 0/0 | 0/0 | 0/1 | 2/1/1 |
| 11 | Jawa Timur | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 12 | Kalimantan Barat | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 13 | Kalimantan Selatan | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 14 | Kalimantan Tengah | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 15 | Kalimantan Timur | 0/0 | 0/1 | 0/0 | 0/0 | 0/0 | 1/0/1 |
| 16 | Kalimantan Utara | 0/1 | 0/1 | 0/1 | 0/1 | 0/0 | 0/0/0 |
| 17 | Kepulauan Bangka Belitung | 0/0 | 0/0 | 0/0 | 0/1 | 0/0 | 0/0/0 |
| 18 | Kepulauan Riau | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 1/0/1 |
| 19 | Lampung | 0/1 | 0/1 | 0/1 | 0/1 | 0/0 | 0/0/0 |
| 20 | Maluku | 0/1 | 0/1 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 21 | Maluku Utara | 0/1 | 0/1 | 0/3 | 0/2 | 0/0 | 0/0/0 |
| 22 | Nusa Tenggara Barat | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 23 | Nusa Tenggara Timur | 0/1 | 0/1 | 0/1 | 0/1 | 0/0 | 0/0/0 |
| 24 | Papua | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 25 | Papua Barat | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 26 | Papua Barat Daya | 0/0 | 0/0 | 0/0 | 0/1 | 0/0 | 0/0/0 |
| 27 | Papua Pegunungan | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 28 | Papua Selatan | 0/0 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 29 | Papua Tengah | 0/0 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 30 | Riau | 0/0 | 0/0 | 0/1 | 0/1 | 0/1 | 0/0/0 |
| 31 | Sulawesi Barat | 0/0 | 0/1 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 32 | Sulawesi Selatan | 0/1 | 0/1 | 0/1 | 0/1 | 0/1 | 0/0/0 |
| 33 | Sulawesi Tengah | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 34 | Sulawesi Tenggara | 0/0 | 0/0 | 0/0 | 0/0 | 0/1 | 0/0/0 |
| 35 | Sulawesi Utara | 0/0 | 0/0 | 0/0 | 0/1 | 0/0 | 0/0/0 |
| 36 | Sumatera Barat | 0/1 | 0/0 | 0/1 | 0/0 | 0/1 | 0/0/0 |
| 37 | Sumatera Selatan | 0/1 | 0/0 | 0/0 | 0/0 | 0/0 | 0/0/0 |
| 38 | Sumatera Utara | 0/1 | 0/0 | 0/1 | 0/1 | 0/1 | 0/0/0 |

## Rekap total kekurangan (snapshot audit awal)

| Komponen | Entri tersedia | Provinsi dengan entri | Path kosong | Path terisi, file hilang | Entri dengan file valid | Provinsi tanpa entri | Provinsi dengan ≥1 file valid |
|---|---:|---:|---:|---:|---:|---:|---:|
| Rumah adat | 18 | 18 | 17 | 0 | 1 | 20 | 1 |
| Pakaian adat | 14 | 12 | 12 | 0 | 2 | 26 | 1 |
| Tarian daerah | 17 | 14 | 17 | 0 | 0 | 24 | 0 |
| Alat musik | 20 | 16 | 19 | 0 | 1 | 22 | 1 |
| Makanan khas | 25 | 19 | 20 | 0 | 5 | 19 | 1 |
| **Lima kategori** | **94** | — | **85** | **0** | **9** | — | — |
| Cagar budaya | 12 objek | 9 | **9 objek tanpa baris foto** | **0** | **3 foto valid** | 29 | 2 |

**Kekurangan terhadap syarat minimum “minimal satu entri dengan file gambar valid”:**

- Rumah adat: **37 provinsi** belum memenuhi.
- Pakaian adat: **37 provinsi** belum memenuhi.
- Tarian daerah: **38 provinsi** belum memenuhi.
- Alat musik: **37 provinsi** belum memenuhi.
- Makanan khas: **37 provinsi** belum memenuhi.
- Cagar budaya beserta foto tertaut: **36 provinsi** belum memenuhi.

Pada lima tabel kategori, semua 85 kekurangan gambar berasal dari kolom `gambar` yang `NULL`/kosong. Tidak ditemukan path `gambar` terisi yang file-nya hilang. Pada foto cagar budaya, ketiga nilai `nama_file` terisi menunjuk ke file yang ada; tidak ada nama file kosong atau path rusak pada baris foto yang ditemukan.

## Entri yang sudah ada tetapi kolom gambar kosong

Nama berikut berasal dari baris data yang sudah tersimpan. Semua memiliki `gambar` `NULL`/kosong, bukan path rusak.

### Rumah adat — 17 entri tanpa gambar

- Bali — Rumah Adat Bali
- Bengkulu — Rumah Adat Rejang
- Jawa Tengah — Rumah Joglo
- Kalimantan Barat — Rumah Radakng
- Kalimantan Selatan — Rumah Bubungan Tinggi
- Kalimantan Tengah — Huma Gantung Buntoi
- Kalimantan Utara — Rumah Baloi
- Lampung — Nuwo Sesat
- Maluku — Baileo
- Maluku Utara — Rumah Adat Sasadu
- Nusa Tenggara Barat — Rumah Bale
- Nusa Tenggara Timur — Uma Kelada
- Papua Pegunungan — Honai
- Sulawesi Selatan — Tongkonan
- Sumatera Barat — Rumah Gadang
- Sumatera Selatan — Rumah Limas
- Sumatera Utara — Rumah Bolon

### Pakaian adat — 12 entri tanpa gambar

- Bali — Payas Agung
- Bengkulu — Kain Besurek
- Gorontalo — Paluwala/Makuta
- Jawa Barat — Iket Sunda
- Kalimantan Timur — Miskat
- Kalimantan Utara — Baju Dayak Kalimantan Utara
- Lampung — Baju Adat Lampung
- Maluku — Baju Cele
- Maluku Utara — Manteren Lamo
- Nusa Tenggara Timur — Pakaian Adat Suku Sabu
- Sulawesi Barat — Pattuqduq Towaine
- Sulawesi Selatan — Baju bodo

### Tarian daerah — 17 entri tanpa gambar

- Aceh — Saman
- Bali — Tari Kecak
- Bengkulu — Tari Andun
- DI Yogyakarta — Tari Serimpi
- Gorontalo — Molapi Saronde; Dana-Dana
- Jawa Barat — Tari Jaipong
- Kalimantan Utara — Tari Jepen
- Lampung — Tari Sembah
- Maluku Utara — Tari Soya-Soya; Tari Tide-Tide; Tari Dengedenge
- Nusa Tenggara Timur — Tari Cerana
- Riau — Tari Zapin
- Sulawesi Selatan — Tari Kipas Pakkarena
- Sumatera Barat — Tari Piring
- Sumatera Utara — Tari Tor Tor

### Alat musik — 19 entri tanpa gambar

- Bali — Rindik
- Banten — Calung Banten
- Bengkulu — Dol
- Gorontalo — Gambusi; Marwas
- Jambi — Serangko
- Jawa Barat — Calung; Angklung
- Kalimantan Utara — Babun
- Kepulauan Bangka Belitung — Dambus
- Lampung — Gamolan
- Maluku Utara — Fu; Arababu
- Nusa Tenggara Timur — Sasando
- Papua Barat Daya — Krombi
- Riau — Gambus Melayu
- Sulawesi Selatan — Keso
- Sulawesi Utara — Kulintang
- Sumatera Utara — Aramba

### Makanan khas — 20 entri tanpa gambar

- Aceh — Mie Aceh
- Bali — Ayam Betutu
- Banten — Sate Bandeng
- Bengkulu — Pendap
- DI Yogyakarta — Gudeg
- DKI Jakarta — Kerak Telor
- Gorontalo — Sate Balanga; Sayur Putungo
- Jawa Tengah — Lumpia Semarang
- Jawa Timur — Rawon
- Kepulauan Riau — Gonggong
- Papua — Papeda
- Papua Barat — Ikan Bakar Manokwari
- Riau — Gulai Ikan Patin
- Sulawesi Barat — Jepa
- Sulawesi Selatan — Coto Makassar
- Sulawesi Tengah — Kaledo
- Sulawesi Tenggara — Sinonggi
- Sumatera Barat — rendang
- Sumatera Utara — Soto Medan

## Cagar budaya dan foto tertaut

Kolom provinsi pada `cagar_budaya` dicocokkan dengan `provinsi.nama_provinsi`; foto dicocokkan melalui `foto_cagar_budaya.cagar_budaya_id`.

**9 objek cagar budaya tanpa baris foto tertaut:**

- Aceh — Benteng Indrapatra
- Banten — Benteng Speelwijk
- Bengkulu — Benteng Marlborough
- DI Yogyakarta — Candi Barong; Kompleks Pesanggrahan Ambarukmo
- DKI Jakarta — Museum Fatahillah
- Jawa Tengah — Kompleks Percandian Gedongsongo
- Kalimantan Timur — Istana Gunung Tabur
- Kepulauan Riau — Bekas Tangga 12 (Lokasi)

**Foto cagar budaya yang tertaut dan file lokalnya ditemukan (11):**

| Provinsi | Objek | `nama_file` |
|---|---|---|
| Gorontalo | Benteng Otanaha | `assets/images/cagar-budaya/benteng-otanaha-hendrik-saleh.jpg` |
| Gorontalo | Benteng Ulupahu | `assets/images/cagar-budaya/benteng-ulupahu-hendrik-saleh.jpg` |
| Jawa Tengah | Borobudur Temple Compounds | `assets/images/cagar-budaya/borobudur-northwest-view-905aec75d7af12e2.jpg` |
| Bengkulu | Benteng Marlborough | `assets/images/cagar-budaya/benteng-marlborough-bengkulu.jpg` |
| Aceh | Benteng Indrapatra | `assets/images/cagar-budaya/benteng-indrapatra-aceh.jpg` |
| Banten | Benteng Speelwijk | `assets/images/cagar-budaya/benteng-speelwijk-banten.jpg` |
| DKI Jakarta | Museum Fatahillah | `assets/images/cagar-budaya/museum-fatahillah-dki-jakarta.jpg` |
| DI Yogyakarta | Candi Barong | `assets/images/cagar-budaya/candi-barong-di-yogyakarta.jpg` |
| DI Yogyakarta | Kompleks Pesanggrahan Ambarukmo | `assets/images/cagar-budaya/pesanggrahan-ambarukmo-di-yogyakarta.jpg` |
| Kalimantan Timur | Istana Gunung Tabur | `assets/images/cagar-budaya/istana-gunung-tabur-kalimantan-timur.jpg` |
| Jawa Tengah | Kompleks Percandian Gedongsongo | `assets/images/cagar-budaya/gedongsongo-jawa-tengah.jpg` |

29 provinsi belum memiliki entri `cagar_budaya`; satu objek tersisa tanpa foto; delapan provinsi memiliki setidaknya satu foto valid tertaut.

## Entri dengan file gambar valid pada lima kategori (snapshot audit awal)

Semua sembilan path valid untuk lima kategori berada di data Gorontalo.

| Kategori | Entri | Path lokal yang ditemukan |
|---|---|---|
| Rumah adat | Dulohupa | `assets/images/budaya/gorontalo/dulohupa.jpg` |
| Pakaian adat | Bili'u | `assets/images/budaya/gorontalo/biliu-gorontalo.jpg` |
| Pakaian adat | Wolimomo | `assets/images/budaya/gorontalo/wolimomo-gorontalo.jpg` |
| Alat musik | Polopalo | `assets/images/budaya/gorontalo/polopalo-gorontalo.jpg` |
| Makanan khas | Ayam Iloni | `assets/images/budaya/gorontalo/ayam-iloni.jpg` |
| Makanan khas | Ilabulo | `assets/images/budaya/gorontalo/ilabulo-gorontalo.jpg` |
| Makanan khas | Bilenthango | `assets/images/budaya/gorontalo/bilenthango.jpg` |
| Makanan khas | Perkedel Nike | `assets/images/budaya/gorontalo/perkedel-nike.jpg` |
| Makanan khas | Binte Biluhuta | `assets/images/budaya/gorontalo/binte-biluhuta.jpg` |

**Catatan batas audit awal:** file aset yang ada di folder tetapi tidak direferensikan oleh baris data tidak dihitung sebagai gambar valid untuk entri. Tabel “Entri dengan file gambar valid” di atas juga berasal dari snapshot awal; gunakan tabel “Pembaruan status setelah pengayaan” untuk cakupan terkini. Perubahan data mencakup pengisian path gambar untuk 17 entri yang sudah ada, penambahan entri Tandako, batch 25 entri budaya dengan foto berlisensi dan kredit tercatat, serta delapan foto cagar budaya terverifikasi. Cagar budaya masih memiliki satu objek tanpa foto yang dapat diverifikasi.
