<?php
/**
 * Pengunduh foto budaya dari Wikimedia Commons (jalankan SEKALI di komputer yang online).
 *
 *   php scripts/ambil_foto_commons.php                  -> simulasi (tidak mengubah apa pun)
 *   php scripts/ambil_foto_commons.php --apply          -> unduh foto + isi kolom gambar
 *   php scripts/ambil_foto_commons.php --apply --only="Jawa Barat"
 *   php scripts/ambil_foto_commons.php --apply --limit=20
 *   php scripts/ambil_foto_commons.php --ketat           -> tolak kecocokan longgar (nama provinsi harus ada)
 *   php scripts/ambil_foto_commons.php --resize-existing -> kecilkan foto lokal > 1,5 MB (backup dulu)
 *
 * Hanya foto berlisensi CC BY, CC BY-SA, CC0, atau Public domain yang diterima, dan nama
 * fotografer harus ada. Atribusi dicatat di assets/CREDITS-foto-otomatis.md.
 * Hanya mengisi baris yang kolom gambarnya masih kosong; tidak menimpa foto lama.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../koneksi.php';

$apply = in_array('--apply', $argv, true);
$resizeExisting = in_array('--resize-existing', $argv, true);
$strict = in_array('--ketat', $argv, true);
$only = null;
$limit = 0;
foreach ($argv as $arg) {
    if (strpos($arg, '--only=') === 0) {
        $only = trim(substr($arg, 7), "\"' ");
    } elseif (strpos($arg, '--limit=') === 0) {
        $limit = max(0, (int) substr($arg, 8));
    }
}

echo "Skrip foto Commons versi 3 (peringkat kandidat + diagnosis)\n";
$root = realpath(__DIR__ . '/..');
$imagesRoot = $root . '/assets/images';
$creditsFile = $root . '/assets/CREDITS-foto-otomatis.md';

$ALIASES = [
    'aceh' => ['aceh'], 'bali' => ['bali'], 'banten' => ['banten', 'baduy', 'badui'],
    'bengkulu' => ['bengkulu', 'rejang'], 'yogyakarta' => ['yogyakarta', 'jogja', 'yogya'],
    'jakarta' => ['jakarta', 'betawi', 'batavia'], 'gorontalo' => ['gorontalo'],
    'jambi' => ['jambi'], 'jawa barat' => ['west java', 'sunda', 'sundanese', 'bandung'],
    'jawa tengah' => ['central java', 'javanese', 'surakarta', 'solo', 'semarang'],
    'jawa timur' => ['east java', 'madura', 'surabaya'],
    'kalimantan barat' => ['west kalimantan', 'dayak', 'pontianak', 'sambas'],
    'kalimantan selatan' => ['south kalimantan', 'banjar', 'banjarmasin'],
    'kalimantan tengah' => ['central kalimantan', 'dayak'],
    'kalimantan timur' => ['east kalimantan', 'dayak', 'kutai', 'samarinda'],
    'kalimantan utara' => ['north kalimantan', 'dayak', 'tarakan', 'tidung'],
    'kepulauan bangka belitung' => ['bangka', 'belitung'],
    'kepulauan riau' => ['riau islands', 'kepulauan riau', 'tanjungpinang', 'batam', 'penyengat'],
    'lampung' => ['lampung'], 'maluku' => ['maluku', 'moluccas', 'ambon'],
    'maluku utara' => ['north maluku', 'ternate', 'tidore', 'halmahera'],
    'nusa tenggara barat' => ['west nusa tenggara', 'lombok', 'sasak', 'sumbawa'],
    'nusa tenggara timur' => ['east nusa tenggara', 'sumba', 'flores', 'manggarai', 'timor'],
    'papua' => ['papua', 'jayapura', 'sentani'],
    'papua barat' => ['west papua', 'manokwari', 'arfak'],
    'papua barat daya' => ['southwest papua', 'sorong', 'raja ampat', 'moi'],
    'papua pegunungan' => ['highland papua', 'wamena', 'baliem', 'dani'],
    'papua selatan' => ['south papua', 'merauke', 'asmat'],
    'papua tengah' => ['central papua', 'mimika', 'nabire', 'kamoro'],
    'riau' => ['riau', 'pekanbaru', 'melayu'],
    'sulawesi barat' => ['west sulawesi', 'mandar', 'majene'],
    'sulawesi selatan' => ['south sulawesi', 'makassar', 'bugis', 'toraja'],
    'sulawesi tengah' => ['central sulawesi', 'kaili', 'palu'],
    'sulawesi tenggara' => ['southeast sulawesi', 'tolaki', 'buton', 'kendari'],
    'sulawesi utara' => ['north sulawesi', 'minahasa', 'manado'],
    'sumatera barat' => ['west sumatra', 'minangkabau', 'padang'],
    'sumatera selatan' => ['south sumatra', 'palembang'],
    'sumatera utara' => ['north sumatra', 'batak', 'medan'],
];


$CATEGORIES = [
    ['table' => 'tarian_daerah', 'id' => 'id_tarian', 'name' => 'nama_tarian'],
    ['table' => 'rumah_adat', 'id' => 'id_rumah', 'name' => 'nama_rumah'],
    ['table' => 'pakaian_adat', 'id' => 'id_pakaian', 'name' => 'nama_pakaian'],
    ['table' => 'makanan_khas', 'id' => 'id_makanan', 'name' => 'nama_makanan'],
    ['table' => 'alat_musik', 'id' => 'id_musik', 'name' => 'nama_alat_musik'],
];

function norm($value)
{
    $value = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $value = strtolower($value);
    $n = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim(preg_replace('/\s+/', ' ', $n === null ? $value : $n));
}

function has_words($text, $words)
{
    foreach ($words as $w) {
        if ($w !== '' && strpos(' ' . $text . ' ', ' ' . $w . ' ') === false) {
            return false;
        }
    }
    return true;
}

function slugify($value)
{
    $s = norm($value);
    $s = str_replace(' ', '-', $s);
    return $s === '' ? 'item' : $s;
}

function meta_value($meta, $key)
{
    return isset($meta[$key]['value']) && is_string($meta[$key]['value']) ? trim($meta[$key]['value']) : '';
}

function word_in_text($text, $word)
{
    if ($word === '') {
        return true;
    }
    if (strpos(' ' . $text . ' ', ' ' . $word . ' ') !== false) {
        return true;
    }
    if (strlen($word) >= 5) {
        foreach (explode(' ', $text) as $t) {
            if (strlen($t) >= 5 && (strpos($t, $word) === 0 || strpos($word, $t) === 0)) {
                return true;
            }
        }
    }
    return false;
}

function words_in_text($text, $words)
{
    foreach ($words as $w) {
        if (!word_in_text($text, $w)) {
            return false;
        }
    }
    return true;
}

function object_match($text, $words)
{
    if (!$words) {
        return false;
    }
    if (words_in_text($text, $words)) {
        return true;
    }
    $squashed = implode('', $words);
    return strlen($squashed) >= 6 && strpos(str_replace(' ', '', $text), $squashed) !== false;
}

function object_words($objectName, $provinceName)
{
    $objectWords = preg_split('/\s+/', norm($objectName), -1, PREG_SPLIT_NO_EMPTY);
    $provinceWords = preg_split('/\s+/', norm($provinceName), -1, PREG_SPLIT_NO_EMPTY);
    $provinceWords = array_values(array_diff($provinceWords, ['daerah', 'istimewa', 'dki', 'provinsi']));
    $generic = ['adat', 'alat', 'baju', 'food', 'house', 'indonesia', 'khas', 'makanan', 'musik',
        'pakaian', 'rumah', 'tari', 'tarian', 'tradisional', 'traditional', 'dan'];
    $distinct = array_values(array_diff($objectWords, $provinceWords, $generic));
    $required = $distinct ? $distinct : array_values(array_diff($objectWords, $provinceWords));
    return [$required, $provinceWords];
}

// 0 = tidak cocok, 1 = cocok longgar (nama objek ada di judul berkas), 2 = cocok ketat (objek + provinsi/alias)
function match_level($page, $meta, $objectName, $provinceName, $ALIASES)
{
    $cats = [];
    if (isset($page['categories']) && is_array($page['categories'])) {
        foreach ($page['categories'] as $c) {
            if (isset($c['title'])) {
                $cats[] = $c['title'];
            }
        }
    }
    $title = isset($page['title']) ? $page['title'] : '';
    $text = norm(implode(' ', [$title, meta_value($meta, 'ImageDescription'), meta_value($meta, 'ObjectName'),
        meta_value($meta, 'Categories'), implode(' ', $cats)]));
    $fileLabel = norm($title . ' ' . meta_value($meta, 'ObjectName'));
    $bad = ['ingredient', 'ingredients', 'bahan', 'patung', 'statue', 'monument', 'tugu', 'logo', 'peta', 'map',
        'bendera', 'flag', 'stamp', 'prangko', 'poster', 'diagram', 'vendor', 'penjual'];
    foreach ($bad as $b) {
        if (word_in_text($fileLabel, $b)) {
            return 0;
        }
    }
    list($required, $provinceWords) = object_words($objectName, $provinceName);
    if (!object_match($text, $required)) {
        return 0;
    }
    $provinceOk = words_in_text($text, $provinceWords);
    $key = implode(' ', $provinceWords);
    if (!$provinceOk && isset($ALIASES[$key])) {
        foreach ($ALIASES[$key] as $alias) {
            if (words_in_text($text, preg_split('/\s+/', $alias))) {
                $provinceOk = true;
                break;
            }
        }
    }
    if ($provinceOk) {
        return 2;
    }
    return object_match($fileLabel, $required) ? 1 : 0;
}

function allowed_license($name)
{
    return (bool) preg_match('/\A(?:CC BY(?:-SA)?\s*[0-9.]+|CC0(?:\s*[0-9.]+)?|Public domain)\z/i', $name);
}

function http_get($url, $binary = false)
{
    $h = curl_init($url);
    curl_setopt_array($h, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => 40,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_USERAGENT => 'BudayaNusantara/1.0 (tugas web budaya; unduhan foto Commons sekali jalan)',
        CURLOPT_HTTPHEADER => [$binary ? 'Accept: image/*' : 'Accept: application/json'],
    ]);
    $body = curl_exec($h);
    $status = (int) curl_getinfo($h, CURLINFO_RESPONSE_CODE);
    $GLOBALS['LAST_STATUS'] = $status;
    curl_close($h);
    return ($body !== false && $status >= 200 && $status < 300) ? $body : null;
}

function search_commons($query, $objectName, $provinceName, $ALIASES)
{
    global $DIAG;
    $params = [
        'action' => 'query', 'format' => 'json', 'formatversion' => 2,
        'generator' => 'search', 'gsrnamespace' => 6, 'gsrsearch' => 'file:' . $query, 'gsrlimit' => 20,
        'prop' => 'imageinfo|categories', 'iiprop' => 'url|extmetadata|mime|size', 'iiurlwidth' => 1000,
        'cllimit' => 30,
    ];
    $body = http_get('https://commons.wikimedia.org/w/api.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986));
    usleep(1100000);
    $payload = $body === null ? null : json_decode($body, true);
    if (!is_array($payload)) {
        $DIAG['fail']++;
        $DIAG['status'] = isset($GLOBALS['LAST_STATUS']) ? $GLOBALS['LAST_STATUS'] : 0;
        return null;
    }
    if (!isset($payload['query']['pages'])) {
        return [];
    }
    $best = [];
    foreach ($payload['query']['pages'] as $page) {
        if (!isset($page['title'], $page['imageinfo'][0]) || strpos($page['title'], 'File:') !== 0) {
            continue;
        }
        $info = $page['imageinfo'][0];
        $DIAG['raw']++;
        $meta = isset($info['extmetadata']) && is_array($info['extmetadata']) ? $info['extmetadata'] : [];
        $mime = isset($info['mime']) ? $info['mime'] : '';
        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
            continue;
        }
        if (isset($info['width']) && $info['width'] < 400) {
            continue;
        }
        $level = match_level($page, $meta, $objectName, $provinceName, $ALIASES);
        if ($level !== 2 || meta_value($meta, 'Restrictions') !== '') {
            continue;
        }
        $DIAG['name']++;
        $license = meta_value($meta, 'LicenseShortName');
        $artist = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(meta_value($meta, 'Artist')), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $thumb = isset($info['thumburl']) ? $info['thumburl'] : '';
        $filePage = isset($info['descriptionurl']) ? $info['descriptionurl'] : '';
        if (!allowed_license($license) || $artist === '' || $thumb === '' || $filePage === ''
            || strpos($thumb, 'https://upload.wikimedia.org/') !== 0
            || strpos($filePage, 'https://commons.wikimedia.org/') !== 0) {
            continue;
        }
        $DIAG['ok']++;
        $cand = [
            'title' => substr($page['title'], 5), 'thumb' => $thumb, 'mime' => $mime,
            'file_page' => $filePage, 'artist' => $artist, 'license' => $license, 'level' => $level,
        ];
        if (!$best || $level > $best['level']) {
            $best = $cand;
        }
    }
    return $best;
}

function shrink_image($path, $maxSide = 1600, $quality = 82)
{
    if (!function_exists('imagecreatefromjpeg')) {
        return false;
    }
    $info = @getimagesize($path);
    if (!$info || $info[2] !== IMAGETYPE_JPEG) {
        return false;
    }
    $img = @imagecreatefromjpeg($path);
    if (!$img) {
        return false;
    }
    $w = imagesx($img);
    $h = imagesy($img);
    if (max($w, $h) > $maxSide) {
        $scaled = imagescale($img, $w >= $h ? $maxSide : (int) round($w * $maxSide / $h));
        if ($scaled) {
            imagedestroy($img);
            $img = $scaled;
        }
    }
    $ok = imagejpeg($img, $path, $quality);
    imagedestroy($img);
    return $ok;
}

// ---------- Mode kecilkan foto lokal ----------
if ($resizeExisting) {
    $backup = $imagesRoot . '/_backup_besar';
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($imagesRoot, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        $p = $file->getPathname();
        if (strpos($p, '_backup_besar') !== false || !preg_match('/\.jpe?g\z/i', $p) || $file->getSize() < 1572864) {
            continue;
        }
        $before = $file->getSize();
        echo 'Kecilkan ' . substr($p, strlen($root) + 1) . ' (' . round($before / 1048576, 1) . " MB)\n";
        if ($apply) {
            if (!is_dir($backup)) {
                mkdir($backup, 0777, true);
            }
            copy($p, $backup . '/' . basename($p));
            clearstatcache(true, $p);
            echo shrink_image($p) ? '  -> ' . round(filesize($p) / 1024) . " KB\n" : "  -> gagal (GD tidak tersedia?)\n";
        }
    }
    if (!$apply) {
        echo "Simulasi saja. Tambahkan --apply untuk benar-benar mengecilkan (asli disalin ke assets/images/_backup_besar).\n";
    }
    exit(0);
}

// ---------- Mode unduh foto ----------
$DIAG = ['fail' => 0, 'raw' => 0, 'name' => 0, 'ok' => 0, 'status' => 0];
$found = 0;
$missing = [];
$processed = 0;
$creditRows = [];

foreach ($CATEGORIES as $cat) {
    $sql = 'SELECT item.`' . $cat['id'] . '` AS id, item.`' . $cat['name'] . '` AS name, p.nama_provinsi AS prov'
        . ' FROM `' . $cat['table'] . '` AS item INNER JOIN provinsi p ON p.id_provinsi = item.id_provinsi'
        . " WHERE item.gambar IS NULL OR item.gambar = ''";
    $res = mysqli_query($cnn, $sql);
    if (!$res) {
        fwrite(STDERR, 'Query gagal: ' . mysqli_error($cnn) . "\n");
        continue;
    }
    while ($row = mysqli_fetch_assoc($res)) {
        if ($only !== null && strcasecmp($only, $row['prov']) !== 0) {
            continue;
        }
        if ($limit > 0 && $processed >= $limit) {
            break 2;
        }
        $processed++;
        $provShort = preg_replace('/\A(?:dki|di|daerah istimewa)\s+/i', '', trim($row['prov']));
        $label = $cat['table'] . ' | ' . $row['prov'] . ' | ' . $row['name'];

        $DIAG = ['fail' => 0, 'raw' => 0, 'name' => 0, 'ok' => 0, 'status' => 0];
        list($requiredWords, $provWords) = object_words($row['name'], $row['prov']);
        $queries = [$row['name'] . ' ' . $provShort, $row['name']];
        $coreQuery = implode(' ', $requiredWords);
        if ($coreQuery !== '' && !in_array($coreQuery, $queries, true)) {
            $queries[] = $coreQuery;
        }
        $hit = [];
        $loose = [];
        foreach ($queries as $q) {
            $r = search_commons($q, $row['name'], $row['prov'], $ALIASES);
            if (is_array($r) && $r) {
                if ($r['level'] === 2) {
                    $hit = $r;
                    break;
                }
                if (!$loose) {
                    $loose = $r;
                }
            }
        }
        if (!$hit && $loose && !$strict) {
            $hit = $loose;
        }
        if (!$hit) {
            $missing[] = $label;
            echo "[tidak ada] $label (api gagal " . $DIAG['fail'] . ' [HTTP ' . $DIAG['status'] . '], hasil mentah ' . $DIAG['raw']
                . ', nama cocok ' . $DIAG['name'] . ', lisensi ok ' . $DIAG['ok'] . ")\n";
            continue;
        }
        echo ($hit['level'] === 2 ? '[ditemukan] ' : '[ditemukan-longgar] ') . $label . ' <- ' . $hit['title']
            . ' (' . $hit['license'] . ', ' . $hit['artist'] . ")\n";
        if (!$apply) {
            $found++;
            continue;
        }

        $dirName = slugify($row['prov']);
        $dir = $imagesRoot . '/budaya/' . $dirName;
        if (!is_dir($dir) && !mkdir($dir, 0777, true)) {
            fwrite(STDERR, "  gagal membuat folder $dir\n");
            continue;
        }
        $ext = $hit['mime'] === 'image/png' ? 'png' : 'jpg';
        $fileName = slugify($row['name']) . '.' . $ext;
        $target = $dir . '/' . $fileName;
        if (file_exists($target)) {
            $fileName = slugify($row['name']) . '-' . substr(md5($hit['title']), 0, 6) . '.' . $ext;
            $target = $dir . '/' . $fileName;
        }
        $bin = http_get($hit['thumb'], true);
        usleep(1100000);
        $check = $bin === null ? false : @getimagesizefromstring($bin);
        if ($bin === null || !$check || !in_array($check['mime'], ['image/jpeg', 'image/png'], true) || strlen($bin) > 3145728) {
            echo "  unduhan gagal atau tidak valid, dilewati\n";
            $missing[] = $label . ' (unduhan gagal)';
            continue;
        }
        if (file_put_contents($target, $bin) === false) {
            echo "  gagal menyimpan file\n";
            continue;
        }
        $stored = 'assets/images/budaya/' . $dirName . '/' . $fileName;
        $upd = mysqli_prepare($cnn, 'UPDATE `' . $cat['table'] . '` SET gambar = ? WHERE `' . $cat['id'] . "` = ? AND (gambar IS NULL OR gambar = '')");
        mysqli_stmt_bind_param($upd, 'si', $stored, $row['id']);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);
        $found++;
        $creditRows[] = '| `' . $stored . '` | ' . $row['name'] . ' (' . $row['prov'] . ') | "' . str_replace('|', '/', $hit['title'])
            . '" — ' . str_replace('|', '/', $hit['artist']) . ' | ' . $hit['license'] . ' | [halaman berkas](' . $hit['file_page'] . ') |';
    }
}

if ($apply && $creditRows) {
    $header = file_exists($creditsFile) ? '' : "# Atribusi foto yang diunduh otomatis dari Wikimedia Commons\n\n| Berkas lokal | Objek | Karya dan fotografer | Lisensi | Sumber |\n| --- | --- | --- | --- | --- |\n";
    file_put_contents($creditsFile, $header . implode("\n", $creditRows) . "\n", FILE_APPEND);
}

echo "\nSelesai. Foto " . ($apply ? 'tersimpan' : 'ditemukan (simulasi)') . ": $found; belum ada foto: " . count($missing) . "\n";
if ($missing) {
    echo "Item tanpa foto otomatis (isi manual atau ganti nama pencarian):\n - " . implode("\n - ", $missing) . "\n";
}
if (!$apply) {
    echo "Ini simulasi. Jalankan lagi dengan --apply untuk mengunduh dan menyimpan.\n";
}
