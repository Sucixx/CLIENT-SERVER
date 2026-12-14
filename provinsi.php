<?php
require_once __DIR__ . '/auth_common.php';
require_login();
require_once __DIR__ . '/province_silhouette.php';

$dataPath = __DIR__ . '/assets/data/indonesia-38-provinces.geojson';
$rawData = file_get_contents($dataPath);
if ($rawData === false) {
    error_log('Data GeoJSON provinsi tidak dapat dibaca.');
    http_response_code(500);
    exit('Data provinsi belum dapat ditampilkan.');
}

$geoData = json_decode($rawData, true);
if (!is_array($geoData) || !isset($geoData['features']) || !is_array($geoData['features'])) {
    error_log('Format data GeoJSON provinsi tidak valid.');
    http_response_code(500);
    exit('Data provinsi belum dapat ditampilkan.');
}

$provinceNames = [];
foreach ($geoData['features'] as $feature) {
    if (isset($feature['properties']['PROVINSI']) && is_string($feature['properties']['PROVINSI'])) {
        $provinceNames[] = $feature['properties']['PROVINSI'];
    }
}

$provinceName = isset($_GET['nama']) && is_string($_GET['nama']) ? trim($_GET['nama']) : '';
$provinceIsValid = in_array($provinceName, $provinceNames, true);
$provinceDatabaseName = $provinceName === 'Daerah Istimewa Yogyakarta'
    ? 'DI Yogyakarta'
    : $provinceName;
if (!$provinceIsValid) {
    http_response_code(404);
    $pageTitle = 'Provinsi tidak ditemukan';
    $provinceName = '';
} else {
    $pageTitle = $provinceName . ' | Budaya Nusantara';
}

$provinceSilhouette = null;
if ($provinceIsValid) {
    foreach ($geoData['features'] as $feature) {
        if (isset($feature['properties']['PROVINSI'])
            && $feature['properties']['PROVINSI'] === $provinceName) {
            $provinceSilhouette = province_silhouette_svg($feature, $provinceName);
            break;
        }
    }
    if ($provinceSilhouette === null) {
        error_log('Siluet GeoJSON tidak dapat dibuat untuk ' . $provinceName . '.');
    }
}

$cultureCategories = [
    'Rumah Adat' => [
        'table' => 'rumah_adat',
        'id' => 'id_rumah',
        'name' => 'nama_rumah',
        'image' => 'gambar',
        'fields' => [
            'Deskripsi' => 'deskripsi',
            'Asal daerah' => 'asal_daerah',
            'Arsitektur' => 'arsitektur',
            'Bahan bangunan' => 'bahan_bangunan',
            'Makna filosofi' => 'makna_filosofi',
        ],
    ],
    'Pakaian Adat' => [
        'table' => 'pakaian_adat',
        'id' => 'id_pakaian',
        'name' => 'nama_pakaian',
        'image' => 'gambar',
        'fields' => [
            'Deskripsi' => 'deskripsi',
            'Asal daerah' => 'asal_daerah',
            'Ciri khas' => 'ciri_khas',
            'Makna filosofi' => 'makna_filosofi',
            'Penggunaan' => 'penggunaan',
        ],
    ],
    'Tarian Daerah' => [
        'table' => 'tarian_daerah',
        'id' => 'id_tarian',
        'name' => 'nama_tarian',
        'image' => 'gambar',
        'fields' => [
            'Deskripsi' => 'deskripsi',
            'Asal daerah' => 'asal_daerah',
            'Deskripsi gerakan' => 'deskripsi_gerakan',
            'Makna' => 'makna',
            'Fungsi' => 'fungsi',
        ],
    ],
    'Alat Musik' => [
        'table' => 'alat_musik',
        'id' => 'id_musik',
        'name' => 'nama_alat_musik',
        'image' => 'gambar',
        'fields' => [
            'Deskripsi' => 'deskripsi',
            'Asal daerah' => 'asal_daerah',
            'Bahan' => 'bahan',
            'Cara memainkan' => 'cara_memainkan',
            'Fungsi' => 'fungsi',
        ],
    ],
    'Makanan Daerah' => [
        'table' => 'makanan_khas',
        'id' => 'id_makanan',
        'name' => 'nama_makanan',
        'image' => 'gambar',
        'fields' => [
            'Deskripsi' => 'deskripsi',
            'Asal daerah' => 'asal_daerah',
            'Bahan utama' => 'bahan_utama',
            'Cara penyajian' => 'cara_penyajian',
            'Keunikan' => 'keunikan',
        ],
    ],
];

