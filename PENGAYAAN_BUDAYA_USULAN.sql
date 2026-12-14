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

COMMIT;
