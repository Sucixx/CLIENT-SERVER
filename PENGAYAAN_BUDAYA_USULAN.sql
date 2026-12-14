-- REVIEW-ONLY IMPORT FILE.
-- This file has not been executed. It changes no schema and never deletes data.
-- Existing photo paths are filled only when the corresponding gambar value is empty.
-- New rows will use INSERT ... SELECT guarded by NOT EXISTS when source review is complete.

START TRANSACTION;

-- Attach verified local photos to existing cultural records.
UPDATE tarian_daerah
SET gambar = 'assets/images/tari-saman-aceh.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Aceh' LIMIT 1)
  AND nama_tarian = 'Saman'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE tarian_daerah
SET gambar = 'assets/images/budaya/bali/tari-kecak.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bali' LIMIT 1)
  AND nama_tarian = 'Tari Kecak'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE rumah_adat
SET gambar = 'assets/images/budaya/bengkulu/rumah-adat-rejang.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bengkulu' LIMIT 1)
  AND nama_rumah = 'Rumah Adat Rejang'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE tarian_daerah
SET gambar = 'assets/images/budaya/di-yogyakarta/tari-serimpi.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'DI Yogyakarta' LIMIT 1)
  AND nama_tarian = 'Tari Serimpi'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/budaya/dki-jakarta/kerak-telor.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'DKI Jakarta' LIMIT 1)
  AND nama_makanan = 'Kerak Telor'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE tarian_daerah
SET gambar = 'assets/images/budaya/jawa-barat/tari-jaipong.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Barat' LIMIT 1)
  AND nama_tarian = 'Tari Jaipong'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE alat_musik
SET gambar = 'assets/images/alat-musik-angklung-udjo.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Barat' LIMIT 1)
  AND nama_alat_musik = 'Angklung'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/budaya/jawa-tengah/lumpia-semarang.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Tengah' LIMIT 1)
  AND nama_makanan = 'Lumpia Semarang'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/budaya/jawa-timur/rawon.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Timur' LIMIT 1)
  AND nama_makanan = 'Rawon'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE rumah_adat
SET gambar = 'assets/images/budaya/kalimantan-selatan/rumah-bubungan-tinggi.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Selatan' LIMIT 1)
  AND nama_rumah = 'Rumah Bubungan Tinggi'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE rumah_adat
SET gambar = 'assets/images/rumah-adat-gadang-balimbing.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Barat' LIMIT 1)
  AND nama_rumah = 'Rumah Gadang'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE tarian_daerah
SET gambar = 'assets/images/budaya/sumatera-barat/tari-piring.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Barat' LIMIT 1)
  AND nama_tarian = 'Tari Piring'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/makanan-rendang-padang.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Barat' LIMIT 1)
  AND nama_makanan = 'rendang'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE rumah_adat
SET gambar = 'assets/images/budaya/sumatera-selatan/rumah-limas-museum-balaputradewa.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Selatan' LIMIT 1)
  AND nama_rumah = 'Rumah Limas'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE tarian_daerah
SET gambar = 'assets/images/budaya/sumatera-utara/tari-tor-tor.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Utara' LIMIT 1)
  AND nama_tarian = 'Tari Tor Tor'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/budaya/sumatera-utara/soto-medan.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Utara' LIMIT 1)
  AND nama_makanan = 'Soto Medan'
  AND (gambar IS NULL OR TRIM(gambar) = '');

UPDATE makanan_khas
SET gambar = 'assets/images/budaya/sulawesi-selatan/coto-makassar.jpg'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Selatan' LIMIT 1)
  AND nama_makanan = 'Coto Makassar'
  AND (gambar IS NULL OR TRIM(gambar) = '');

-- Improve descriptions that are currently generic or in English, but only
-- when the original text is unchanged.
-- Source: https://ich.unesco.org/en/RL/saman-dance-00509
UPDATE tarian_daerah
SET deskripsi = 'Tari Saman adalah seni pertunjukan masyarakat Gayo di Aceh. Para penari duduk berlutut dalam barisan dan menyelaraskan tepukan tangan, dada, paha, serta gerak tubuh dengan nyanyian pemimpin. Tarian ini dipentaskan pada perayaan keagamaan dan nasional serta mempererat hubungan antarkelompok.'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Aceh' LIMIT 1)
  AND nama_tarian = 'Saman'
  AND deskripsi = 'salah satu tarian di Indonesia';

-- Source: https://www.indonesia.travel/id/id/travel-ideas/culture/rumah-gadang
UPDATE rumah_adat
SET deskripsi = 'Rumah Gadang adalah rumah tradisional masyarakat Minangkabau di Sumatera Barat. Bangunannya umumnya berbentuk panggung dengan atap bergonjong; selain sebagai tempat tinggal kaum, rumah ini menjadi ruang berlangsungnya kegiatan keluarga dan adat.'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Barat' LIMIT 1)
  AND nama_rumah = 'Rumah Gadang'
  AND deskripsi = 'traditional homes of Minangkabau people in West Sumatra, Indonesia';