$verifiedCulturePhotoPaths = [
    'Kepulauan Bangka Belitung' => [
        'Makanan Daerah' => [
            'Lempah Kuning' => 'assets/images/budaya/kepulauan-bangka-belitung/lempah-kuning-taman-renyah.jpg',
        ],
    ],
    'Kalimantan Selatan' => [
        'Alat Musik' => [
            'Panting' => 'assets/images/budaya/kalimantan-selatan/panting-marwan-mohamad.jpg',
        ],
        'Makanan Daerah' => [
            'Soto Banjar' => 'assets/images/budaya/kalimantan-selatan/soto-banjar-gunawan-kartapranata.jpg',
        ],
    ],
    'Papua Pegunungan' => [
        'Alat Musik' => [
            'Pikon' => 'assets/images/budaya/papua-pegunungan/pikon-nurul-ichlasiah.jpg',
        ],
    ],
    'Papua Selatan' => [
        'Rumah Adat' => [
            'Rumah Jeuw' => 'assets/images/budaya/papua-selatan/rumah-jeuw-syuru.jpg',
        ],
        'Alat Musik' => [
            'Tifa Asmat' => 'assets/images/budaya/papua-selatan/tifa-asmat-1958.jpg',
        ],
        'Makanan Daerah' => [
            'Ulat Sagu' => 'assets/images/budaya/papua-selatan/ulat-sagu.jpg',
        ],
    ],
    'Sumatera Selatan' => [
        'Rumah Adat' => [
            'Rumah Limas' => 'assets/images/budaya/sumatera-selatan/rumah-limas-museum-balaputradewa.jpg',
        ],
    ],
    'Sulawesi Utara' => [
        'Rumah Adat' => [
            'Rumah Bolaang' => 'assets/images/budaya/sulawesi-utara/rumah-bolaang-motongkad.jpg',
        ],
    ],
];

$verifiedProvincePhotos = [
    'Aceh' => ['path' => 'assets/images/tari-saman-aceh.jpg', 'caption' => 'Pertunjukan Tari Saman, Aceh'],
    'Bali' => ['path' => 'assets/images/pakaian-adat-kebaya-bali.jpg', 'caption' => 'Kebaya tradisional Bali'],
    'Banten' => ['path' => 'assets/images/budaya/banten/rampak-bedug.jpg', 'caption' => 'Pertunjukan Rampak Bedug, Banten'],
    'Bengkulu' => ['path' => 'assets/images/budaya/bengkulu/rumah-adat-rejang.jpg', 'caption' => 'Rumah Adat Rejang, Bengkulu'],
    'DI Yogyakarta' => ['path' => 'assets/images/budaya/di-yogyakarta/tari-serimpi.jpg', 'caption' => 'Pertunjukan Tari Serimpi, DI Yogyakarta'],
    'DKI Jakarta' => ['path' => 'assets/images/budaya/dki-jakarta/rumah-kebaya.jpg', 'caption' => 'Rumah Kebaya Betawi, DKI Jakarta'],
    'Gorontalo' => ['path' => 'assets/images/budaya/gorontalo/dulohupa.jpg', 'caption' => 'Rumah adat Dulohupa, Gorontalo'],
    'Jambi' => ['path' => 'assets/images/budaya/jambi/tempoyak.jpg', 'caption' => 'Tempoyak khas Jambi'],
    'Jawa Barat' => ['path' => 'assets/images/alat-musik-angklung-udjo.jpg', 'caption' => 'Pertunjukan angklung di Jawa Barat'],
    'Jawa Tengah' => ['path' => 'assets/images/budaya/jawa-tengah/tari-gambyong.jpg', 'caption' => 'Pertunjukan Tari Gambyong, Jawa Tengah'],
    'Jawa Timur' => ['path' => 'assets/images/budaya/jawa-timur/reog-ponorogo.jpg', 'caption' => 'Reog Ponorogo, Jawa Timur'],
    'Kalimantan Selatan' => ['path' => 'assets/images/budaya/kalimantan-selatan/rumah-bubungan-tinggi.jpg', 'caption' => 'Rumah Bubungan Tinggi, Kalimantan Selatan'],
    'Kepulauan Bangka Belitung' => ['path' => 'assets/images/budaya/kepulauan-bangka-belitung/lempah-kuning-taman-renyah.jpg', 'caption' => 'Lempah Kuning, Kepulauan Bangka Belitung'],
    'Lampung' => ['path' => 'assets/images/budaya/lampung/seruit.jpg', 'caption' => 'Seruit khas Lampung'],
    'Maluku Utara' => ['path' => 'assets/images/budaya/maluku-utara/gohu-ikan.jpg', 'caption' => 'Gohu Ikan khas Maluku Utara'],
    'Papua Barat' => ['path' => 'assets/images/budaya/papua-barat/rumah-kaki-seribu.jpg', 'caption' => 'Rumah Kaki Seribu, Papua Barat'],
    'Papua Pegunungan' => ['path' => 'assets/images/budaya/papua-pegunungan/koteka.jpg', 'caption' => 'Koteka dari Lembah Baliem, Papua Pegunungan'],
    'Papua Selatan' => ['path' => 'assets/images/budaya/papua-selatan/pakaian-adat-suku-asmat.jpg', 'caption' => 'Pakaian adat Suku Asmat, Papua Selatan'],
    'Sulawesi Selatan' => ['path' => 'assets/images/budaya/sulawesi-selatan/coto-makassar.jpg', 'caption' => 'Coto Makassar, Sulawesi Selatan'],
    'Sulawesi Utara' => ['path' => 'assets/images/budaya/sulawesi-utara/tari-maengket.jpg', 'caption' => 'Pertunjukan Tari Maengket, Sulawesi Utara'],
    'Sumatera Barat' => ['path' => 'assets/images/rumah-adat-gadang-balimbing.jpg', 'caption' => 'Kompleks Rumah Gadang Balimbiang, Sumatera Barat'],
    'Sumatera Selatan' => ['path' => 'assets/images/budaya/sumatera-selatan/rumah-limas-museum-balaputradewa.jpg', 'caption' => 'Rumah Limas di Museum Balaputradewa, Sumatera Selatan'],
    'Sumatera Utara' => ['path' => 'assets/images/budaya/sumatera-utara/tari-tor-tor.jpg', 'caption' => 'Pertunjukan Tari Tor Tor, Sumatera Utara'],
];

