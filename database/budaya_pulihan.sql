-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2026 pada 14.54
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `budaya_pulihan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat_musik`
--

CREATE TABLE `alat_musik` (
  `id_musik` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_alat_musik` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `asal_daerah` varchar(150) DEFAULT NULL,
  `bahan` text DEFAULT NULL,
  `cara_memainkan` text DEFAULT NULL,
  `fungsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat_musik`
--

INSERT INTO `alat_musik` (`id_musik`, `id_provinsi`, `nama_alat_musik`, `deskripsi`, `gambar`, `asal_daerah`, `bahan`, `cara_memainkan`, `fungsi`) VALUES
(1, 35, 'Kulintang', 'Xylophone of Minahasan people from North Sulawesi, Indonesia', NULL, 'Sulawesi Utara', NULL, NULL, NULL),
(2, 9, 'Calung', 'Alat musik bambu tradisional Sunda yang dimainkan dengan dipukul.', NULL, 'Jawa Barat', NULL, NULL, NULL),
(3, 3, 'Calung Banten', 'Calung Banten menggunakan alat bambu yang dimainkan dengan dipukul; sumber membahas tradisi musik Banten.', 'assets/images/budaya/banten/calung-renteng-banten.jpg', 'Banten', NULL, NULL, NULL),
(4, 9, 'Angklung', 'Alat musik bambu yang dimainkan dengan digoyangkan; sumber mengaitkannya dengan masyarakat Sunda.', 'assets/images/alat-musik-angklung-udjo.jpg', 'Jawa Barat', NULL, NULL, NULL),
(5, 7, 'Polopalo', 'Alat musik pukul tradisional Gorontalo dari bambu yang dimainkan dengan dipukulkan pada permukaan keras.', 'assets/images/budaya/gorontalo/polopalo-gorontalo.jpg', 'Gorontalo', NULL, NULL, NULL),
(6, 7, 'Gambusi', 'Alat musik petik tradisional Gorontalo dengan beberapa senar yang dimainkan menggunakan plektrum.', NULL, 'Gorontalo', NULL, NULL, NULL),
(7, 7, 'Marwas', 'Alat musik perkusi Gorontalo berbentuk seperti gendang kecil yang dimainkan dengan tangan.', NULL, 'Gorontalo', NULL, NULL, NULL),
(8, 2, 'Rindik', 'Alat musik tradisional Bali berbahan bambu.', 'assets/images/budaya/bali/rindik-museum-musik-dunia.jpg', 'Bali', NULL, NULL, NULL),
(9, 4, 'Dol', 'Alat musik tabuh berukuran besar yang disebut sebagai musik tradisional Bengkulu.', 'assets/images/budaya/bengkulu/dol-bengkulu.jpg', 'Bengkulu', NULL, NULL, NULL),
(10, 8, 'Serangko', 'Serangko adalah alat musik tradisional Jambi yang dibuat dari tanduk kerbau.', NULL, 'Jambi', NULL, NULL, NULL),
(11, 17, 'Dambus', 'Dambus adalah alat musik petik tradisional Melayu Bangka Belitung yang mengiringi lagu dan Tari Dincak dalam pesta pernikahan maupun upacara adat.', NULL, 'Kepulauan Bangka Belitung', NULL, NULL, NULL),
(12, 23, 'Sasando', 'Sasando adalah alat musik petik tradisional dari Pulau Rote, Nusa Tenggara Timur, dengan tabung bambu dan resonator dari daun lontar.', NULL, 'Nusa Tenggara Timur', NULL, NULL, NULL),
(13, 26, 'Krombi', 'Krombi adalah alat musik tradisional Suku Tehit di Kabupaten Sorong Selatan, terbuat dari kayu dan senar serat alam serta dimainkan dengan diketuk atau dipetik.', NULL, 'Papua Barat Daya', NULL, NULL, NULL),
(14, 38, 'Aramba', 'Aramba merupakan alat musik tradisional dari Nias, Sumatera Utara. Instrumen berbahan logam ini dimainkan dengan cara dipukul dan digunakan dalam berbagai kegiatan masyarakat, termasuk upacara dan acara adat. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/8-alat-musik-tradisional-dari-berbagai-daerah-di-indonesia', NULL, 'Sumatera Utara', NULL, NULL, NULL),
(15, 30, 'Gambus Melayu', 'Gambus Melayu berkembang di kalangan masyarakat Melayu pesisir, termasuk di sejumlah wilayah Riau. Alat musik berdawai ini dimainkan dengan cara dipetik dan dapat mengiringi nyanyian bersyair Islami. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/8-alat-musik-tradisional-dari-berbagai-daerah-di-indonesia', NULL, 'Riau', NULL, NULL, NULL),
(16, 32, 'Keso', 'Keso atau kesok-kesok merupakan alat musik gesek yang dilestarikan dalam budaya masyarakat Makassar, Sulawesi Selatan. Alat ini memiliki badan resonansi dan dua dawai, serta digunakan dalam tradisi seni sinrilik. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/8-alat-musik-tradisional-dari-berbagai-daerah-di-indonesia', NULL, 'Sulawesi Selatan', NULL, NULL, NULL),
(17, 19, 'Gamolan', 'Gamolan merupakan alat musik tradisional Lampung yang menyerupai gamelan tetapi menggunakan bilah-bilah bambu. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/tari-sembah', NULL, 'Lampung', NULL, NULL, NULL),
(18, 16, 'Babun', 'Babun merupakan alat musik tradisional khas Kalimantan Utara yang berfungsi menjaga ritme dalam tari-tarian dan upacara adat. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/babun', NULL, 'Kalimantan Utara', NULL, NULL, NULL),
(19, 21, 'Fu', 'Fu merupakan alat musik tiup tradisional Maluku Utara yang terbuat dari cangkang kerang dan dahulu digunakan sebagai penanda atau alat komunikasi. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Maluku Utara', NULL, NULL, NULL),
(20, 21, 'Arababu', 'Arababu adalah alat musik gesek tradisional yang dikenal di Maluku Utara, terutama dalam tradisi musik Ternate. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Ternate dan Maluku Utara', 'Memiliki resonator yang secara tradisional dibuat dari tempurung kelapa atau bahan sejenis, dengan bagian leher dan senar.', 'Digesek menggunakan busur.', 'Mengiringi lagu dan pertunjukan musik tradisional.'),
(21, 6, 'Tanjidor', 'Kesenian musik tradisional Betawi yang dimainkan berkelompok dengan ansambel alat tiup dan perkusi.', 'assets/images/budaya/dki-jakarta/tanjidor.jpg', 'DKI Jakarta', NULL, NULL, NULL),
(22, 10, 'Gamelan Jawa', 'Ansambel musik tradisional Jawa yang memadukan instrumen seperti gong dan bilah logam, dimainkan bersama dalam satu perangkat.', 'assets/images/budaya/jawa-tengah/gamelan-jawa.jpg', 'Jawa Tengah', NULL, NULL, NULL),
(23, 13, 'Panting', 'Alat musik petik tradisional Banjar yang dimainkan dalam kelompok musik Panting.', 'assets/images/budaya/kalimantan-selatan/panting-marwan-mohamad.jpg', 'Kalimantan Selatan', NULL, NULL, NULL),
(24, 27, 'Pikon', 'Alat musik tradisional Papua yang dimainkan dengan getaran pada bilah dan rongga mulut; foto sumber secara khusus mengidentifikasikannya sebagai pikon.', 'assets/images/budaya/papua-pegunungan/pikon-nurul-ichlasiah.jpg', 'Papua Pegunungan', NULL, NULL, NULL),
(25, 28, 'Tifa Asmat', 'Tifa adalah alat musik pukul yang digunakan masyarakat Asmat; foto sumber mendokumentasikan seorang Asmat dengan tifa.', 'assets/images/budaya/papua-selatan/tifa-asmat-1958.jpg', 'Papua Selatan', NULL, NULL, NULL),
(26, 36, 'Saluang', 'Alat musik tiup tradisional Minangkabau yang dibuat dari bambu dan dimainkan dengan teknik tiupan berkelanjutan.', 'assets/images/budaya/sumatera-barat/saluang.jpg', 'Sumatera Barat', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cagar_budaya`
--

CREATE TABLE `cagar_budaya` (
  `id` int(11) NOT NULL,
  `nama_cagar_budaya` varchar(200) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kabupaten_kota` varchar(100) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `kategori` enum('Benda','Bangunan','Struktur','Situs','Kawasan') NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `sejarah` text DEFAULT NULL,
  `nilai_penting` text DEFAULT NULL,
  `tahun_penetapan` year(4) DEFAULT NULL,
  `nomor_register` varchar(100) DEFAULT NULL,
  `status_penetapan` varchar(100) DEFAULT NULL,
  `sumber_informasi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cagar_budaya`
--

INSERT INTO `cagar_budaya` (`id`, `nama_cagar_budaya`, `provinsi`, `kabupaten_kota`, `kecamatan`, `alamat`, `kategori`, `deskripsi`, `sejarah`, `nilai_penting`, `tahun_penetapan`, `nomor_register`, `status_penetapan`, `sumber_informasi`, `created_at`, `updated_at`) VALUES
(1, 'Borobudur Temple Compounds', 'Jawa Tengah', NULL, NULL, NULL, 'Kawasan', 'Kompleks candi Buddha yang dibangun pada abad ke-8 dan ke-9 di Kedu Valley, Jawa Tengah.', 'Dibangun pada abad ke-8 dan ke-9 pada masa Dinasti Syailendra.', 'Tercatat pada Daftar Warisan Dunia UNESCO sebagai properti nomor 592.', NULL, NULL, 'Warisan Dunia UNESCO; status nasional belum diverifikasi', 'https://whc.unesco.org/en/list/592/', '2026-12-03 05:43:46', '2026-12-03 05:43:46'),
(2, 'Benteng Otanaha', 'Gorontalo', 'Kota Gorontalo', 'Kota Barat', 'Kelurahan Dembe I', 'Bangunan', 'Bangunan benteng cagar budaya di Kelurahan Dembe I, Kecamatan Kota Barat, Kota Gorontalo, Gorontalo.', 'Ditetapkan sebagai Cagar Budaya Peringkat Nasional melalui Peraturan Menteri Kebudayaan dan Pariwisata Nomor PM.30/PW.007/MKP/2008 tanggal 23 Mei 2008.', NULL, '2008', 'PM.30/PW.007/MKP/2008', 'Peringkat Nasional', 'https://repositori.kemendikdasmen.go.id/14711/1/Himpunan%20peraturan%20menteri%20kebudayaan%20dan%20pariwisata%20tahun%202008.pdf', '2026-12-04 02:38:46', '2026-12-04 02:38:46'),
(3, 'Benteng Ulupahu', 'Gorontalo', 'Kota Gorontalo', 'Kota Barat', 'Kelurahan Dembe', 'Bangunan', 'Bangunan benteng cagar budaya di Kelurahan Dembe, Kecamatan Kota Barat, Kota Gorontalo, Gorontalo.', 'Ditetapkan sebagai Cagar Budaya Peringkat Nasional melalui Peraturan Menteri Kebudayaan dan Pariwisata Nomor PM.30/PW.007/MKP/2008 tanggal 23 Mei 2008.', NULL, '2008', 'PM.30/PW.007/MKP/2008', 'Peringkat Nasional', 'https://repositori.kemendikdasmen.go.id/14711/1/Himpunan%20peraturan%20menteri%20kebudayaan%20dan%20pariwisata%20tahun%202008.pdf', '2026-12-04 02:38:46', '2026-12-04 02:38:46'),
(4, 'Benteng Marlborough', 'Bengkulu', NULL, NULL, NULL, 'Bangunan', 'Benteng peninggalan Inggris di Bengkulu yang dibangun pada abad ke-18; sumber Indonesia.travel menyebutnya dikelola sebagai kawasan cagar budaya.', NULL, NULL, '2004', 'KM.10/PW.007/MKP/2004', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000059', '2026-12-04 02:57:40', '2026-12-04 05:01:09'),
(5, 'Benteng Indrapatra', 'Aceh', 'Kabupaten Aceh Besar', NULL, NULL, 'Situs', 'Benteng pertahanan bersejarah di pesisir utara Aceh, berada di Kabupaten Aceh Besar.', 'Portal Budaya Kita mencatat objek ini sebagai Cagar Budaya peringkat nasional dengan SK 014/M/1999 tanggal 12 Januari 1999.', NULL, '1999', '014/M/1999', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000004', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(6, 'Benteng Speelwijk', 'Banten', 'Kota Serang', NULL, NULL, 'Bangunan', 'Benteng peninggalan kolonial di kawasan Banten Lama, Kota Serang, yang menjadi bagian dari jejak sejarah Kesultanan Banten dan kolonialisme Belanda.', 'Portal Budaya Kita mencatat objek ini sebagai Cagar Budaya peringkat nasional dengan SK 139/M/1998 tanggal 16 Juni 1998.', NULL, '1998', '139/M/1998', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000240', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(7, 'Museum Fatahillah', 'DKI Jakarta', 'Kota Administrasi Jakarta Barat', NULL, NULL, 'Bangunan', 'Bangunan bersejarah yang pada masa Batavia digunakan sebagai gedung balai kota dan kini menjadi Museum Sejarah Jakarta.', 'Portal Budaya Kita mencatat Museum Fatahillah sebagai Cagar Budaya peringkat nasional dengan SK 0128/M/1988 tanggal 27 Februari 1988.', NULL, '1988', '0128/M/1988', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000131', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(8, 'Candi Barong', 'DI Yogyakarta', 'Kabupaten Sleman', NULL, NULL, 'Bangunan', 'Kompleks candi bercorak Hindu di Kabupaten Sleman, dikenal dengan hiasan kala atau barongan yang menjadi asal penyebutan nama Candi Barong.', 'Portal Budaya Kita mencatat Candi Barong sebagai Cagar Budaya peringkat kabupaten/kota dengan SK 5.9/Kep.KDH/A/2018 tanggal 9 Januari 2018. Kajian bentuk bangunan dan ornamen memperkirakan candi berasal dari abad ke-9 hingga ke-10 Masehi.', NULL, '2018', '5.9/Kep.KDH/A/2018', 'Peringkat Kabupaten/Kota', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000093', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(9, 'Kompleks Pesanggrahan Ambarukmo', 'DI Yogyakarta', 'Kabupaten Sleman', NULL, NULL, 'Bangunan', 'Kompleks pesanggrahan bersejarah di Kabupaten Sleman yang tercatat dalam basis data Cagar Budaya Kemendikdasmen.', 'Portal Budaya Kita mencatat objek ini sebagai Cagar Budaya peringkat nasional dengan SK PM.25/PW.007/MKP/2007 tanggal 26 Maret 2007.', NULL, '2007', 'PM.25/PW.007/MKP/2007', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000112', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(10, 'Istana Gunung Tabur', 'Kalimantan Timur', 'Kabupaten Berau', NULL, NULL, 'Bangunan', 'Istana bersejarah Kesultanan Gunung Tabur yang berada di Kabupaten Berau, Kalimantan Timur.', 'Portal Budaya Kita mencatat Istana Gunung Tabur sebagai Cagar Budaya peringkat nasional dengan SK 012/M/1999 tanggal 12 Januari 1999.', NULL, '1999', '012/M/1999', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000480', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(11, 'Bekas Tangga 12 (Lokasi)', 'Kepulauan Riau', 'Kabupaten Lingga', NULL, NULL, 'Bangunan', 'Objek cagar budaya yang tercatat dengan nama Bekas Tangga 12 (Lokasi) di Kabupaten Lingga, Kepulauan Riau.', 'Portal Budaya Kita mencatat objek ini sebagai Cagar Budaya peringkat kabupaten/kota dengan SK 08/KPTS/I/2010 tanggal 14 Januari 2010.', NULL, '2010', '08/KPTS/I/2010', 'Peringkat Kabupaten/Kota', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB002344', '2026-12-04 05:01:09', '2026-12-04 05:01:09'),
(12, 'Kompleks Percandian Gedongsongo', 'Jawa Tengah', 'Kabupaten Semarang', NULL, NULL, 'Struktur', 'Kompleks percandian di Kabupaten Semarang yang tercatat sebagai Cagar Budaya dalam basis data resmi Kemendikdasmen.', 'Portal Budaya Kita mencatat objek ini sebagai Cagar Budaya peringkat nasional dengan SK PM.24/PW.007/MKP/2007 tanggal 26 Maret 2007.', NULL, '2007', 'PM.24/PW.007/MKP/2007', 'Peringkat Nasional', 'https://referensi.data.kemendikdasmen.go.id/budayakita/cagarbudaya/objek/KB000370', '2026-12-04 05:01:09', '2026-12-04 05:01:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `foto_cagar_budaya`
--

CREATE TABLE `foto_cagar_budaya` (
  `id` int(11) NOT NULL,
  `cagar_budaya_id` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `sumber_foto` text DEFAULT NULL,
  `fotografer` varchar(150) DEFAULT NULL,
  `lisensi` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `foto_cagar_budaya`
--

INSERT INTO `foto_cagar_budaya` (`id`, `cagar_budaya_id`, `nama_file`, `keterangan`, `sumber_foto`, `fotografer`, `lisensi`, `created_at`) VALUES
(1, 1, 'assets/images/cagar-budaya/borobudur-northwest-view-905aec75d7af12e2.jpg', 'Borobudur temple view from northwest plateau, Central Java, Indonesia.', 'https://commons.wikimedia.org/wiki/File:Borobudur-Nothwest-view.jpg', 'Gunawan Kartapranata', 'Public domain', '2026-12-03 05:43:46'),
(2, 2, 'assets/images/cagar-budaya/benteng-otanaha-hendrik-saleh.jpg', 'Benteng Otanaha', 'https://commons.wikimedia.org/wiki/File:Benteng_Otanaha.jpg', 'Hendrik Saleh', 'CC BY-SA 4.0', '2026-12-04 02:38:46'),
(3, 3, 'assets/images/cagar-budaya/benteng-ulupahu-hendrik-saleh.jpg', 'Benteng Ulupahu', 'https://commons.wikimedia.org/wiki/File:Benteng_Ulupahu.jpg', 'Hendrik Saleh', 'CC BY-SA 4.0', '2026-12-04 02:38:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `provinsi` varchar(400) NOT NULL,
  `kabupaten_kota` varchar(400) NOT NULL,
  `kecamatan` varchar(400) NOT NULL,
  `desa_kelurahan` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `login`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `makanan_khas`
--

CREATE TABLE `makanan_khas` (
  `id_makanan` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_makanan` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `asal_daerah` varchar(150) DEFAULT NULL,
  `bahan_utama` text DEFAULT NULL,
  `cara_penyajian` text DEFAULT NULL,
  `keunikan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `makanan_khas`
--

INSERT INTO `makanan_khas` (`id_makanan`, `id_provinsi`, `nama_makanan`, `deskripsi`, `gambar`, `asal_daerah`, `bahan_utama`, `cara_penyajian`, `keunikan`) VALUES
(1, 36, 'rendang', 'olahan daging yang berbumbu khas Minangkabau', 'assets/images/makanan-rendang-padang.jpg', 'Sumatera Barat', NULL, NULL, NULL),
(2, 3, 'Sate Bandeng', 'Hidangan ikan bandeng yang diolah tanpa duri; sumber menempatkannya di Banten, termasuk Serang.', NULL, 'Banten', NULL, NULL, NULL),
(3, 7, 'Ayam Iloni', 'Hidangan ayam berbumbu rempah; sumber mencantumkannya sebagai makanan khas Gorontalo.', 'assets/images/budaya/gorontalo/ayam-iloni.jpg', 'Gorontalo', NULL, NULL, NULL),
(4, 7, 'Ilabulo', 'Kudapan berbahan sagu, hati/ampela ayam, rempah, dan santan yang dibungkus daun pisang; sumber mencantumkannya sebagai makanan khas Gorontalo.', 'assets/images/budaya/gorontalo/ilabulo-gorontalo.jpg', 'Gorontalo', NULL, NULL, NULL),
(5, 7, 'Bilenthango', 'Hidangan ikan berbumbu cabai, bawang merah, dan tomat; dimasak di wajan dengan daun pisang tanpa dibalik.', 'assets/images/budaya/gorontalo/bilenthango.jpg', 'Gorontalo', NULL, NULL, NULL),
(6, 7, 'Perkedel Nike', 'Olahan ikan nike kecil dari Danau Limboto atau perairan sekitarnya dengan rempah dan kemangi; dapat dikukus atau digoreng.', 'assets/images/budaya/gorontalo/perkedel-nike.jpg', 'Gorontalo', NULL, NULL, NULL),
(7, 7, 'Binte Biluhuta', 'Sup jagung dengan ikan cakalang asap, kelapa parut, dan kemangi.', 'assets/images/budaya/gorontalo/binte-biluhuta.jpg', 'Gorontalo', NULL, NULL, NULL),
(8, 7, 'Sate Balanga', 'Sate daging sapi atau kambing yang dimasak dalam wajan besar, bukan dibakar, dengan bumbu rempah dan santan.', NULL, 'Gorontalo', NULL, NULL, NULL),
(9, 7, 'Sayur Putungo', 'Olahan jantung pisang muda dengan rempah dan ikan cakalang.', NULL, 'Gorontalo', NULL, NULL, NULL),
(10, 1, 'Mie Aceh', 'Hidangan khas Aceh berbahan mi kuning tebal dengan bumbu rempah kuat, disajikan goreng atau berkuah.', NULL, 'Aceh', NULL, NULL, NULL),
(11, 2, 'Ayam Betutu', 'Hidangan ayam yang dimasak dengan bumbu betutu khas Bali yang kaya rempah.', NULL, 'Bali', NULL, NULL, NULL),
(12, 4, 'Pendap', 'Olahan ikan berbumbu rempah yang dibungkus daun talas lalu dimasak dalam waktu lama.', NULL, 'Bengkulu', NULL, NULL, NULL),
(13, 5, 'Gudeg', 'Hidangan berbahan nangka muda yang dimasak dengan santan dan gula aren, serta dikenal sebagai salah satu kuliner identitas Yogyakarta.', NULL, 'DI Yogyakarta', NULL, NULL, NULL),
(14, 11, 'Rawon', 'Sup daging khas Jawa Timur dengan kuah hitam dari kluwek yang disebut sebagai ikon kuliner provinsi.', 'assets/images/budaya/jawa-timur/rawon.jpg', 'Jawa Timur', NULL, NULL, NULL),
(15, 30, 'Gulai Ikan Patin', 'Gulai ikan patin merupakan kuliner khas Riau berkuah kuning dengan bumbu rempah.', NULL, 'Riau', NULL, NULL, NULL),
(16, 18, 'Gonggong', 'Gonggong adalah hidangan siput laut rebus dengan saus sambal yang dikenal sebagai makanan khas Kepulauan Riau.', NULL, 'Kepulauan Riau', NULL, NULL, NULL),
(17, 24, 'Papeda', 'Papeda adalah makanan bertekstur kenyal dari tepung sagu yang umumnya disajikan bersama ikan dan kuah berbumbu serta dikenal sebagai kuliner khas Papua.', NULL, 'Papua', NULL, NULL, NULL),
(18, 25, 'Ikan Bakar Manokwari', 'Hidangan khas Manokwari berbahan ikan tongkol yang dipanggang dengan lemon dan garam, lalu disajikan dengan taburan bumbu bawang merah dan cabai.', NULL, 'Papua Barat', NULL, NULL, NULL),
(19, 31, 'Jepa', 'Jepa adalah makanan tradisional Sulawesi Barat berbahan singkong dan kelapa yang dimasak menyerupai roti pipih.', NULL, 'Sulawesi Barat', NULL, NULL, NULL),
(20, 33, 'Kaledo', 'Kaledo, singkatan dari Kaki Lembu Donggala, adalah sup tulang sapi berkuah asam pedas yang menjadi kuliner khas Sulawesi Tengah.', NULL, 'Sulawesi Tengah', NULL, NULL, NULL),
(21, 34, 'Sinonggi', 'Sinonggi adalah bubur sagu khas Sulawesi Tenggara yang disajikan dengan kuah ikan dan sambal.', NULL, 'Sulawesi Tenggara', NULL, NULL, NULL),
(22, 38, 'Soto Medan', 'Soto Medan adalah hidangan yang identik dengan Kota Medan, berkuah santan berbumbu dan disajikan dengan ayam atau daging sapi.', 'assets/images/budaya/sumatera-utara/soto-medan.jpg', 'Sumatera Utara', NULL, NULL, NULL),
(23, 6, 'Kerak Telor', 'Kerak Telor adalah hidangan Betawi berbahan beras ketan dan telur yang secara tradisional disajikan dalam festival budaya Betawi.', 'assets/images/budaya/dki-jakarta/kerak-telor.jpg', 'DKI Jakarta', NULL, NULL, NULL),
(24, 10, 'Lumpia Semarang', 'Lumpia Semarang merupakan kuliner khas Semarang, Jawa Tengah. Hidangan ini dikenal sebagai salah satu makanan tradisional yang menjadi identitas kuliner kota Semarang. Sumber: https://www.indonesia.travel/id/id/travel-ideas/gastronomy/hobi-wisata-kuliner-10-makanan-khas-indonesia-ini-wajib-kamu-coba', 'assets/images/budaya/jawa-tengah/lumpia-semarang.jpg', 'Jawa Tengah', NULL, NULL, NULL),
(25, 32, 'Coto Makassar', 'Coto Makassar merupakan hidangan tradisional dari Makassar, Sulawesi Selatan. Kuliner ini termasuk makanan khas daerah yang dikenal luas di Indonesia. Sumber: https://www.indonesia.travel/id/id/travel-ideas/gastronomy/hobi-wisata-kuliner-10-makanan-khas-indonesia-ini-wajib-kamu-coba', 'assets/images/budaya/sulawesi-selatan/coto-makassar.jpg', 'Sulawesi Selatan', NULL, NULL, NULL),
(26, 8, 'Tempoyak', 'Olahan durian yang difermentasi dan digunakan sebagai bahan masakan; foto sumber menampilkan tempoyak ikan patin.', 'assets/images/budaya/jambi/tempoyak.jpg', 'Jambi', NULL, NULL, NULL),
(27, 9, 'Batagor', 'Hidangan Bandung berupa bakso tahu goreng, umumnya disajikan dengan saus kacang.', 'assets/images/budaya/jawa-barat/batagor.jpg', 'Jawa Barat', NULL, NULL, NULL),
(28, 17, 'Lempah Kuning', 'Masakan ikan berkuah kuning dengan bumbu rempah dan rasa asam-pedas yang dikenal di Bangka Belitung.', 'assets/images/budaya/kepulauan-bangka-belitung/lempah-kuning-taman-renyah.jpg', 'Kepulauan Bangka Belitung', NULL, NULL, NULL),
(29, 21, 'Gohu Ikan', 'Hidangan ikan mentah khas Ternate yang dibumbui antara lain dengan jeruk, cabai, dan bawang.', 'assets/images/budaya/maluku-utara/gohu-ikan.jpg', 'Maluku Utara', NULL, NULL, NULL),
(30, 13, 'Soto Banjar', 'Soto khas Banjar dengan kuah berbumbu rempah, lazim disajikan bersama ayam dan pelengkap seperti ketupat.', 'assets/images/budaya/kalimantan-selatan/soto-banjar-gunawan-kartapranata.jpg', 'Kalimantan Selatan', NULL, NULL, NULL),
(31, 28, 'Ulat Sagu', 'Pangan tradisional berbahan larva kumbang sagu yang dikenal dalam budaya makan masyarakat Papua, termasuk komunitas Asmat.', 'assets/images/budaya/papua-selatan/ulat-sagu.jpg', 'Papua Selatan', NULL, NULL, NULL),
(32, 37, 'Pempek', 'Olahan ikan dan tepung sagu khas Palembang yang lazim disajikan dengan kuah cuko.', 'assets/images/budaya/sumatera-selatan/pempek.jpg', 'Sumatera Selatan', NULL, NULL, NULL),
(33, 19, 'Seruit', 'Hidangan khas Lampung berbahan ikan yang disantap bersama sambal dan pelengkap seperti lalapan; cara penyajian dapat berbeda menurut keluarga dan daerah.', 'assets/images/budaya/lampung/seruit.jpg', 'Lampung', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pakaian_adat`
--

CREATE TABLE `pakaian_adat` (
  `id_pakaian` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_pakaian` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `asal_daerah` varchar(150) DEFAULT NULL,
  `ciri_khas` text DEFAULT NULL,
  `makna_filosofi` text DEFAULT NULL,
  `penggunaan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pakaian_adat`
--

INSERT INTO `pakaian_adat` (`id_pakaian`, `id_provinsi`, `nama_pakaian`, `deskripsi`, `gambar`, `asal_daerah`, `ciri_khas`, `makna_filosofi`, `penggunaan`) VALUES
(2, 32, 'Baju bodo', 'Pakaian tradisional khas suku Makassar dan Bugis yang berasal dari Sulawesi Selatan', 'assets/images/budaya/sulawesi-selatan/baju-bodo-sulawesi-selatan.jpg', 'Sulawesi Selatan', NULL, NULL, NULL),
(3, 7, 'Bili\'u', 'Bili\'u merupakan pakaian adat pengantin perempuan masyarakat Gorontalo yang dikenakan pada prosesi bersanding setelah akad nikah. Busana ini memiliki berbagai aksesori dan mencerminkan nilai adat masyarakat Gorontalo.', 'assets/images/budaya/gorontalo/biliu-gorontalo.jpg', 'Gorontalo', NULL, NULL, NULL),
(4, 7, 'Wolimomo', 'Wolimomo merupakan pakaian adat tradisional perempuan masyarakat Gorontalo yang digunakan dalam berbagai upacara adat, termasuk prosesi akad nikah. Busana ini menjadi bagian dari identitas dan kebesaran adat masyarakat Gorontalo.', 'assets/images/budaya/gorontalo/wolimomo-gorontalo.jpg', 'Gorontalo', NULL, NULL, NULL),
(5, 7, 'Paluwala/Makuta', 'Paluwala merupakan pakaian tradisional pria Gorontalo yang dikenakan mempelai pria dalam resepsi pernikahan. Sumber Indonesia.travel juga menyebut Makuta sebagai nama lain Paluwala dan menjelaskan busana ini digunakan dalam kegiatan adat kebesaran. Uraian Makuta menyebut komponennya: Bo\'o Takowa Da\'a, Talala Da\'a, Bantali, Bu\'o, dan Duungo Ayu.', NULL, 'Gorontalo', NULL, NULL, NULL),
(6, 2, 'Payas Agung', 'Salah satu pakaian adat Bali yang digunakan dalam upacara adat dan pernikahan; berbeda tingkat kelengkapan dan penggunaannya dari Payas Madya dan Payas Alit.', NULL, 'Bali', NULL, NULL, NULL),
(7, 4, 'Kain Besurek', 'Kain tradisional Bengkulu bermotif kaligrafi Arab dan ragam hias flora, yang digunakan sebagai busana adat serta berkembang sebagai produk kriya.', NULL, 'Bengkulu', NULL, NULL, NULL),
(8, 15, 'Miskat', 'Miskat adalah pakaian adat masyarakat Kutai di Kalimantan Timur yang digunakan dalam upacara adat maupun acara resmi.', NULL, 'Kalimantan Timur', NULL, NULL, NULL),
(9, 19, 'Baju Adat Lampung', 'Busana tradisional masyarakat Saibatin dan Pepadun di Lampung yang memiliki ciri busana dan siger berbeda serta digunakan dalam upacara adat dan pernikahan.', NULL, 'Lampung', NULL, NULL, NULL),
(10, 20, 'Baju Cele', 'Baju Cele adalah pakaian tradisional masyarakat Maluku bermotif garis geometris atau kotak kecil, terutama berwarna merah, yang digunakan dalam berbagai kegiatan adat.', NULL, 'Maluku', NULL, NULL, NULL),
(11, 16, 'Baju Dayak Kalimantan Utara', 'Pakaian adat Kalimantan Utara dikenal sebagai baju Dayak dengan motif yang terinspirasi flora dan fauna. Hiasan bulu burung enggang dan aksesori berbahan alami dapat menjadi bagian busananya; bentuk dan kelengkapannya menyesuaikan upacara. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/babun', NULL, 'Kalimantan Utara', NULL, NULL, NULL),
(12, 21, 'Manteren Lamo', 'Manteren Lamo merupakan pakaian adat yang dikenakan oleh Sultan di Maluku Utara. Busana ini termasuk dalam ragam pakaian adat Kesultanan Ternate dan wilayah sekitarnya. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Maluku Utara', NULL, NULL, NULL),
(13, 9, 'Iket Sunda', 'Iket Sunda merupakan penutup kepala tradisional masyarakat Sunda. Bentuk dan cara melipat kain iket memiliki ragam sesuai tradisi dan konteks pemakaiannya. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/ada-berapa-suku-di-indonesia', NULL, 'Jawa Barat', NULL, NULL, NULL),
(14, 23, 'Pakaian Adat Suku Sabu', 'Busana tradisional masyarakat Sabu di Kabupaten Sabu Raijua, Nusa Tenggara Timur. Kain tenun Sabu menjadi unsur utama; motif tertentu secara tradisional dapat berkaitan dengan identitas keluarga atau hubi (klan). Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/pakaian-adat-suku-sabu', NULL, 'Pulau Sabu, Kabupaten Sabu Raijua', 'Memanfaatkan kain tenun Sabu dengan motif dan warna khas; cara mengenakan kain berbeda antara laki-laki dan perempuan.', 'Kain tenun menjadi penanda identitas budaya dan kesinambungan tradisi masyarakat Sabu.', 'Dikenakan dalam upacara adat, penyambutan tamu, pertunjukan budaya, dan perayaan tradisional.'),
(15, 31, 'Pattuqduq Towaine', 'Pakaian adat perempuan masyarakat Mandar di Sulawesi Barat. Busana ini berkaitan dengan tradisi tari Pattuqduq dan digunakan pula dalam upacara pernikahan. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/pakaian-adat-suku-mandar', NULL, 'Masyarakat Mandar, Sulawesi Barat', 'Atasan perempuan berupa Rawang Bono atau Baju Pokko, dipadukan dengan Lipaq Saqbe yaitu sarung sutra tenun Mandar; kelengkapan berbeda sesuai keperluan.', 'Motif dan kelengkapan busana merekam identitas serta tradisi tenun masyarakat Mandar.', 'Dikenakan dalam upacara adat, pernikahan, dan sebagai busana penari Pattuqduq.'),
(16, 27, 'Koteka', 'Penutup tubuh tradisional yang dikenakan sebagian laki-laki di wilayah pegunungan Papua; foto sumber mendokumentasikan seorang pria Yali di Lembah Baliem.', 'assets/images/budaya/papua-pegunungan/koteka.jpg', 'Papua Pegunungan', NULL, NULL, NULL),
(17, 2, 'Kebaya Bali', 'Busana tradisional perempuan Bali yang lazim dipadukan dengan kain kamen dan selendang dalam kegiatan adat maupun keagamaan.', 'assets/images/pakaian-adat-kebaya-bali.jpg', 'Bali', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `provinsi`
--

CREATE TABLE `provinsi` (
  `id_provinsi` int(11) NOT NULL,
  `nama_provinsi` varchar(100) NOT NULL,
  `ibu_kota` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `sejarah` text DEFAULT NULL,
  `gambar_provinsi` varchar(255) DEFAULT NULL,
  `letak_geografis` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `provinsi`
--

INSERT INTO `provinsi` (`id_provinsi`, `nama_provinsi`, `ibu_kota`, `deskripsi`, `sejarah`, `gambar_provinsi`, `letak_geografis`) VALUES
(1, 'Aceh', 'Banda Aceh', 'Aceh merupakan provinsi di ujung utara Pulau Sumatera yang dikenal dengan budaya Islam, adat istiadat, dan kekayaan sejarahnya.', 'Aceh memiliki sejarah panjang sebagai wilayah kerajaan dan pusat perdagangan di Selat Malaka. Kesultanan Aceh Darussalam pernah menjadi kekuatan penting di kawasan Asia Tenggara.', NULL, 'Terletak di ujung utara Pulau Sumatera, berbatasan dengan Selat Malaka di bagian timur dan Samudra Hindia di bagian barat.'),
(2, 'Bali', 'Denpasar', 'Bali merupakan provinsi kepulauan yang terkenal dengan seni, budaya, tradisi Hindu, serta pariwisatanya.', 'Bali memiliki sejarah kerajaan-kerajaan Hindu yang berkembang sejak masa lampau. Pengaruh kerajaan seperti Gelgel dan Klungkung turut membentuk kebudayaan Bali.', NULL, 'Terletak di antara Pulau Jawa dan Pulau Lombok, di kawasan Kepulauan Nusa Tenggara.'),
(3, 'Banten', 'Serang', 'Banten merupakan provinsi di bagian barat Pulau Jawa yang memiliki sejarah Kesultanan Banten dan tradisi masyarakat yang beragam.', 'Banten memiliki sejarah Kesultanan Banten yang berkembang sebagai pusat perdagangan dan penyebaran Islam di wilayah barat Pulau Jawa.', NULL, 'Terletak di ujung barat Pulau Jawa, berbatasan dengan Laut Jawa di utara dan Selat Sunda di barat.'),
(4, 'Bengkulu', 'Bengkulu', 'Bengkulu merupakan provinsi di pesisir barat Sumatera yang dikenal dengan sejarah perjuangan, kekayaan alam, dan tradisi masyarakatnya.', 'Bengkulu memiliki sejarah masa kolonial, termasuk keberadaan Inggris dan Belanda. Wilayah ini juga berkaitan dengan perjuangan tokoh nasional seperti Soekarno.', NULL, 'Terletak di pesisir barat Pulau Sumatera, menghadap Samudra Hindia.'),
(5, 'DI Yogyakarta', 'Yogyakarta', 'Daerah Istimewa Yogyakarta merupakan wilayah yang memiliki warisan Kesultanan Yogyakarta, seni tradisional, dan kebudayaan Jawa yang kuat.', 'Yogyakarta memiliki sejarah Kesultanan Yogyakarta yang berdiri setelah Perjanjian Giyanti tahun 1755. Wilayah ini juga memiliki peran penting dalam perjuangan kemerdekaan Indonesia.', NULL, 'Terletak di bagian selatan Pulau Jawa dan dikelilingi wilayah Provinsi Jawa Tengah.'),
(6, 'DKI Jakarta', 'Jakarta', 'DKI Jakarta merupakan pusat pemerintahan dan kegiatan ekonomi Indonesia yang memiliki budaya Betawi serta masyarakat yang beragam.', 'Jakarta berkembang dari kawasan pelabuhan Sunda Kelapa, kemudian menjadi Jayakarta dan Batavia pada masa kolonial. Setelah kemerdekaan, Jakarta berkembang sebagai ibu kota Indonesia.', NULL, 'Terletak di pesisir utara bagian barat Pulau Jawa, di kawasan Teluk Jakarta.'),
(7, 'Gorontalo', 'Kota Gorontalo', 'Gorontalo merupakan provinsi di bagian utara Pulau Sulawesi yang dikenal dengan adat istiadat, budaya masyarakat, dan keindahan alamnya.', 'Gorontalo memiliki sejarah kerajaan-kerajaan lokal, termasuk Kerajaan Gorontalo dan Limboto. Provinsi Gorontalo resmi dibentuk pada tahun 2000.', NULL, 'Terletak di bagian utara Pulau Sulawesi dan berbatasan dengan Teluk Tomini serta Laut Sulawesi.'),
(8, 'Jambi', 'Jambi', 'Jambi merupakan provinsi di bagian tengah Pulau Sumatera yang memiliki warisan budaya Melayu dan peninggalan sejarah.', 'Jambi memiliki sejarah Kerajaan Melayu dan keterkaitan dengan kawasan percandian Muaro Jambi yang menjadi salah satu peninggalan sejarah penting di Sumatera.', NULL, 'Terletak di bagian tengah Pulau Sumatera, berbatasan dengan Riau, Sumatera Selatan, Bengkulu, dan Sumatera Barat.'),
(9, 'Jawa Barat', 'Bandung', 'Jawa Barat merupakan provinsi di Pulau Jawa yang dikenal dengan budaya Sunda, kesenian tradisional, dan bentang alam pegunungannya.', 'Jawa Barat memiliki sejarah kerajaan Sunda, termasuk Kerajaan Tarumanagara dan Sunda Pajajaran. Wilayah ini kemudian berkembang menjadi salah satu pusat kebudayaan Sunda.', NULL, 'Terletak di bagian barat Pulau Jawa, berbatasan dengan Banten, Jawa Tengah, dan Samudra Hindia.'),
(10, 'Jawa Tengah', 'Semarang', 'Jawa Tengah merupakan provinsi yang memiliki kekayaan budaya Jawa, peninggalan kerajaan, batik, dan berbagai kesenian tradisional.', 'Jawa Tengah memiliki sejarah kerajaan besar seperti Mataram Kuno dan pusat kebudayaan Hindu-Buddha. Wilayah ini memiliki peninggalan sejarah seperti Candi Borobudur dan Prambanan.', NULL, 'Terletak di bagian tengah Pulau Jawa, berbatasan dengan Jawa Barat dan Jawa Timur.'),
(11, 'Jawa Timur', 'Surabaya', 'Jawa Timur merupakan provinsi di bagian timur Pulau Jawa yang memiliki keragaman budaya, sejarah kerajaan, dan kesenian daerah.', 'Jawa Timur memiliki sejarah kerajaan besar seperti Kediri, Singhasari, dan Majapahit. Wilayah ini menjadi salah satu pusat perkembangan sejarah dan kebudayaan Nusantara.', NULL, 'Terletak di bagian timur Pulau Jawa, berbatasan dengan Jawa Tengah dan Selat Bali.'),
(12, 'Kalimantan Barat', 'Pontianak', 'Kalimantan Barat merupakan provinsi di bagian barat Pulau Kalimantan yang memiliki keragaman budaya Dayak, Melayu, dan Tionghoa.', 'Kalimantan Barat memiliki sejarah kerajaan Melayu seperti Kesultanan Pontianak dan Mempawah serta berbagai komunitas masyarakat Dayak.', NULL, 'Terletak di bagian barat Pulau Kalimantan dan berbatasan dengan Malaysia serta Laut Natuna.'),
(13, 'Kalimantan Selatan', 'Banjarbaru', 'Kalimantan Selatan merupakan provinsi yang dikenal dengan budaya Banjar, tradisi sungai, pasar terapung, dan kerajinan tradisional.', 'Kalimantan Selatan memiliki sejarah Kerajaan Negara Dipa, Negara Daha, dan Kesultanan Banjar yang membentuk perkembangan budaya Banjar.', NULL, 'Terletak di bagian selatan Pulau Kalimantan, berbatasan dengan Laut Jawa dan Selat Makassar.'),
(14, 'Kalimantan Tengah', 'Palangka Raya', 'Kalimantan Tengah merupakan provinsi di Pulau Kalimantan yang memiliki kekayaan budaya Dayak serta hutan tropis yang luas.', 'Kalimantan Tengah memiliki sejarah panjang masyarakat Dayak dan perkembangan pemerintahan daerah setelah masa kemerdekaan Indonesia.', NULL, 'Terletak di bagian tengah Pulau Kalimantan, didominasi dataran rendah, sungai, dan hutan tropis.'),
(15, 'Kalimantan Timur', 'Samarinda', 'Kalimantan Timur merupakan provinsi yang memiliki keragaman budaya Dayak dan Kutai serta kekayaan alam dan sejarah kerajaan.', 'Kalimantan Timur memiliki sejarah kerajaan seperti Kutai Martadipura dan Kesultanan Kutai Kartanegara yang menjadi bagian penting sejarah Nusantara.', NULL, 'Terletak di bagian timur Pulau Kalimantan, berbatasan dengan Selat Makassar dan wilayah Kalimantan lainnya.'),
(16, 'Kalimantan Utara', 'Tanjung Selor', 'Kalimantan Utara merupakan provinsi di bagian utara Pulau Kalimantan yang memiliki budaya masyarakat pesisir dan pedalaman.', 'Kalimantan Utara memiliki sejarah kerajaan dan kesultanan di kawasan utara Kalimantan serta hubungan perdagangan lintas wilayah.', NULL, 'Terletak di bagian utara Pulau Kalimantan dan berbatasan langsung dengan Malaysia.'),
(17, 'Kepulauan Bangka Belitung', 'Pangkalpinang', 'Kepulauan Bangka Belitung merupakan provinsi kepulauan yang dikenal dengan budaya Melayu, tradisi pesisir, dan sejarah pertambangan timah.', 'Kepulauan Bangka Belitung memiliki sejarah perdagangan dan pertambangan timah serta perkembangan masyarakat Melayu di kawasan kepulauan.', NULL, 'Terletak di sebelah timur Pulau Sumatera, terdiri atas Pulau Bangka, Belitung, dan pulau-pulau kecil di sekitarnya.'),
(18, 'Kepulauan Riau', 'Tanjungpinang', 'Kepulauan Riau merupakan provinsi kepulauan yang memiliki warisan budaya Melayu, tradisi maritim, dan sejarah perdagangan.', 'Kepulauan Riau memiliki sejarah kerajaan Melayu, khususnya Kesultanan Riau-Lingga, serta peran penting dalam perdagangan maritim.', NULL, 'Terletak di kawasan perairan antara Sumatera, Semenanjung Malaya, dan Laut Natuna Utara.'),
(19, 'Lampung', 'Bandar Lampung', 'Lampung merupakan provinsi di ujung selatan Pulau Sumatera yang dikenal dengan budaya Lampung, kain tapis, dan tradisi adat.', 'Lampung memiliki sejarah kerajaan dan komunitas adat Lampung. Wilayah ini juga berkembang sebagai kawasan perdagangan dan pertanian di selatan Sumatera.', NULL, 'Terletak di ujung selatan Pulau Sumatera, berbatasan dengan Selat Sunda dan Laut Jawa.'),
(20, 'Maluku', 'Ambon', 'Maluku merupakan provinsi kepulauan yang memiliki sejarah perdagangan rempah-rempah serta budaya masyarakat bahari.', 'Maluku memiliki sejarah panjang sebagai pusat perdagangan rempah-rempah dunia. Kawasan ini menjadi tujuan kedatangan bangsa Eropa sejak abad ke-16.', NULL, 'Terletak di kawasan Kepulauan Maluku, di antara Pulau Sulawesi dan Papua.'),
(21, 'Maluku Utara', 'Sofifi', 'Maluku Utara merupakan provinsi kepulauan yang memiliki sejarah Kesultanan Ternate dan Tidore serta kekayaan budaya rempah-rempah.', 'Maluku Utara memiliki sejarah Kesultanan Ternate dan Tidore yang berpengaruh dalam perdagangan rempah-rempah dan hubungan internasional.', NULL, 'Terletak di kawasan utara Kepulauan Maluku, meliputi Pulau Halmahera, Ternate, Tidore, dan pulau-pulau lainnya.'),
(22, 'Nusa Tenggara Barat', 'Mataram', 'Nusa Tenggara Barat merupakan provinsi yang terdiri atas Pulau Lombok dan Sumbawa serta memiliki budaya Sasak, Samawa, dan Mbojo.', 'Nusa Tenggara Barat memiliki sejarah kerajaan lokal di Lombok dan Sumbawa, termasuk Kerajaan Selaparang dan Kesultanan Bima.', NULL, 'Terletak di Kepulauan Nusa Tenggara, meliputi Pulau Lombok, Sumbawa, dan pulau-pulau kecil di sekitarnya.'),
(23, 'Nusa Tenggara Timur', 'Kupang', 'Nusa Tenggara Timur merupakan provinsi kepulauan yang memiliki keragaman budaya, kain tenun tradisional, dan tradisi masyarakat adat.', 'Nusa Tenggara Timur memiliki sejarah kerajaan lokal, komunitas adat, dan hubungan perdagangan antarpulau sejak masa lampau.', NULL, 'Terletak di bagian tenggara Indonesia, meliputi Pulau Flores, Sumba, Timor, Alor, dan pulau-pulau lainnya.'),
(24, 'Papua', 'Jayapura', 'Papua merupakan provinsi di bagian timur Indonesia yang memiliki keragaman suku, bahasa, tradisi, dan kekayaan alam.', 'Papua memiliki sejarah masyarakat adat yang telah mendiami wilayah ini sejak lama. Wilayah Papua menjadi bagian Indonesia melalui proses sejarah dan integrasi pada abad ke-20.', NULL, 'Terletak di bagian timur Indonesia, mencakup wilayah utara Pulau Papua dan pulau-pulau di sekitarnya.'),
(25, 'Papua Barat', 'Manokwari', 'Papua Barat merupakan provinsi di wilayah barat Pulau Papua yang memiliki budaya masyarakat pesisir dan pegunungan serta kekayaan alam.', 'Papua Barat memiliki sejarah masyarakat adat di wilayah pesisir dan pedalaman serta perkembangan pemerintahan daerah di wilayah Papua.', NULL, 'Terletak di bagian barat Pulau Papua, meliputi wilayah pesisir dan kawasan pegunungan.'),
(26, 'Papua Barat Daya', 'Sorong', 'Papua Barat Daya merupakan provinsi di bagian barat daya Pulau Papua yang memiliki keragaman budaya dan kawasan alam Raja Ampat.', 'Papua Barat Daya merupakan provinsi hasil pemekaran Papua Barat yang dibentuk pada tahun 2022.', NULL, 'Terletak di bagian barat daya Pulau Papua, meliputi kawasan Sorong, Raja Ampat, dan wilayah sekitarnya.'),
(27, 'Papua Pegunungan', 'Wamena', 'Papua Pegunungan merupakan provinsi di wilayah pegunungan tengah Papua yang memiliki tradisi masyarakat adat dan kehidupan budaya yang khas.', 'Papua Pegunungan merupakan provinsi hasil pemekaran wilayah Papua yang dibentuk pada tahun 2022. Wilayah ini memiliki sejarah dan tradisi masyarakat pegunungan.', NULL, 'Terletak di kawasan pegunungan tengah Pulau Papua, dengan wilayah dataran tinggi dan lembah.'),
(28, 'Papua Selatan', 'Merauke', 'Papua Selatan merupakan provinsi di bagian selatan Pulau Papua yang memiliki budaya masyarakat adat, termasuk masyarakat Marind.', 'Papua Selatan merupakan provinsi hasil pemekaran Papua yang dibentuk pada tahun 2022. Wilayah ini memiliki sejarah masyarakat adat di kawasan selatan Papua.', NULL, 'Terletak di bagian selatan Pulau Papua, meliputi dataran rendah dan kawasan pesisir selatan.'),
(29, 'Papua Tengah', 'Nabire', 'Papua Tengah merupakan provinsi di wilayah tengah Pulau Papua yang memiliki keragaman suku, tradisi, dan bentang alam pegunungan.', 'Papua Tengah merupakan provinsi hasil pemekaran Papua yang dibentuk pada tahun 2022 dan memiliki sejarah masyarakat adat di wilayah pegunungan tengah.', NULL, 'Terletak di bagian tengah Pulau Papua, mencakup kawasan pegunungan dan dataran tinggi.'),
(30, 'Riau', 'Pekanbaru', 'Riau merupakan provinsi di bagian tengah timur Pulau Sumatera yang dikenal dengan budaya Melayu dan sejarah kerajaan.', 'Riau memiliki sejarah kerajaan Melayu, termasuk Kesultanan Siak Sri Indrapura, yang berperan dalam perkembangan budaya dan perdagangan di Sumatera.', NULL, 'Terletak di bagian timur Pulau Sumatera, berbatasan dengan Selat Malaka dan provinsi-provinsi Sumatera lainnya.'),
(31, 'Sulawesi Barat', 'Mamuju', 'Sulawesi Barat merupakan provinsi di bagian barat Pulau Sulawesi yang memiliki budaya Mandar, tradisi bahari, dan kain tenun.', 'Sulawesi Barat memiliki sejarah masyarakat Mandar dan kerajaan-kerajaan lokal yang berkembang melalui perdagangan serta pelayaran.', NULL, 'Terletak di bagian barat Pulau Sulawesi, menghadap Selat Makassar.'),
(32, 'Sulawesi Selatan', 'Makassar', 'Sulawesi Selatan merupakan provinsi yang dikenal dengan budaya Bugis, Makassar, dan Toraja serta sejarah kerajaan.', 'Sulawesi Selatan memiliki sejarah kerajaan besar seperti Gowa, Tallo, dan Bone serta tradisi maritim masyarakat Bugis dan Makassar.', NULL, 'Terletak di bagian selatan Pulau Sulawesi, berbatasan dengan Teluk Bone, Laut Flores, dan Selat Makassar.'),
(33, 'Sulawesi Tengah', 'Palu', 'Sulawesi Tengah merupakan provinsi dengan keragaman suku dan budaya, peninggalan megalitikum, serta kekayaan alam.', 'Sulawesi Tengah memiliki sejarah masyarakat adat dan peninggalan megalitikum di Lembah Bada, Besoa, dan Napu.', NULL, 'Terletak di bagian tengah Pulau Sulawesi, memiliki wilayah pesisir, pegunungan, dan lembah.'),
(34, 'Sulawesi Tenggara', 'Kendari', 'Sulawesi Tenggara merupakan provinsi yang memiliki budaya Tolaki, Buton, Muna, dan tradisi masyarakat kepulauan.', 'Sulawesi Tenggara memiliki sejarah kerajaan dan kesultanan seperti Kesultanan Buton yang berpengaruh dalam sejarah kawasan timur Nusantara.', NULL, 'Terletak di bagian tenggara Pulau Sulawesi dan mencakup beberapa pulau di Laut Banda serta Laut Flores.'),
(35, 'Sulawesi Utara', 'Manado', 'Sulawesi Utara merupakan provinsi yang dikenal dengan budaya Minahasa, Sangihe, dan Talaud serta tradisi masyarakat pesisir.', 'Sulawesi Utara memiliki sejarah kerajaan lokal dan hubungan perdagangan maritim. Wilayah Minahasa dan kepulauan sekitarnya berkembang dengan tradisi budaya masing-masing.', NULL, 'Terletak di bagian utara Pulau Sulawesi dan mencakup kepulauan Sangihe serta Talaud.'),
(36, 'Sumatera Barat', 'Padang', 'Sumatera Barat merupakan provinsi yang dikenal dengan budaya Minangkabau, adat matrilineal, rumah gadang, dan kuliner tradisional.', 'Sumatera Barat memiliki sejarah masyarakat Minangkabau dan Kerajaan Pagaruyung yang menjadi bagian penting perkembangan adat dan budaya setempat.', NULL, 'Terletak di pesisir barat Pulau Sumatera, menghadap Samudra Hindia dan memiliki kawasan Pegunungan Bukit Barisan.'),
(37, 'Sumatera Selatan', 'Palembang', 'Sumatera Selatan merupakan provinsi yang memiliki sejarah Kerajaan Sriwijaya, budaya Melayu, dan tradisi masyarakat Palembang.', 'Sumatera Selatan memiliki sejarah Kerajaan Sriwijaya yang pernah menjadi pusat perdagangan dan pembelajaran Buddha di Asia Tenggara.', NULL, 'Terletak di bagian selatan Pulau Sumatera, berbatasan dengan Jambi, Bengkulu, Lampung, dan Bangka Belitung.'),
(38, 'Sumatera Utara', 'Medan', 'Sumatera Utara merupakan provinsi yang memiliki keragaman budaya Batak, Melayu, Nias, dan berbagai kelompok masyarakat lainnya.', 'Sumatera Utara memiliki sejarah kerajaan dan masyarakat adat, termasuk Kerajaan Batak dan Kesultanan Melayu Deli serta perkembangan kawasan Danau Toba.', NULL, 'Terletak di bagian utara Pulau Sumatera, meliputi kawasan pesisir timur, pesisir barat, dan dataran tinggi Danau Toba.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rumah_adat`
--

CREATE TABLE `rumah_adat` (
  `id_rumah` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_rumah` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `asal_daerah` varchar(150) DEFAULT NULL,
  `arsitektur` text DEFAULT NULL,
  `bahan_bangunan` text DEFAULT NULL,
  `makna_filosofi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rumah_adat`
--

INSERT INTO `rumah_adat` (`id_rumah`, `id_provinsi`, `nama_rumah`, `deskripsi`, `gambar`, `asal_daerah`, `arsitektur`, `bahan_bangunan`, `makna_filosofi`) VALUES
(1, 36, 'Rumah Gadang', 'traditional homes of Minangkabau people in West Sumatra, Indonesia', 'assets/images/rumah-adat-gadang-balimbing.jpg', 'Sumatera Barat', NULL, NULL, NULL),
(2, 37, 'Rumah Limas', 'Rumah panggung tradisi Palembang, berciri atap limas dan lantai bertingkat (kekijing).', 'assets/images/budaya/sumatera-selatan/rumah-limas-museum-balaputradewa.jpg', 'Sumatera Selatan', NULL, NULL, NULL),
(3, 7, 'Dulohupa', 'Rumah adat masyarakat Gorontalo yang digunakan sebagai tempat musyawarah dan kegiatan adat.', 'assets/images/budaya/gorontalo/dulohupa.jpg', 'Gorontalo', NULL, NULL, NULL),
(4, 2, 'Rumah Adat Bali', 'Rumah adat Bali menerapkan konsep Tri Hita Karana dan terdiri atas bangunan dengan fungsi berbeda, seperti angkul-angkul, bale manten, bale gede, dan lumbung.', NULL, 'Bali', NULL, NULL, NULL),
(5, 4, 'Rumah Adat Rejang', 'Rumah tradisional masyarakat Rejang di Provinsi Bengkulu, juga dikenal sebagai Rumah Bubungan Lima; berbentuk rumah panggung dengan konstruksi kayu dan bambu.', 'assets/images/budaya/bengkulu/rumah-adat-rejang.jpg', 'Bengkulu', NULL, NULL, NULL),
(6, 12, 'Rumah Radakng', 'Rumah Radakng adalah replika rumah panjang khas Dayak Kanayatn di Pontianak yang menjadi pusat pertunjukan seni budaya.', 'assets/images/budaya/kalimantan-barat/rumah-radakng-kalimantan-barat.jpg', 'Kalimantan Barat', NULL, NULL, NULL),
(7, 13, 'Rumah Bubungan Tinggi', 'Rumah adat tradisional masyarakat Banjar di Kalimantan Selatan, berciri atap menjulang tinggi dan dahulu dihuni kalangan bangsawan serta keluarga Kesultanan Banjar.', 'assets/images/budaya/kalimantan-selatan/rumah-bubungan-tinggi.jpg', 'Kalimantan Selatan', NULL, NULL, NULL),
(8, 14, 'Huma Gantung Buntoi', 'Huma Gantung Buntoi merupakan salah satu Rumah Betang yang berada di Kabupaten Pulang Pisau, Kalimantan Tengah.', NULL, 'Kalimantan Tengah', NULL, NULL, NULL),
(9, 16, 'Rumah Baloi', 'Rumah panjang masyarakat Dayak di Kalimantan Utara dikenal dengan sebutan lamin atau baloi dan dihuni secara komunal.', 'assets/images/budaya/kalimantan-utara/rumah-baloi-kalimantan-utara.jpg', 'Kalimantan Utara', NULL, NULL, NULL),
(10, 21, 'Rumah Adat Sasadu', 'Rumah adat Suku Sahu di Halmahera Barat, Maluku Utara, yang berfungsi sebagai balai adat dan ruang komunal untuk pertemuan, musyawarah, upacara, serta kegiatan sosial budaya.', 'assets/images/budaya/maluku-utara/rumah-sasadu-halmahera-barat.jpg', 'Maluku Utara', NULL, NULL, NULL),
(11, 22, 'Rumah Bale', 'Rumah Bale merupakan rumah adat Suku Sasak di Nusa Tenggara Barat yang dibangun dari bahan alami dan digunakan sebagai hunian tradisional.', 'assets/images/budaya/nusa-tenggara-barat/rumah-bale-sasak.jpg', 'Nusa Tenggara Barat', NULL, NULL, NULL),
(12, 27, 'Honai', 'Honai merupakan rumah tradisional masyarakat Dani atau Hubula di Lembah Baliem, Papua Pegunungan.', 'assets/images/budaya/papua-pegunungan/honai-papua-pegunungan.jpg', 'Papua Pegunungan', NULL, NULL, NULL),
(13, 10, 'Rumah Joglo', 'Joglo merupakan tipe arsitektur tradisional Jawa yang memiliki atap bertingkat, empat tiang utama (saka guru), dan susunan tumpang sari. Bentuk ruang dan strukturnya berkaitan dengan nilai sosial serta filosofi masyarakat Jawa. Sumber: https://www.indonesia.travel/id/id/travel-ideas/heritage/9-iconic-traditional-houses-to-explore-in-indonesia', 'assets/images/budaya/jawa-tengah/rumah-joglo-jawa-tengah.jpg', 'Jawa Tengah', NULL, NULL, NULL),
(14, 19, 'Nuwo Sesat', 'Nuwo Sesat atau Sesat Balai Agung merupakan bangunan panggung tradisional Lampung yang dahulu digunakan sebagai balai pertemuan dan tempat musyawarah para penyimbang atau pemimpin adat. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/tari-sembah', 'assets/images/budaya/lampung/nuwo-sesat-lampung.jpg', 'Lampung', NULL, NULL, NULL),
(15, 32, 'Tongkonan', 'Tongkonan merupakan rumah adat masyarakat Toraja. Selain menjadi tempat tinggal, Tongkonan berfungsi sebagai pusat kegiatan adat, musyawarah keluarga, dan penanda garis keturunan. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/tari-pagellu', 'assets/images/budaya/sulawesi-selatan/tongkonan-toraja.jpg', 'Sulawesi Selatan', NULL, NULL, NULL),
(16, 20, 'Baileo', 'Baileo merupakan rumah adat atau balai komunal masyarakat Maluku. Bangunan ini digunakan sebagai tempat pertemuan dan kegiatan adat masyarakat negeri. Sumber: https://www.indonesia.travel/id/en/travel-ideas/heritage/9-iconic-traditional-houses-to-explore-in-indonesia', 'assets/images/budaya/maluku/baileo-negeri-haruku.jpg', 'Maluku', NULL, NULL, NULL),
(17, 23, 'Uma Kelada', 'Uma Kelada merupakan rumah tradisional dari Sumba, Nusa Tenggara Timur, yang dikenal dengan struktur atapnya yang tinggi. Bangunan ini memiliki fungsi hunian sekaligus berkaitan dengan kegiatan dan kepercayaan adat. Sumber: https://www.indonesia.travel/id/en/travel-ideas/heritage/9-iconic-traditional-houses-to-explore-in-indonesia', NULL, 'Nusa Tenggara Timur', NULL, NULL, NULL),
(18, 38, 'Rumah Bolon', 'Rumah Bolon merupakan rumah tradisional masyarakat Batak di Sumatera Utara. Salah satu contoh yang dikenal adalah Rumah Bolon Purba, yang dahulu berfungsi sebagai kediaman raja-raja Purba. Sumber: https://www.indonesia.travel/id/id/travel-ideas/heritage/9-iconic-traditional-houses-to-explore-in-indonesia', 'assets/images/budaya/sumatera-utara/rumah-bolon-pamatang-purba.jpg', 'Sumatera Utara', NULL, NULL, NULL),
(19, 6, 'Rumah Kebaya', 'Salah satu bentuk rumah tradisional Betawi di Jakarta; bentuk atapnya dikenal menyerupai pelana lipat.', 'assets/images/budaya/dki-jakarta/rumah-kebaya.jpg', 'DKI Jakarta', NULL, NULL, NULL),
(20, 25, 'Rumah Kaki Seribu', 'Rumah tradisional masyarakat Arfak di Papua Barat, dikenal dengan banyak tiang penyangga di bawah bangunannya.', 'assets/images/budaya/papua-barat/rumah-kaki-seribu.jpg', 'Papua Barat', NULL, NULL, NULL),
(21, 35, 'Rumah Bolaang', 'Rumah tradisional di Motongkad, Kabupaten Bolaang Mongondow; sumber foto historis mencatat lokasi tersebut di Sulawesi Utara.', 'assets/images/budaya/sulawesi-utara/rumah-bolaang-motongkad.jpg', 'Sulawesi Utara', NULL, NULL, NULL),
(22, 28, 'Rumah Jeuw (Syuru)', 'Rumah seremonial tradisional dari Syuru di wilayah masyarakat Asmat, Papua Selatan.', 'assets/images/budaya/papua-selatan/rumah-jeuw-syuru.jpg', 'Papua Selatan', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarian_daerah`
--

CREATE TABLE `tarian_daerah` (
  `id_tarian` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `nama_tarian` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `asal_daerah` varchar(150) DEFAULT NULL,
  `deskripsi_gerakan` text DEFAULT NULL,
  `makna` text DEFAULT NULL,
  `fungsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tarian_daerah`
--

INSERT INTO `tarian_daerah` (`id_tarian`, `id_provinsi`, `nama_tarian`, `deskripsi`, `gambar`, `asal_daerah`, `deskripsi_gerakan`, `makna`, `fungsi`) VALUES
(1, 1, 'Saman', 'salah satu tarian di Indonesia', 'assets/images/tari-saman-aceh.jpg', 'Aceh', NULL, NULL, NULL),
(2, 7, 'Molapi Saronde', 'Tarian dalam rangkaian perkawinan adat Gorontalo yang dilaksanakan pada tahap Mopotilandahu menjelang pernikahan.', NULL, 'Gorontalo', NULL, NULL, NULL),
(3, 7, 'Dana-Dana', 'Tari Dana-Dana merupakan tarian tradisional Gorontalo yang bersifat menghibur dan pergaulan.', NULL, 'Gorontalo', NULL, NULL, NULL),
(4, 2, 'Tari Kecak', 'Seni pertunjukan tradisional Bali yang memadukan tari, drama, vokal, dan kisah Ramayana; irama dibentuk oleh paduan suara para penari.', 'assets/images/budaya/bali/tari-kecak.jpg', 'Bali', NULL, NULL, NULL),
(5, 4, 'Tari Andun', 'Tarian tradisional khas Bengkulu yang ditampilkan dalam acara adat dan perayaan; pada awalnya menjadi bagian dari upacara panen padi.', NULL, 'Bengkulu', NULL, NULL, NULL),
(6, 30, 'Tari Zapin', 'Tari Zapin merupakan salah satu tarian tradisional yang dikenal dari Riau, dipengaruhi budaya Arab dan berkembang di sepanjang pesisir Selat Malaka.', NULL, 'Riau', NULL, NULL, NULL),
(7, 5, 'Tari Serimpi', 'Tari Serimpi merupakan tari klasik yang berkembang di lingkungan Keraton Yogyakarta dan Surakarta. Tarian ini dikenal dengan gerakan lembut, tempo tenang, serta iringan gamelan Jawa. Sumber: https://www.indonesia.travel/id/id/travel-ideas/heritage/6-tarian-tradisional-indonesia-yang-bisa-disaksikan-dari-rumah', 'assets/images/budaya/di-yogyakarta/tari-serimpi.jpg', 'DI Yogyakarta', NULL, NULL, NULL),
(8, 38, 'Tari Tor Tor', 'Tari Tor Tor merupakan tarian tradisional masyarakat Batak di Sumatera Utara yang dipentaskan dalam upacara adat. Gerakannya mengikuti irama gondang dan menjadi bagian dari prosesi adat, penyambutan, serta kegiatan masyarakat. Sumber: https://www.indonesia.travel/id/id/travel-ideas/heritage/6-tarian-tradisional-indonesia-yang-bisa-disaksikan-dari-rumah', 'assets/images/budaya/sumatera-utara/tari-tor-tor.jpg', 'Sumatera Utara', NULL, NULL, NULL),
(9, 32, 'Tari Kipas Pakkarena', 'Tari Kipas Pakkarena berasal dari Kabupaten Gowa, Sulawesi Selatan. Tarian ini dibawakan oleh penari perempuan dengan kipas sebagai properti utama dan gerakan lembut yang melambangkan kesabaran serta penghormatan. Sumber: https://www.indonesia.travel/id/id/travel-ideas/heritage/6-tarian-tradisional-indonesia-yang-bisa-disaksikan-dari-rumah', NULL, 'Sulawesi Selatan', NULL, NULL, NULL),
(10, 19, 'Tari Sembah', 'Tari Sembah merupakan tarian tradisional khas Lampung yang dikenal sebagai tari penyambutan dan penghormatan kepada tamu. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/tari-sembah', NULL, 'Lampung', NULL, NULL, NULL),
(11, 16, 'Tari Jepen', 'Tari Jepen merupakan tarian yang berkembang di Kalimantan Utara dengan nuansa Islam. Tarian ini dibawakan berpasangan, didominasi langkah kaki, dan diiringi musik seperti rebana. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/babun', NULL, 'Kalimantan Utara', NULL, NULL, NULL),
(12, 9, 'Tari Jaipong', 'Tari Jaipong merupakan salah satu tarian tradisional yang dikenal dari Jawa Barat. Tarian ini menjadi bagian dari ekspresi seni dan identitas budaya masyarakat Sunda. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/ada-berapa-suku-di-indonesia', 'assets/images/budaya/jawa-barat/tari-jaipong.jpg', 'Jawa Barat', NULL, NULL, NULL),
(13, 36, 'Tari Piring', 'Tari Piring merupakan tarian tradisional dari Sumatera Barat yang menggunakan piring sebagai properti gerak. Tarian ini dikenal sebagai salah satu ekspresi seni masyarakat Minangkabau. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/ada-berapa-suku-di-indonesia', 'assets/images/budaya/sumatera-barat/tari-piring.jpg', 'Sumatera Barat', NULL, NULL, NULL),
(14, 21, 'Tari Soya-Soya', 'Tari tradisional dari Ternate yang menggambarkan semangat perjuangan rakyat Ternate dalam menghadapi Portugis pada masa Sultan Baabullah. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Ternate, Maluku Utara', 'Tarian kelompok dengan gerak yang menggambarkan semangat dan keberanian dalam perjuangan.', 'Mengingat perjuangan masyarakat Ternate dan keberanian mempertahankan wilayahnya.', 'Pertunjukan budaya dan pengenalan sejarah perjuangan Ternate.'),
(15, 21, 'Tari Tide-Tide', 'Tari pergaulan masyarakat Suku Togela di Halmahera Utara yang melambangkan kegembiraan dan keakraban. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Halmahera Utara, Maluku Utara', 'Dibawakan dalam suasana pergaulan dengan gerak yang mencerminkan interaksi dan keakraban.', 'Menggambarkan kegembiraan, persahabatan, dan keakraban masyarakat.', 'Ditampilkan dalam pesta adat dan penyambutan tamu.'),
(16, 21, 'Tari Dengedenge', 'Tarian dari Halmahera Utara yang dibawakan berkelompok oleh pria dan wanita, dengan iringan syair serta pantun mengenai percintaan dan kehidupan rumah tangga. Sumber: https://www.indonesia.travel/id/id/destination/maluku-papua/north-maluku', NULL, 'Halmahera Utara, Maluku Utara', 'Dibawakan secara berkelompok dengan syair dan pantun sebagai bagian penting pertunjukan.', 'Mengungkapkan kisah kasih, hubungan sosial, dan kehidupan rumah tangga.', 'Dipentaskan dalam rangkaian upacara pernikahan dan kegiatan budaya.'),
(17, 23, 'Tari Cerana', 'Tarian penyambutan khas Nusa Tenggara Timur. Penari membawa wadah sirih atau cerana yang ditawarkan kepada tamu sebagai tanda penerimaan dan penghormatan. Sumber: https://www.indonesia.travel/id/id/travel-ideas/culture/tari-cerana', NULL, 'Nusa Tenggara Timur', 'Penari membawa wadah cerana dan menyuguhkan sirih kepada tamu melalui gerak yang anggun dan lembut.', 'Menyimbolkan keramahan, kesopanan, penerimaan, dan penghormatan kepada tamu.', 'Dipentaskan dalam acara adat dan penyambutan tamu penting.'),
(18, 7, 'Tandako', 'Tari Tandako, tarian perempuan yang terdokumentasi di Gorontalo sekitar tahun 1870.', 'assets/images/budaya/gorontalo/tari-tandako.jpg', 'Gorontalo', NULL, NULL, NULL),
(19, 3, 'Rampak Bedug', 'Pertunjukan tradisional Banten yang memadukan permainan bedug secara serempak dengan gerak dan formasi penari.', 'assets/images/budaya/banten/rampak-bedug.jpg', 'Banten', NULL, NULL, NULL),
(20, 10, 'Tari Gambyong', 'Tari tradisional Jawa yang berkembang di lingkungan budaya Surakarta dan dikenal melalui gerak yang luwes serta iringan gamelan.', 'assets/images/budaya/jawa-tengah/tari-gambyong.jpg', 'Jawa Tengah', NULL, NULL, NULL),
(21, 11, 'Reog Ponorogo', 'Seni pertunjukan tradisional dari Ponorogo yang menampilkan tokoh dan properti khas seperti dadak merak.', 'assets/images/budaya/jawa-timur/reog-ponorogo.jpg', 'Jawa Timur', NULL, NULL, NULL),
(22, 13, 'Tari Baksa Kembang', 'Tari klasik Banjar yang dikenal sebagai tari penyambutan dan dibawakan dengan rangkaian gerak lembut.', 'assets/images/budaya/kalimantan-selatan/tari-baksa-kembang.jpg', 'Kalimantan Selatan', NULL, NULL, NULL),
(23, 35, 'Tari Maengket', 'Tari tradisional Minahasa yang ditampilkan berkelompok dengan nyanyian dan gerak serempak.', 'assets/images/budaya/sulawesi-utara/tari-maengket.jpg', 'Sulawesi Utara', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alat_musik`
--
ALTER TABLE `alat_musik`
  ADD PRIMARY KEY (`id_musik`),
  ADD KEY `id_provinsi` (`id_provinsi`);

--
-- Indeks untuk tabel `cagar_budaya`
--
ALTER TABLE `cagar_budaya`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `foto_cagar_budaya`
--
ALTER TABLE `foto_cagar_budaya`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_foto_cagar_budaya` (`cagar_budaya_id`);

--
-- Indeks untuk tabel `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `makanan_khas`
--
ALTER TABLE `makanan_khas`
  ADD PRIMARY KEY (`id_makanan`),
  ADD KEY `id_provinsi` (`id_provinsi`);

--
-- Indeks untuk tabel `pakaian_adat`
--
ALTER TABLE `pakaian_adat`
  ADD PRIMARY KEY (`id_pakaian`),
  ADD KEY `id_provinsi` (`id_provinsi`);

--
-- Indeks untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  ADD PRIMARY KEY (`id_provinsi`);

--
-- Indeks untuk tabel `rumah_adat`
--
ALTER TABLE `rumah_adat`
  ADD PRIMARY KEY (`id_rumah`),
  ADD KEY `id_provinsi` (`id_provinsi`);

--
-- Indeks untuk tabel `tarian_daerah`
--
ALTER TABLE `tarian_daerah`
  ADD PRIMARY KEY (`id_tarian`),
  ADD KEY `id_provinsi` (`id_provinsi`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alat_musik`
--
ALTER TABLE `alat_musik`
  MODIFY `id_musik` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `cagar_budaya`
--
ALTER TABLE `cagar_budaya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `foto_cagar_budaya`
--
ALTER TABLE `foto_cagar_budaya`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `makanan_khas`
--
ALTER TABLE `makanan_khas`
  MODIFY `id_makanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `pakaian_adat`
--
ALTER TABLE `pakaian_adat`
  MODIFY `id_pakaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `provinsi`
--
ALTER TABLE `provinsi`
  MODIFY `id_provinsi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `rumah_adat`
--
ALTER TABLE `rumah_adat`
  MODIFY `id_rumah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `tarian_daerah`
--
ALTER TABLE `tarian_daerah`
  MODIFY `id_tarian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat_musik`
--
ALTER TABLE `alat_musik`
  ADD CONSTRAINT `alat_musik_ibfk_1` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id_provinsi`);

--
-- Ketidakleluasaan untuk tabel `foto_cagar_budaya`
--
ALTER TABLE `foto_cagar_budaya`
  ADD CONSTRAINT `fk_foto_cagar_budaya` FOREIGN KEY (`cagar_budaya_id`) REFERENCES `cagar_budaya` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `makanan_khas`
--
ALTER TABLE `makanan_khas`
  ADD CONSTRAINT `makanan_khas_ibfk_1` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id_provinsi`);

--
-- Ketidakleluasaan untuk tabel `pakaian_adat`
--
ALTER TABLE `pakaian_adat`
  ADD CONSTRAINT `pakaian_adat_ibfk_1` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id_provinsi`);

--
-- Ketidakleluasaan untuk tabel `rumah_adat`
--
ALTER TABLE `rumah_adat`
  ADD CONSTRAINT `rumah_adat_ibfk_1` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id_provinsi`);

--
-- Ketidakleluasaan untuk tabel `tarian_daerah`
--
ALTER TABLE `tarian_daerah`
  ADD CONSTRAINT `tarian_daerah_ibfk_1` FOREIGN KEY (`id_provinsi`) REFERENCES `provinsi` (`id_provinsi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