-- Source: https://ich.unesco.org/en/RL/cultural-practices-and-expressions-linked-to-balafon-and-kolintang-in-mali-burkina-faso-cote-d-ivoire-and-indonesia-02131
UPDATE alat_musik
SET deskripsi = 'Kulintang (kolintang) adalah seperangkat xilofon kayu dengan bilah-bilah beragam panjang. Di Indonesia, alat ini dimainkan dalam upacara dan ritual keagamaan serta dikaitkan dengan nilai sosial dan budaya.'
WHERE id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Utara' LIMIT 1)
  AND nama_alat_musik = 'Kulintang'
  AND deskripsi = 'Xylophone of Minahasan people from North Sulawesi, Indonesia';

-- Add original category illustrations only to records that still have no
-- verified photo. These are clearly labeled illustrations, not photographs.
UPDATE alat_musik
SET gambar = 'assets/images/illustrations/alat-musik.svg'
WHERE (gambar IS NULL OR TRIM(gambar) = '')
  AND (
    (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Gorontalo' LIMIT 1)
      AND nama_alat_musik IN ('Gambusi', 'Marwas'))
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jambi' LIMIT 1)
      AND nama_alat_musik = 'Serangko')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Barat' LIMIT 1)
      AND nama_alat_musik = 'Calung')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Utara' LIMIT 1)
      AND nama_alat_musik = 'Babun')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kepulauan Bangka Belitung' LIMIT 1)
      AND nama_alat_musik = 'Dambus')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Lampung' LIMIT 1)
      AND nama_alat_musik = 'Gamolan')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Maluku Utara' LIMIT 1)
      AND nama_alat_musik IN ('Arababu', 'Fu'))
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Nusa Tenggara Timur' LIMIT 1)
      AND nama_alat_musik = 'Sasando')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Papua Barat Daya' LIMIT 1)
      AND nama_alat_musik = 'Krombi')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Riau' LIMIT 1)
      AND nama_alat_musik = 'Gambus Melayu')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Selatan' LIMIT 1)
      AND nama_alat_musik = 'Keso')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Utara' LIMIT 1)
      AND nama_alat_musik = 'Kulintang')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sumatera Utara' LIMIT 1)
      AND nama_alat_musik = 'Aramba')
  );

UPDATE makanan_khas
SET gambar = 'assets/images/illustrations/makanan-khas.svg'
WHERE (gambar IS NULL OR TRIM(gambar) = '')
  AND (
    (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Aceh' LIMIT 1)
      AND nama_makanan = 'Mie Aceh')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bali' LIMIT 1)
      AND nama_makanan = 'Ayam Betutu')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Banten' LIMIT 1)
      AND nama_makanan = 'Sate Bandeng')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bengkulu' LIMIT 1)
      AND nama_makanan = 'Pendap')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'DI Yogyakarta' LIMIT 1)
      AND nama_makanan = 'Gudeg')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Gorontalo' LIMIT 1)
      AND nama_makanan IN ('Sate Balanga', 'Sayur Putungo'))
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kepulauan Riau' LIMIT 1)
      AND nama_makanan = 'Gonggong')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Papua Barat' LIMIT 1)
      AND nama_makanan = 'Ikan Bakar Manokwari')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Papua' LIMIT 1)
      AND nama_makanan = 'Papeda')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Riau' LIMIT 1)
      AND nama_makanan = 'Gulai Ikan Patin')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Barat' LIMIT 1)
      AND nama_makanan = 'Jepa')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Tengah' LIMIT 1)
      AND nama_makanan = 'Kaledo')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Tenggara' LIMIT 1)
      AND nama_makanan = 'Sinonggi')
  );

UPDATE pakaian_adat
SET gambar = 'assets/images/illustrations/pakaian-adat.svg'
WHERE (gambar IS NULL OR TRIM(gambar) = '')
  AND (
    (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bali' LIMIT 1)
      AND nama_pakaian = 'Payas Agung')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bengkulu' LIMIT 1)
      AND nama_pakaian = 'Kain Besurek')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Gorontalo' LIMIT 1)
      AND nama_pakaian = 'Paluwala/Makuta')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Jawa Barat' LIMIT 1)
      AND nama_pakaian = 'Iket Sunda')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Timur' LIMIT 1)
      AND nama_pakaian = 'Miskat')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Utara' LIMIT 1)
      AND nama_pakaian = 'Baju Dayak Kalimantan Utara')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Lampung' LIMIT 1)
      AND nama_pakaian = 'Baju Adat Lampung')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Maluku Utara' LIMIT 1)
      AND nama_pakaian = 'Manteren Lamo')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Maluku' LIMIT 1)
      AND nama_pakaian = 'Baju Cele')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Nusa Tenggara Timur' LIMIT 1)
      AND nama_pakaian = 'Pakaian Adat Suku Sabu')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Barat' LIMIT 1)
      AND nama_pakaian = 'Pattuqduq Towaine')
  );