$rejectedCulturePhotos = [
    'Maluku Utara' => [
        'Tarian Daerah' => [
            'Tari Tide-Tide' => true,
        ],
    ],
    'Nusa Tenggara Timur' => [
        'Tarian Daerah' => [
            'Tari Cerana' => true,
        ],
    ],
];

$verifiedHeritagePhotos = [
    'Papua Selatan' => [
        'Tugu Sabang-Merauke' => [
            'path' => 'assets/images/cagar-budaya/tugu-sabang-merauke.jpg',
            'keterangan' => 'Tugu Garuda Pancasila di Sota, Merauke, kembaran tugu di Sabang.',
            'sumber_foto' => 'https://commons.wikimedia.org/wiki/File:Tugu_Kembaran_Sabang_Merauke.jpg',
            'fotografer' => 'Marwan Mohamad',
            'lisensi' => 'CC BY-SA 4.0',
        ],
    ],
];

function culture_query_failure($context, $error)
{
    error_log($context . ': ' . $error);
    http_response_code(500);
    exit('Informasi budaya provinsi belum dapat ditampilkan.');
}

function fetch_culture_rows($connection, $sql, $provinceId, $context)
{
    $statement = mysqli_prepare($connection, $sql);
    if ($statement === false) {
        culture_query_failure('Gagal menyiapkan ' . $context, mysqli_error($connection));
    }
    if (!mysqli_stmt_bind_param($statement, 'i', $provinceId)) {
        culture_query_failure('Gagal mengikat parameter ' . $context, mysqli_stmt_error($statement));
    }
    if (!mysqli_stmt_execute($statement)) {
        culture_query_failure('Gagal mengambil ' . $context, mysqli_stmt_error($statement));
    }

    $result = mysqli_stmt_get_result($statement);
    if ($result === false) {
        culture_query_failure('Gagal membaca hasil ' . $context, mysqli_stmt_error($statement));
    }
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
    mysqli_stmt_close($statement);

    return $rows;
}

function project_image_path($storedName)
{
    $storedName = trim(str_replace('\\', '/', (string) $storedName));
    if ($storedName === '' || strpos($storedName, '..') !== false
        || strpos($storedName, ':') !== false || strpos($storedName, "\0") !== false) {
        return null;
    }

    if (strpos($storedName, 'images/') === 0) {
        $storedName = 'assets/' . $storedName;
    } elseif (strpos($storedName, 'assets/images/') !== 0) {
        if (strpos($storedName, '/') !== false) {
            return null;
        }
        $storedName = 'assets/images/' . $storedName;
    }

    if (!preg_match('/\Aassets\/images\/[A-Za-z0-9][A-Za-z0-9._\/ -]*\.(?:jpe?g|png|webp|gif|svg)\z/i', $storedName)) {
        return null;
    }

    $imagesRoot = realpath(__DIR__ . '/assets/images');
    $imagePath = realpath(__DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $storedName));
    if ($imagesRoot === false || $imagePath === false || !is_file($imagePath)) {
        return null;
    }

    $imagesPrefix = $imagesRoot . DIRECTORY_SEPARATOR;
    if (strncmp($imagePath, $imagesPrefix, strlen($imagesPrefix)) !== 0) {
        return null;
    }

    return $storedName;
}

function heritage_query_failure($context, $error)
{
    error_log($context . ': ' . $error);
    http_response_code(500);
    exit('Data Cagar Budaya belum dapat ditampilkan.');
}

function heritage_photo_path($storedName)
{
    $storedName = trim(str_replace('\\', '/', (string) $storedName));
    if ($storedName === '' || strpos($storedName, '..') !== false
        || strpos($storedName, ':') !== false || strpos($storedName, "\0") !== false) {
        return null;
    }

    if (strpos($storedName, 'assets/images/') !== 0) {
        if (strpos($storedName, '/') !== false) {
            return null;
        }
        $storedName = 'assets/images/cagar-budaya/' . $storedName;
    }

    $unverifiedBorobudurPhotos = [
        'assets/images/cagar-budaya-borobudur.jpg',
        'assets/images/cagar-budaya/borobudur-northwest-view-905aec75d7af12e2.jpg',
    ];
    if (in_array($storedName, $unverifiedBorobudurPhotos, true)) {
        return null;
    }

    if (strpos($storedName, 'assets/images/cagar-budaya/') !== 0) {
        return null;
    }

    if (!preg_match('/\Aassets\/images\/cagar-budaya\/[A-Za-z0-9][A-Za-z0-9._\/ -]*\.(?:jpe?g|png|webp)\z/i', $storedName)) {
        return null;
    }

    $imagesRoot = realpath(__DIR__ . '/assets/images');
    $imagePath = realpath(__DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $storedName));
    if ($imagesRoot === false || $imagePath === false || !is_file($imagePath)) {
        return null;
    }

    $imagesPrefix = $imagesRoot . DIRECTORY_SEPARATOR;
    if (strncmp($imagePath, $imagesPrefix, strlen($imagesPrefix)) !== 0) {
        return null;
    }

    return $storedName;
}

function heritage_source_html($source)
{
    $source = trim((string) $source);
    if ($source === '') {
        return 'Belum tersedia';
    }

    $url = filter_var($source, FILTER_VALIDATE_URL);
    if ($url !== false) {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($scheme === 'http' || $scheme === 'https') {
            $safeUrl = escape_html($url);
            return '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">' . $safeUrl . '</a>';
        }
    }

    return nl2br(escape_html($source));
}

function heritage_display_value($value)
{
    $value = trim((string) $value);
    return $value === '' ? 'Belum tersedia' : nl2br(escape_html($value));
}

function short_text($value, $limit = 120)
{
    $value = trim((string) $value);
    if ($value === '') {
        return '';
    }

    if (mb_strwidth($value, 'UTF-8') > $limit) {
        return rtrim(mb_strimwidth($value, 0, $limit, '', 'UTF-8')) . '...';
    }

    return $value;
}