UPDATE rumah_adat
SET gambar = 'assets/images/illustrations/rumah-adat.svg'
WHERE (gambar IS NULL OR TRIM(gambar) = '')
  AND (
    (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bali' LIMIT 1)
      AND nama_rumah = 'Rumah Adat Bali')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Tengah' LIMIT 1)
      AND nama_rumah = 'Huma Gantung Buntoi')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Nusa Tenggara Timur' LIMIT 1)
      AND nama_rumah = 'Uma Kelada')
  );

UPDATE tarian_daerah
SET gambar = 'assets/images/illustrations/tarian-daerah.svg'
WHERE (gambar IS NULL OR TRIM(gambar) = '')
  AND (
    (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Bengkulu' LIMIT 1)
      AND nama_tarian = 'Tari Andun')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Gorontalo' LIMIT 1)
      AND nama_tarian IN ('Dana-Dana', 'Molapi Saronde'))
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Kalimantan Utara' LIMIT 1)
      AND nama_tarian = 'Tari Jepen')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Lampung' LIMIT 1)
      AND nama_tarian = 'Tari Sembah')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Maluku Utara' LIMIT 1)
      AND nama_tarian IN ('Tari Dengedenge', 'Tari Soya-Soya', 'Tari Tide-Tide'))
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Nusa Tenggara Timur' LIMIT 1)
      AND nama_tarian = 'Tari Cerana')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Riau' LIMIT 1)
      AND nama_tarian = 'Tari Zapin')
    OR (id_provinsi = (SELECT id_provinsi FROM provinsi WHERE nama_provinsi = 'Sulawesi Selatan' LIMIT 1)
      AND nama_tarian = 'Tari Kipas Pakkarena')
  );

-- Attach verified photos to cagar budaya records that previously had none.
-- Inserts are guarded so this file can be run again safely.
INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 4, 'assets/images/cagar-budaya/benteng-marlborough-bengkulu.jpg',
       'Benteng Marlborough, Bengkulu',
       'https://commons.wikimedia.org/wiki/File:Benteng_Marlborough_Bengkulu,_Indonesia.jpg',
       'Senaa09', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 4
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 5, 'assets/images/cagar-budaya/benteng-indrapatra-aceh.jpg',
       'Benteng Indrapatra, Aceh',
       'https://commons.wikimedia.org/wiki/File:Indra_Patra_Fortress.jpg',
       'Si Gam', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 5
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 6, 'assets/images/cagar-budaya/benteng-speelwijk-banten.jpg',
       'Benteng Speelwijk, Banten',
       'https://commons.wikimedia.org/wiki/File:Benteng_Speelwijk_03.jpg',
       'Arif Permana Putra', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 6
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 7, 'assets/images/cagar-budaya/museum-fatahillah-dki-jakarta.jpg',
       'Museum Fatahillah, DKI Jakarta',
       'https://commons.wikimedia.org/wiki/File:Museum_Fatahillah_2.jpg',
       'Irvan Cahyo N', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 7
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 8, 'assets/images/cagar-budaya/candi-barong-di-yogyakarta.jpg',
       'Candi Barong, DI Yogyakarta',
       'https://commons.wikimedia.org/wiki/File:Barong_Temple_(2009).jpg',
       '井上 光', 'Public domain'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 8
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 9, 'assets/images/cagar-budaya/pesanggrahan-ambarukmo-di-yogyakarta.jpg',
       'Pesanggrahan Ambarrukmo, DI Yogyakarta',
       'https://commons.wikimedia.org/wiki/File:Pesanggrahan_Ambarrukmo.jpg',
       'RaFaDa20631', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 9
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 10, 'assets/images/cagar-budaya/istana-gunung-tabur-kalimantan-timur.jpg',
       'Istana Kesultanan Gunung Tabur, Kalimantan Timur',
       'https://commons.wikimedia.org/wiki/File:Kesultanangunungtabur2.JPG',
       'A. Rahman (Ezagren)', 'GFDL'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 10
);

INSERT INTO foto_cagar_budaya
  (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)
SELECT 12, 'assets/images/cagar-budaya/gedongsongo-jawa-tengah.jpg',
       'Kompleks Percandian Gedongsongo, Jawa Tengah',
       'https://commons.wikimedia.org/wiki/File:Candi_Gedongsongo.jpg',
       'Endu Bayu', 'CC BY-SA 4.0'
WHERE NOT EXISTS (
  SELECT 1 FROM foto_cagar_budaya WHERE cagar_budaya_id = 12
);

COMMIT;