$objectRequested = array_key_exists('objek', $_GET);
$requestedObjectId = $objectRequested && isset($_GET['objek']) && is_string($_GET['objek'])
    ? filter_var($_GET['objek'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;
$heritageObject = null;
$heritageObjectNotFound = false;
$heritageItems = [];
$heritagePhotos = [];
$provinceRecord = null;
$provinceHeroPhoto = null;
$hasCultureData = false;
$cultureData = array_fill_keys(array_keys($cultureCategories), []);

if ($provinceIsValid) {
    require_once __DIR__ . '/koneksi.php';

    $provinceStatement = mysqli_prepare(
        $cnn,
        'SELECT id_provinsi, nama_provinsi, ibu_kota, deskripsi, sejarah, letak_geografis FROM provinsi WHERE nama_provinsi = ? LIMIT 1'
    );
    if ($provinceStatement === false) {
        culture_query_failure('Gagal menyiapkan identitas provinsi', mysqli_error($cnn));
    }
    if (!mysqli_stmt_bind_param($provinceStatement, 's', $provinceDatabaseName)) {
        culture_query_failure('Gagal mengikat nama provinsi', mysqli_stmt_error($provinceStatement));
    }
    if (!mysqli_stmt_execute($provinceStatement)) {
        culture_query_failure('Gagal mengambil identitas provinsi', mysqli_stmt_error($provinceStatement));
    }
    $provinceResult = mysqli_stmt_get_result($provinceStatement);
    if ($provinceResult === false) {
        culture_query_failure('Gagal membaca identitas provinsi', mysqli_stmt_error($provinceStatement));
    }
    $provinceRecord = mysqli_fetch_assoc($provinceResult) ?: null;
    mysqli_free_result($provinceResult);
    mysqli_stmt_close($provinceStatement);

    if ($provinceRecord !== null) {
        $provinceId = (int) $provinceRecord['id_provinsi'];
    if (isset($verifiedProvincePhotos[$provinceName])) {
        $heroCandidate = $verifiedProvincePhotos[$provinceName];
        $heroPath = project_image_path($heroCandidate['path']);
        if ($heroPath !== null) {
            $provinceHeroPhoto = [
                'path' => $heroPath,
                'caption' => $heroCandidate['caption'],
            ];
        }
    }
        foreach ($cultureCategories as $categoryName => $category) {
            $columns = array_merge(
                [$category['id'], $category['name'], $category['image']],
                array_values($category['fields'])
            );
            $sql = 'SELECT ' . implode(', ', $columns)
                . ' FROM ' . $category['table']
                . ' WHERE id_provinsi = ? ORDER BY ' . $category['name'] . ', ' . $category['id'];
            $cultureData[$categoryName] = fetch_culture_rows(
                $cnn,
                $sql,
                $provinceId,
                strtolower($categoryName)
            );
            $cultureData[$categoryName] = array_values(array_filter(
                $cultureData[$categoryName],
                function ($cultureItem) use ($category) {
                    return trim((string) $cultureItem[$category['name']]) !== '';
                }
            ));
            foreach ($cultureData[$categoryName] as &$cultureItem) {
                $cultureItemName = $cultureItem[$category['name']];
                if (isset($rejectedCulturePhotos[$provinceName][$categoryName][$cultureItemName])) {
                    $cultureItem['_image_path'] = null;
                    $cultureItem['_photo_unavailable'] = true;
                    continue;
                }

                $verifiedPhotoPath = isset(
                    $verifiedCulturePhotoPaths[$provinceName][$categoryName][$cultureItemName]
                )
                    ? $verifiedCulturePhotoPaths[$provinceName][$categoryName][$cultureItemName]
                    : $cultureItem[$category['image']];
                $cultureItem['_image_path'] = project_image_path($verifiedPhotoPath);
            }
            unset($cultureItem);
            if ($cultureData[$categoryName]) {
                $hasCultureData = true;
            }
        }
    }

    if ($objectRequested) {
        if ($requestedObjectId === false) {
            $heritageObjectNotFound = true;
            http_response_code(404);
        } else {
            $statement = mysqli_prepare(
                $cnn,
                'SELECT id, nama_cagar_budaya, provinsi, kabupaten_kota, kecamatan, alamat, kategori, deskripsi, sejarah, nilai_penting, tahun_penetapan, nomor_register, status_penetapan, sumber_informasi FROM cagar_budaya WHERE id = ? AND provinsi = ? LIMIT 1'
            );
            if ($statement === false) {
                heritage_query_failure('Gagal menyiapkan detail Cagar Budaya', mysqli_error($cnn));
            }
            if (!mysqli_stmt_bind_param($statement, 'is', $requestedObjectId, $provinceDatabaseName)) {
                heritage_query_failure('Gagal mengikat parameter detail Cagar Budaya', mysqli_stmt_error($statement));
            }
            if (!mysqli_stmt_execute($statement)) {
                heritage_query_failure('Gagal mengambil detail Cagar Budaya', mysqli_stmt_error($statement));
            }

            if (!mysqli_stmt_bind_result(
                $statement,
                $heritageId,
                $heritageName,
                $heritageProvince,
                $heritageCity,
                $heritageDistrict,
                $heritageAddress,
                $heritageCategory,
                $heritageDescription,
                $heritageHistory,
                $heritageImportance,
                $heritageYear,
                $heritageRegistration,
                $heritageStatus,
                $heritageInformationSource
            )) {
                heritage_query_failure('Gagal mengikat hasil detail Cagar Budaya', mysqli_stmt_error($statement));
            }
            $fetchResult = mysqli_stmt_fetch($statement);
            if ($fetchResult === false) {
                heritage_query_failure('Gagal membaca detail Cagar Budaya', mysqli_stmt_error($statement));
            }
            if ($fetchResult === null) {
                $heritageObjectNotFound = true;
                http_response_code(404);
            } else {
                $heritageObject = [
                    'id' => $heritageId,
                    'nama_cagar_budaya' => $heritageName,
                    'provinsi' => $heritageProvince,
                    'kabupaten_kota' => $heritageCity,
                    'kecamatan' => $heritageDistrict,
                    'alamat' => $heritageAddress,
                    'kategori' => $heritageCategory,
                    'deskripsi' => $heritageDescription,
                    'sejarah' => $heritageHistory,
                    'nilai_penting' => $heritageImportance,
                    'tahun_penetapan' => $heritageYear,
                    'nomor_register' => $heritageRegistration,
                    'status_penetapan' => $heritageStatus,
                    'sumber_informasi' => $heritageInformationSource,
                ];
                $pageTitle = $heritageName . ' | ' . $provinceName . ' | Budaya Nusantara';
            }
            mysqli_stmt_close($statement);
        }
    } else {
        $statement = mysqli_prepare(
            $cnn,
            'SELECT id, nama_cagar_budaya, kabupaten_kota, kecamatan, alamat, kategori, deskripsi, sejarah, status_penetapan, sumber_informasi FROM cagar_budaya WHERE provinsi = ? ORDER BY nama_cagar_budaya, id'
        );
        if ($statement === false) {
            heritage_query_failure('Gagal menyiapkan daftar Cagar Budaya', mysqli_error($cnn));
        }
        if (!mysqli_stmt_bind_param($statement, 's', $provinceDatabaseName)) {
            heritage_query_failure('Gagal mengikat parameter daftar Cagar Budaya', mysqli_stmt_error($statement));
        }
        if (!mysqli_stmt_execute($statement)) {
            heritage_query_failure('Gagal mengambil daftar Cagar Budaya', mysqli_stmt_error($statement));
        }

        if (!mysqli_stmt_bind_result(
            $statement,
            $heritageId,
            $heritageName,
            $heritageCity,
            $heritageDistrict,
            $heritageAddress,
            $heritageCategory,
            $heritageDescription,
            $heritageHistory,
            $heritageStatus,
            $heritageInformationSource
        )) {
            heritage_query_failure('Gagal mengikat hasil daftar Cagar Budaya', mysqli_stmt_error($statement));
        }
        while (true) {
            $fetchResult = mysqli_stmt_fetch($statement);
            if ($fetchResult === null) {
                break;
            }
            if ($fetchResult === false) {
                heritage_query_failure('Gagal membaca daftar Cagar Budaya', mysqli_stmt_error($statement));
            }
            $heritageItems[] = [
                'id' => $heritageId,
                'nama_cagar_budaya' => $heritageName,
                'kabupaten_kota' => $heritageCity,
                'kecamatan' => $heritageDistrict,
                'alamat' => $heritageAddress,
                'kategori' => $heritageCategory,
                'deskripsi' => $heritageDescription,
                'sejarah' => $heritageHistory,
                'status_penetapan' => $heritageStatus,
                'sumber_informasi' => $heritageInformationSource,
            ];
        }
        mysqli_stmt_close($statement);
    }

    if (!$objectRequested || $heritageObject !== null) {
        if ($objectRequested) {
            $photoSql = 'SELECT id, cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi FROM foto_cagar_budaya WHERE cagar_budaya_id = ? ORDER BY id';
        } else {
            $photoSql = 'SELECT f.id, f.cagar_budaya_id, f.nama_file, f.keterangan, f.sumber_foto, f.fotografer, f.lisensi FROM foto_cagar_budaya AS f INNER JOIN cagar_budaya AS c ON c.id = f.cagar_budaya_id WHERE c.provinsi = ? ORDER BY f.cagar_budaya_id, f.id';
        }

        $photoStatement = mysqli_prepare($cnn, $photoSql);
        if ($photoStatement === false) {
            heritage_query_failure('Gagal menyiapkan foto Cagar Budaya', mysqli_error($cnn));
        }
        $photoParameterBound = $objectRequested
            ? mysqli_stmt_bind_param($photoStatement, 'i', $requestedObjectId)
            : mysqli_stmt_bind_param($photoStatement, 's', $provinceDatabaseName);
        if (!$photoParameterBound) {
            heritage_query_failure('Gagal mengikat parameter foto Cagar Budaya', mysqli_stmt_error($photoStatement));
        }
        if (!mysqli_stmt_execute($photoStatement)) {
            heritage_query_failure('Gagal mengambil foto Cagar Budaya', mysqli_stmt_error($photoStatement));
        }

        if (!mysqli_stmt_bind_result(
            $photoStatement,
            $photoId,
            $photoHeritageId,
            $photoFileName,
            $photoCaption,
            $photoSource,
            $photoPhotographer,
            $photoLicense
        )) {
            heritage_query_failure('Gagal mengikat hasil foto Cagar Budaya', mysqli_stmt_error($photoStatement));
        }
        while (true) {
            $fetchResult = mysqli_stmt_fetch($photoStatement);
            if ($fetchResult === null) {
                break;
            }
            if ($fetchResult === false) {
                heritage_query_failure('Gagal membaca foto Cagar Budaya', mysqli_stmt_error($photoStatement));
            }
            $heritagePhotos[$photoHeritageId][] = [
                'id' => $photoId,
                'path' => heritage_photo_path($photoFileName),
                'keterangan' => $photoCaption,
                'sumber_foto' => $photoSource,
                'fotografer' => $photoPhotographer,
                'lisensi' => $photoLicense,
            ];
        }
        mysqli_stmt_close($photoStatement);
    }

    $heritageItemsToCheck = $heritageItems;
    if ($heritageObject !== null) {
        $heritageItemsToCheck[] = $heritageObject;
    }
    foreach ($heritageItemsToCheck as $item) {
        if (!isset($verifiedHeritagePhotos[$provinceName][$item['nama_cagar_budaya']])) {
            continue;
        }

        $verifiedPhoto = $verifiedHeritagePhotos[$provinceName][$item['nama_cagar_budaya']];
        $verifiedPhotoPath = heritage_photo_path($verifiedPhoto['path']);
        if ($verifiedPhotoPath === null) {
            error_log('Foto terverifikasi untuk ' . $item['nama_cagar_budaya'] . ' tidak dapat dibaca.');
            continue;
        }

        if (!isset($heritagePhotos[$item['id']])) {
            $heritagePhotos[$item['id']] = [];
        }
        array_unshift($heritagePhotos[$item['id']], [
            'id' => 0,
            'path' => $verifiedPhotoPath,
            'keterangan' => $verifiedPhoto['keterangan'],
            'sumber_foto' => $verifiedPhoto['sumber_foto'],
            'fotografer' => $verifiedPhoto['fotografer'],
            'lisensi' => $verifiedPhoto['lisensi'],
        ]);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f3f6f2">
    <title><?= escape_html($pageTitle) ?></title>
    <link rel="stylesheet" href="province.css?v=15">
</head>
<body class="province-page">
    <header class="province-header">
        <a class="province-brand" href="index.html#beranda">
            <img src="assets/images/logo-budaya-nusantara.svg" width="220" height="60" alt="Budaya Nusantara">
        </a>
        <nav class="province-nav" aria-label="Navigasi">
            <a href="index.html#jelajahi">Kembali ke peta</a>
            <span>Halo, <?= escape_html($_SESSION['user']['nama_lengkap']) ?></span>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </header>

    <main class="province-main">
        <?php if ($provinceName === ''): ?>
            <section class="province-not-found">
                <p class="province-kicker">Atlas budaya Indonesia</p>
                <h1>Provinsi tidak ditemukan</h1>
                <p>Nama provinsi tidak dikenali. Silakan kembali ke peta dan pilih salah satu dari 38 provinsi.</p>
                <a class="province-back" href="index.html#jelajahi">Kembali ke peta</a>
            </section>
        <?php else: ?>
            <section class="province-profile" aria-labelledby="province-title">
                <div class="province-profile-visual" aria-live="polite">
                    <?php if ($provinceHeroPhoto !== null): ?>
                        <figure class="province-profile-photo">
                            <img src="<?= escape_html($provinceHeroPhoto['path']) ?>" alt="<?= escape_html($provinceHeroPhoto['caption']) ?>" fetchpriority="high">
                            <figcaption>
                                <span><?= escape_html($provinceHeroPhoto['caption']) ?></span>
                                <a href="<?= strpos($provinceHeroPhoto['path'], 'assets/images/budaya/') === 0 ? 'assets/CREDITS-foto-otomatis.md' : 'assets/CREDITS.md' ?>">Kredit foto</a>
                            </figcaption>
                        </figure>
                    <?php elseif ($provinceSilhouette !== null): ?>
                        <figure class="province-profile-map">
                            <div class="province-silhouette-frame"><?= $provinceSilhouette ?></div>
                            <figcaption>Peta bentuk wilayah <?= escape_html($provinceName) ?> · <a href="assets/CREDITS.md">sumber peta</a></figcaption>
                        </figure>
                    <?php endif; ?>
                </div>
                <div class="province-profile-content">
                    <p class="province-kicker">Atlas Budaya Nusantara · Provinsi</p>
                    <h1 id="province-title"><?= escape_html($provinceName) ?></h1>
                    <?php if ($provinceRecord !== null && trim((string) $provinceRecord['deskripsi']) !== ''): ?>
                        <p class="province-profile-lede"><?= heritage_display_value($provinceRecord['deskripsi']) ?></p>
                    <?php endif; ?>

                    <?php if ($provinceRecord !== null): ?>
                        <dl class="province-profile-facts">
                            <?php if (trim((string) $provinceRecord['ibu_kota']) !== ''): ?>
                                <div><dt>Ibu kota</dt><dd><?= escape_html($provinceRecord['ibu_kota']) ?></dd></div>
                            <?php endif; ?>
                            <?php if (trim((string) $provinceRecord['letak_geografis']) !== ''): ?>
                                <div><dt>Letak geografis</dt><dd><?= escape_html($provinceRecord['letak_geografis']) ?></dd></div>
                            <?php endif; ?>
                        </dl>
                        <?php if (trim((string) $provinceRecord['sejarah']) !== ''): ?>
                            <div class="province-profile-history">
                                <h2>Sejarah singkat</h2>
                                <p><?= escape_html(short_text($provinceRecord['sejarah'], 250)) ?></p>
                                <?php if (mb_strwidth((string) $provinceRecord['sejarah'], 'UTF-8') > 250): ?>
                                    <details>
                                        <summary>Baca selengkapnya</summary>
                                        <p><?= heritage_display_value($provinceRecord['sejarah']) ?></p>
                                    </details>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($hasCultureData || (!$objectRequested && $heritageItems)): ?>
                        <div class="province-profile-highlights" aria-label="Ringkasan budaya">
                            <?php foreach ($cultureCategories as $categoryName => $category): ?>
                                <?php if ($cultureData[$categoryName]): ?>
                                    <?php
                                    $previewItem = $cultureData[$categoryName][0];
                                    $previewImage = $previewItem['_image_path'];
                                    $previewCaption = $categoryName . ' ' . $previewItem[$category['name']] . ', ' . $provinceName;
                                    $previewCredit = $previewImage !== null && strpos($previewImage, 'assets/images/budaya/') === 0
                                        ? 'assets/CREDITS-foto-otomatis.md'
                                        : 'assets/CREDITS.md';
                                    ?>
                                    <button type="button"
                                        data-image="<?= escape_html((string) $previewImage) ?>"
                                        data-caption="<?= escape_html($previewCaption) ?>"
                                        data-credit="<?= escape_html($previewCredit) ?>"
                                        aria-pressed="false"
                                        <?= $previewImage === null ? 'disabled title="Foto belum tersedia"' : '' ?>>
                                        <span><?= escape_html($categoryName) ?></span>
                                        <strong><?= escape_html($previewItem[$category['name']]) ?></strong>
                                    </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if (!$objectRequested && $heritageItems): ?>
                                <?php
                                $heritagePreviewPhoto = null;
                                if (!empty($heritagePhotos[$heritageItems[0]['id']])) {
                                    foreach ($heritagePhotos[$heritageItems[0]['id']] as $photo) {
                                        if ($photo['path'] !== null) {
                                            $heritagePreviewPhoto = $photo;
                                            break;
                                        }
                                    }
                                }
                                ?>
                                <button type="button"
                                    data-image="<?= escape_html($heritagePreviewPhoto !== null ? $heritagePreviewPhoto['path'] : '') ?>"
                                    data-caption="<?= escape_html('Cagar budaya ' . $heritageItems[0]['nama_cagar_budaya'] . ', ' . $provinceName) ?>"
                                    data-credit="assets/CREDITS.md"
                                    aria-pressed="false"
                                    <?= $heritagePreviewPhoto === null ? 'disabled title="Foto belum tersedia"' : '' ?>>
                                    <span>Cagar budaya</span>
                                    <strong><?= escape_html($heritageItems[0]['nama_cagar_budaya']) ?></strong>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <?php if ($objectRequested): ?>
            <section class="province-section heritage-section" id="cagar-budaya" aria-labelledby="heritage-title">
                <div class="province-section-heading">
                    <p class="province-kicker">Dokumentasi objek budaya</p>
                    <h2 id="heritage-title">Cagar Budaya di <?= escape_html($provinceName) ?></h2>
                </div>
                    <?php if ($heritageObjectNotFound): ?>
                        <div class="heritage-empty" role="status">
                            <h3>Objek Cagar Budaya tidak ditemukan</h3>
                            <p>Objek tersebut tidak tersedia atau bukan bagian dari provinsi ini.</p>
                            <a class="province-back" href="provinsi.php?nama=<?= rawurlencode($provinceName) ?>#cagar-budaya">Kembali ke daftar Cagar Budaya</a>
                        </div>
                    <?php else: ?>
                        <a class="heritage-back" href="provinsi.php?nama=<?= rawurlencode($provinceName) ?>#cagar-budaya">← Kembali ke daftar Cagar Budaya</a>
                        <?php
                        $displayablePhotos = array_filter(
                            isset($heritagePhotos[$heritageObject['id']])
                                ? $heritagePhotos[$heritageObject['id']]
                                : [],
                            function ($photo) {
                                return $photo['path'] !== null;
                            }
                        );
                        ?>
                        <article class="heritage-detail-card<?= $displayablePhotos ? '' : ' heritage-detail-card-no-gallery' ?>">
                            <?php if ($displayablePhotos): ?>
                                <div class="heritage-gallery" aria-label="Galeri foto dokumentasi">
                                    <?php foreach ($displayablePhotos as $photo): ?>
                                        <figure class="heritage-photo-item">
                                            <img src="<?= escape_html($photo['path']) ?>" alt="<?= escape_html($photo['keterangan'] ?: $heritageObject['nama_cagar_budaya']) ?>" loading="lazy">
                                            <figcaption>
                                                <p><?= heritage_display_value($photo['keterangan']) ?></p>
                                                <dl class="heritage-photo-credits">
                                                    <div><dt>Sumber foto</dt><dd><?= heritage_source_html($photo['sumber_foto']) ?></dd></div>
                                                    <div><dt>Fotografer</dt><dd><?= heritage_display_value($photo['fotografer']) ?></dd></div>
                                                    <div><dt>Lisensi</dt><dd><?= heritage_display_value($photo['lisensi']) ?></dd></div>
                                                </dl>
                                            </figcaption>
                                        </figure>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="heritage-detail-copy">
                                <?php if (trim((string) $heritageObject['kategori']) !== ''): ?>
                                    <span class="heritage-category"><?= escape_html($heritageObject['kategori']) ?></span>
                                <?php endif; ?>
                                <h3><?= escape_html($heritageObject['nama_cagar_budaya']) ?></h3>
                                <dl class="heritage-detail-facts">
                                    <?php
                                    $heritageDetailFields = [
                                        'Provinsi' => 'provinsi',
                                        'Kabupaten/Kota' => 'kabupaten_kota',
                                        'Kecamatan' => 'kecamatan',
                                        'Alamat/Lokasi' => 'alamat',
                                        'Deskripsi' => 'deskripsi',
                                        'Sejarah/Latar belakang' => 'sejarah',
                                        'Nilai penting/keunikan' => 'nilai_penting',
                                        'Tahun penetapan' => 'tahun_penetapan',
                                        'Nomor registrasi/penetapan' => 'nomor_register',
                                        'Status penetapan' => 'status_penetapan',
                                    ];
                                    foreach ($heritageDetailFields as $fieldLabel => $fieldName):
                                        if (trim((string) $heritageObject[$fieldName]) === '') {
                                            continue;
                                        }
                                    ?>
                                        <div><dt><?= escape_html($fieldLabel) ?></dt><dd><?= heritage_display_value($heritageObject[$fieldName]) ?></dd></div>
                                    <?php endforeach; ?>
                                    <?php if (trim((string) $heritageObject['sumber_informasi']) !== ''): ?>
                                        <div><dt>Sumber informasi</dt><dd><?= heritage_source_html($heritageObject['sumber_informasi']) ?></dd></div>
                                    <?php endif; ?>
                                </dl>
                            </div>
                        </article>
                    <?php endif; ?>
            </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="province-footer">
        <a href="index.html#jelajahi">Kembali menjelajahi 38 provinsi</a>
        <a href="assets/CREDITS.md">Sumber data, foto, dan lisensi</a>
    </footer>
    <script src="province.js?v=1" defer></script>
</body>
</html>
