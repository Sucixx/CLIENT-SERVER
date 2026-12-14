<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (in_array('--dry-run-all', $argv, true) && in_array('--apply', $argv, true)) {
    fwrite(STDERR, "--dry-run-all hanya baca; gunakan --bulk-verified untuk kandidat terkurasi yang sudah diverifikasi.\n");
    exit(2);
}

require_once __DIR__ . '/../koneksi.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function import_log($message)
{
    $logPath = getenv('BUDAYA_IMPORT_LOG');
    if ($logPath === false || trim($logPath) === '') {
        $logPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'budaya-nusantara-import.log';
    }

    $directory = dirname($logPath);
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Direktori log impor tidak dapat dibuat: ' . $directory);
    }

    $entry = gmdate('c') . ' ' . $message . PHP_EOL;
    if (file_put_contents($logPath, $entry, FILE_APPEND | LOCK_EX) === false) {
        throw new RuntimeException('Log impor tidak dapat ditulis: ' . $logPath);
    }
}

function normalize_import_text($value)
{
    $value = strtolower(trim((string) $value));
    $normalized = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim($normalized === null ? $value : $normalized);
}

function wikidata_request($parameters)
{
    static $lastRequestAt = 0.0;
    $endpoint = 'https://www.wikidata.org/w/api.php';
    $userAgent = 'BudayaNusantaraImporter/1.0 (PHP CLI; local project importer)';
    $contact = getenv('BUDAYA_IMPORT_CONTACT');
    if ($contact !== false && trim($contact) !== '') {
        $userAgent .= ' (' . trim($contact) . ')';
    }

    $elapsed = microtime(true) - $lastRequestAt;
    if ($lastRequestAt > 0 && $elapsed < 2.0) {
        usleep((int) ((2.0 - $elapsed) * 1000000));
    }

    $url = $endpoint . '?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    $lastError = '';
    for ($attempt = 0; $attempt < 3; $attempt++) {
        $handle = curl_init($url);
        if ($handle === false) {
            throw new RuntimeException('Tidak dapat memulai permintaan Wikidata.');
        }

        $retryAfter = null;
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_HEADERFUNCTION => static function ($handle, $headerLine) use (&$retryAfter) {
                if (stripos($headerLine, 'Retry-After:') === 0) {
                    $retryAfter = trim(substr($headerLine, strlen('Retry-After:')));
                }
                return strlen($headerLine);
            },
        ]);
        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $lastError = curl_error($handle);
        curl_close($handle);
        $lastRequestAt = microtime(true);

        if ($body !== false && $status >= 200 && $status < 300) {
            $payload = json_decode($body, true);
            if (!is_array($payload) || isset($payload['error'])) {
                throw new RuntimeException('Respons Wikidata bukan JSON yang valid.');
            }
            return $payload;
        }

        if ($attempt < 2) {
            $retryDelay = 1 << $attempt;
            if ($status === 429) {
                if ($retryAfter !== null && ctype_digit($retryAfter)) {
                    $retryDelay = (int) $retryAfter;
                } elseif ($retryAfter !== null) {
                    $retryAt = strtotime($retryAfter);
                    if ($retryAt !== false) {
                        $retryDelay = max(1, $retryAt - time());
                    } else {
                        $retryDelay = 5 << $attempt;
                    }
                } else {
                    $retryDelay = 5 << $attempt;
                }
            }
            sleep(max(1, $retryDelay));
        }
    }

    throw new RuntimeException(
        'Permintaan Wikidata gagal (HTTP ' . $status . '): ' . ($lastError ?: 'respons tidak valid')
    );
}

function wikidata_entity_id($claim)
{
    if (!isset($claim['mainsnak']['datavalue']['value']['id'])) {
        return null;
    }

    return $claim['mainsnak']['datavalue']['value']['id'];
}

function claim_has_entity($claims, $property, $entityId)
{
    if (!isset($claims[$property]) || !is_array($claims[$property])) {
        return false;
    }

    foreach ($claims[$property] as $claim) {
        if (wikidata_entity_id($claim) === $entityId) {
            return true;
        }
    }

    return false;
}

function claim_has_any_entity($claims, $properties, $entityIds)
{
    foreach ($properties as $property) {
        foreach ($entityIds as $entityId) {
            if (claim_has_entity($claims, $property, $entityId)) {
                return true;
            }
        }
    }

    return false;
}

function entity_location_ids($claims)
{
    $locationIds = [];
    foreach (['P276', 'P131'] as $property) {
        if (empty($claims[$property]) || !is_array($claims[$property])) {
            continue;
        }
        foreach ($claims[$property] as $claim) {
            $id = wikidata_entity_id($claim);
            if ($id !== null) {
                $locationIds[$id] = $id;
            }
        }
    }

    return $locationIds;
}

function source_province_aliases($provinceName)
{
    $aliases = [$provinceName];
    $knownAliases = [
        'Aceh' => [],
        'Bali' => [],
        'Banten' => [],
        'Bengkulu' => [],
        'DI Yogyakarta' => [
            'Daerah Istimewa Yogyakarta',
            'Special Region of Yogyakarta',
            'Yogyakarta',
        ],
        'DKI Jakarta' => [
            'Jakarta',
            'Daerah Khusus Ibukota Jakarta',
            'Special Capital Region of Jakarta',
        ],
        'Gorontalo' => [],
        'Jambi' => [],
        'Jawa Barat' => ['West Java'],
        'Jawa Tengah' => ['Central Java'],
        'Jawa Timur' => ['East Java'],
        'Kalimantan Barat' => ['West Kalimantan'],
        'Kalimantan Selatan' => ['South Kalimantan'],
        'Kalimantan Tengah' => ['Central Kalimantan'],
        'Kalimantan Timur' => ['East Kalimantan'],
        'Kalimantan Utara' => ['North Kalimantan'],
        'Kepulauan Bangka Belitung' => [
            'Bangka Belitung Islands',
            'Bangka Belitung',
        ],
        'Kepulauan Riau' => ['Riau Islands'],
        'Lampung' => [],
        'Maluku' => [],
        'Maluku Utara' => ['North Maluku'],
        'Nusa Tenggara Barat' => ['West Nusa Tenggara'],
        'Nusa Tenggara Timur' => ['East Nusa Tenggara'],
        'Papua' => [],
        'Papua Barat' => ['West Papua'],
        'Papua Barat Daya' => ['Southwest Papua'],
        'Papua Pegunungan' => ['Highland Papua', 'Papua Highlands'],
        'Papua Selatan' => ['South Papua'],
        'Papua Tengah' => ['Central Papua'],
        'Riau' => [],
        'Sulawesi Barat' => ['West Sulawesi'],
        'Sulawesi Selatan' => ['South Sulawesi'],
        'Sulawesi Tengah' => ['Central Sulawesi'],
        'Sulawesi Tenggara' => ['Southeast Sulawesi'],
        'Sulawesi Utara' => ['North Sulawesi'],
        'Sumatera Barat' => [
            'West Sumatra',
            'West Sumatera',
            'Sumatra Barat',
        ],
        'Sumatera Selatan' => ['South Sumatra'],
        'Sumatera Utara' => ['North Sumatra'],
    ];

    if (isset($knownAliases[$provinceName])) {
        $aliases = array_merge($aliases, $knownAliases[$provinceName]);
    }

    return $aliases;
}

function text_contains_phrase($text, $phrase)
{
    $normalizedText = ' ' . normalize_import_text($text) . ' ';
    $normalizedPhrase = ' ' . normalize_import_text($phrase) . ' ';
    return $normalizedPhrase !== '  ' && strpos($normalizedText, $normalizedPhrase) !== false;
}

function find_saman_entity()
{
    $search = wikidata_request([
        'action' => 'wbsearchentities',
        'search' => 'Tari Saman',
        'language' => 'id',
        'uselang' => 'id',
        'type' => 'item',
        'limit' => 10,
        'format' => 'json',
    ]);

    if (empty($search['search']) || !is_array($search['search'])) {
        throw new RuntimeException('Wikidata tidak menemukan kandidat Tari Saman.');
    }

    foreach ($search['search'] as $candidate) {
        if (empty($candidate['id']) || !preg_match('/\AQ[1-9][0-9]*\z/', $candidate['id'])) {
            continue;
        }

        $response = wikidata_request([
            'action' => 'wbgetentities',
            'ids' => $candidate['id'],
            'props' => 'labels|descriptions|claims',
            'languages' => 'id|en',
            'format' => 'json',
        ]);
        $entity = isset($response['entities'][$candidate['id']])
            ? $response['entities'][$candidate['id']]
            : null;
        if (!is_array($entity) || !isset($entity['claims']) || !is_array($entity['claims'])) {
            continue;
        }

        if (claim_has_entity($entity['claims'], 'P279', 'Q3015654')
            && claim_has_entity($entity['claims'], 'P495', 'Q252')) {
            return $entity;
        }
    }

    throw new RuntimeException('Tidak ada kandidat terverifikasi untuk Tari Saman dari Wikidata.');
}

function get_province_rows($connection)
{
    $result = mysqli_query(
        $connection,
        'SELECT id_provinsi, nama_provinsi FROM provinsi ORDER BY nama_provinsi'
    );
    $provinces = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $provinces[] = [
            'id' => (int) $row['id_provinsi'],
            'name' => $row['nama_provinsi'],
        ];
    }
    mysqli_free_result($result);

    if (count($provinces) !== 38) {
        throw new RuntimeException(
            'Impor dibatalkan: tabel provinsi berisi ' . count($provinces) . ' baris, bukan 38.'
        );
    }

    return $provinces;
}

function find_matching_province($connection, $entity)
{
    $claims = $entity['claims'];
    $locationIds = entity_location_ids($claims);
    $provinceRows = get_province_rows($connection);
    $matches = [];

    if ($locationIds) {
        $labels = wikidata_request([
            'action' => 'wbgetentities',
            'ids' => implode('|', $locationIds),
            'props' => 'labels',
            'languages' => 'id|en',
            'format' => 'json',
        ]);

        foreach ($locationIds as $locationId) {
            $location = isset($labels['entities'][$locationId]) ? $labels['entities'][$locationId] : [];
            $label = isset($location['labels']['id']['value'])
                ? $location['labels']['id']['value']
                : (isset($location['labels']['en']['value']) ? $location['labels']['en']['value'] : '');

            foreach ($provinceRows as $province) {
                foreach (source_province_aliases($province['name']) as $alias) {
                    if (normalize_import_text($alias) === normalize_import_text($label)) {
                        $matches[$province['id']] = $province;
                    }
                }
            }
        }
    }

    if (!$matches) {
        $descriptions = [];
        foreach (['id', 'en'] as $language) {
            if (isset($entity['descriptions'][$language]['value'])) {
                $descriptions[] = $entity['descriptions'][$language]['value'];
            }
        }
        $descriptionText = implode(' ', $descriptions);

        foreach ($provinceRows as $province) {
            foreach (source_province_aliases($province['name']) as $alias) {
                if (text_contains_phrase($descriptionText, $alias)) {
                    $matches[$province['id']] = $province;
                }
            }
        }
    }

    if (count($matches) !== 1) {
        throw new RuntimeException(
            'Kecocokan provinsi tidak tunggal berdasarkan klaim lokasi atau deskripsi Wikidata.'
        );
    }

    return array_values($matches)[0];
}

function first_entity_text($entity, $field)
{
    foreach (['id', 'en'] as $language) {
        if (isset($entity[$field][$language]['value'])
            && trim($entity[$field][$language]['value']) !== '') {
            return trim($entity[$field][$language]['value']);
        }
    }

    return '';
}

function description_for_province($entity, $province)
{
    foreach (['id', 'en'] as $language) {
        if (isset($entity['descriptions'][$language]['value'])) {
            $description = trim($entity['descriptions'][$language]['value']);
            foreach (source_province_aliases($province['name']) as $alias) {
                if (text_contains_phrase($description, $alias)) {
                    return $description;
                }
            }
        }
    }

    return first_entity_text($entity, 'descriptions');
}

function search_wikidata_entities($searchTerm)
{
    $search = wikidata_request([
        'action' => 'wbsearchentities',
        'search' => $searchTerm,
        'language' => 'id',
        'uselang' => 'id',
        'type' => 'item',
        'limit' => 10,
        'format' => 'json',
    ]);

    return !empty($search['search']) && is_array($search['search'])
        ? $search['search']
        : [];
}

function fetch_wikidata_entity($entityId)
{
    $response = wikidata_request([
        'action' => 'wbgetentities',
        'ids' => $entityId,
        'props' => 'labels|descriptions|claims',
        'languages' => 'id|en',
        'format' => 'json',
    ]);

    return isset($response['entities'][$entityId]) ? $response['entities'][$entityId] : null;
}

function category_test_definitions()
{
    return [
        'pakaian_adat' => [
            'search' => 'Baju Bodo',
            'table' => 'pakaian_adat',
            'name_column' => 'nama_pakaian',
            'name_max' => 150,
            'required_claims' => [
                ['property' => 'P31', 'ids' => ['Q3172759']],
                ['property' => 'P495', 'ids' => ['Q252']],
            ],
            'country_in_description' => false,
            'category_keywords' => ['pakaian', 'busana', 'blouse', 'costume'],
        ],
        'rumah_adat' => [
            'search' => 'Rumah Gadang',
            'table' => 'rumah_adat',
            'name_column' => 'nama_rumah',
            'name_max' => 150,
            'required_claims' => [
                ['property' => 'P279', 'ids' => ['Q7419654']],
                ['property' => 'P17', 'ids' => ['Q252']],
            ],
            'country_in_description' => false,
            'category_keywords' => ['rumah tradisional', 'traditional homes'],
        ],
        'alat_musik' => [
            'search' => 'Kolintang',
            'table' => 'alat_musik',
            'name_column' => 'nama_alat_musik',
            'name_max' => 150,
            'required_claims' => [
                ['property' => 'P279', 'ids' => ['Q165666']],
            ],
            'country_in_description' => true,
            'category_keywords' => ['xylophone', 'alat musik', 'musical instrument'],
        ],
        'makanan_khas' => [
            'search' => 'Rendang',
            'table' => 'makanan_khas',
            'name_column' => 'nama_makanan',
            'name_max' => 150,
            'required_claims' => [
                ['property' => 'P495', 'ids' => ['Q252']],
            ],
            'country_in_description' => false,
            'category_keywords' => ['hidangan', 'dish', 'makanan'],
        ],
    ];
}

function entity_text($entity)
{
    $values = [];
    foreach (['labels', 'descriptions'] as $field) {
        foreach (['id', 'en'] as $language) {
            if (isset($entity[$field][$language]['value'])) {
                $values[] = $entity[$field][$language]['value'];
            }
        }
    }

    return implode(' ', $values);
}

function category_candidate_is_valid($definition, $entity)
{
    if (!isset($entity['claims']) || !is_array($entity['claims'])) {
        return false;
    }

    foreach ($definition['required_claims'] as $requiredClaim) {
        if (!claim_has_any_entity(
            $entity['claims'],
            [$requiredClaim['property']],
            $requiredClaim['ids']
        )) {
            return false;
        }
    }

    $text = entity_text($entity);
    if ($definition['country_in_description']
        && stripos($text, 'Indonesia') === false
        && !claim_has_any_entity($entity['claims'], ['P17', 'P495'], ['Q252'])) {
        return false;
    }

    foreach ($definition['category_keywords'] as $keyword) {
        if (stripos($text, $keyword) !== false) {
            return true;
        }
    }

    return false;
}

function verify_category_schema($connection, $table, $requiredColumns)
{
    if (!preg_match('/\A[a-z_]+\z/', $table)) {
        throw new RuntimeException('Nama tabel tidak valid pada pemetaan impor.');
    }

    $result = mysqli_query($connection, 'SHOW COLUMNS FROM `' . $table . '`');
    $availableColumns = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $availableColumns[$row['Field']] = true;
    }
    mysqli_free_result($result);

    $missing = array_diff($requiredColumns, array_keys($availableColumns));
    if ($missing) {
        throw new RuntimeException(
            'Impor ' . $table . ' dibatalkan; kolom tidak tersedia: ' . implode(', ', $missing)
        );
    }
}

function find_category_entity($definition)
{
    $candidates = search_wikidata_entities($definition['search']);
    foreach ($candidates as $candidate) {
        if (empty($candidate['id']) || !preg_match('/\AQ[1-9][0-9]*\z/', $candidate['id'])) {
            continue;
        }

        $entity = fetch_wikidata_entity($candidate['id']);
        if ($entity !== null && category_candidate_is_valid($definition, $entity)) {
            return $entity;
        }
    }

    throw new RuntimeException(
        'Wikidata tidak menyediakan kandidat ' . $definition['search'] . ' dengan klaim kategori yang disyaratkan.'
    );
}

function category_source_url($entity)
{
    return 'https://www.wikidata.org/wiki/' . rawurlencode($entity['id']);
}

function import_category_test($connection, $category, $definition, $apply)
{
    verify_category_schema(
        $connection,
        $definition['table'],
        ['id_provinsi', $definition['name_column'], 'deskripsi', 'asal_daerah']
    );

    $entity = find_category_entity($definition);
    $name = first_entity_text($entity, 'labels');
    if ($name === '' || strlen($name) > $definition['name_max']) {
        throw new RuntimeException('Nama sumber kosong atau melebihi panjang kolom yang tersedia.');
    }

    $province = find_matching_province($connection, $entity);
    $description = description_for_province($entity, $province);
    $sourceUrl = category_source_url($entity);

    $check = mysqli_prepare(
        $connection,
        'SELECT id_provinsi FROM `' . $definition['table'] . '`'
        . ' WHERE id_provinsi = ? AND `' . $definition['name_column'] . '` = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($check, 'is', $province['id'], $name);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    $alreadyExists = mysqli_stmt_num_rows($check) > 0;
    mysqli_stmt_close($check);

    $preview = [
        'category' => $category,
        'name' => $name,
        'province' => $province['name'],
        'description' => $description,
        'source' => $sourceUrl,
    ];

    if ($alreadyExists) {
        import_log(
            'skip duplicate category=' . $category . ' province=' . $province['name']
            . ' name=' . $name . ' source=' . $sourceUrl
        );
        return ['status' => 'duplicate', 'preview' => $preview, 'message' => 'Sudah ada; tidak diubah.'];
    }

    if (!$apply) {
        import_log(
            'dry-run category=' . $category . ' province=' . $province['name']
            . ' name=' . $name . ' source=' . $sourceUrl
        );
        return ['status' => 'dry-run', 'preview' => $preview, 'message' => 'Belum disimpan.'];
    }

    mysqli_begin_transaction($connection);
    try {
        $insert = mysqli_prepare(
            $connection,
            'INSERT INTO `' . $definition['table'] . '`'
            . ' (id_provinsi, `' . $definition['name_column'] . '`, deskripsi, asal_daerah)'
            . ' VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $insert,
            'isss',
            $province['id'],
            $name,
            $description,
            $province['name']
        );
        mysqli_stmt_execute($insert);
        $insertedId = mysqli_insert_id($connection);
        mysqli_stmt_close($insert);
        mysqli_commit($connection);
    } catch (Throwable $exception) {
        mysqli_rollback($connection);
        throw $exception;
    }

    $result = [
        'status' => 'inserted',
        'preview' => $preview,
        'message' => 'Tersimpan dengan ID ' . $insertedId . '.',
    ];
    try {
        import_log(
            'inserted category=' . $category . ' id=' . $insertedId
            . ' province=' . $province['name'] . ' name=' . $name
            . ' source=' . $sourceUrl
        );
    } catch (Throwable $exception) {
        $result['message'] .= ' Peringatan log: ' . $exception->getMessage();
    }

    return $result;
}

function run_category_tests($connection, $categories, $definitions, $apply)
{
    $results = [];
    foreach ($categories as $category) {
        if (!isset($definitions[$category])) {
            throw new RuntimeException('Kategori tidak didukung: ' . $category);
        }

        try {
            $results[] = import_category_test(
                $connection,
                $category,
                $definitions[$category],
                $apply
            );
        } catch (Throwable $exception) {
            import_log(
                'failure category=' . $category . ' mode=' . ($apply ? 'apply' : 'dry-run')
                . ' error=' . $exception->getMessage()
            );
            $results[] = [
                'status' => 'failed',
                'category' => $category,
                'message' => $exception->getMessage(),
            ];
        }
    }

    return $results;
}

function dry_run_scan_definitions()
{
    return [
        'pakaian_adat' => [
            'table' => 'pakaian_adat',
            'name_column' => 'nama_pakaian',
            'clause' => '?item wdt:P31/wdt:P279* wd:Q3172759; wdt:P495 wd:Q252.',
            'keywords' => ['pakaian', 'clothing', 'costume', 'dress', 'busana'],
        ],
        'rumah_adat' => [
            'table' => 'rumah_adat',
            'name_column' => 'nama_rumah',
            'clause' => '?item wdt:P279 wd:Q7419654; wdt:P17 wd:Q252.',
            'keywords' => ['rumah', 'house', 'home', 'traditional'],
        ],
        'tarian_daerah' => [
            'table' => 'tarian_daerah',
            'name_column' => 'nama_tarian',
            'clause' => '?item wdt:P279 wd:Q3015654; wdt:P495 wd:Q252.',
            'keywords' => ['tari', 'dance', 'dancing', 'tarian'],
        ],
        'alat_musik' => [
            'table' => 'alat_musik',
            'name_column' => 'nama_alat_musik',
            'clause' => '?item wdt:P279 wd:Q165666; (wdt:P17|wdt:P495) wd:Q252.',
            'keywords' => ['alat musik', 'instrument', 'musical', 'calung', 'xylophone'],
        ],
        'makanan_khas' => [
            'table' => 'makanan_khas',
            'name_column' => 'nama_makanan',
            'clause' => '?item wdt:P31 wd:Q2095; wdt:P495 wd:Q252.',
            'keywords' => ['food', 'dish', 'makanan', 'hidangan', 'masakan', 'cuisine'],
        ],
    ];
}

function wikidata_sparql_request($query)
{
    static $lastRequestAt = 0.0;
    $endpoint = 'https://query.wikidata.org/sparql?query='
        . rawurlencode($query) . '&format=json';
    $userAgent = 'BudayaNusantaraImporter/1.0 (PHP CLI; local project importer)';
    $contact = getenv('BUDAYA_IMPORT_CONTACT');
    if ($contact !== false && trim($contact) !== '') {
        $userAgent .= ' (' . trim($contact) . ')';
    }

    $lastError = '';
    $status = 0;
    for ($attempt = 0; $attempt < 2; $attempt++) {
        $elapsed = microtime(true) - $lastRequestAt;
        if ($lastRequestAt > 0 && $elapsed < 2.0) {
            usleep((int) ((2.0 - $elapsed) * 1000000));
        }

        $handle = curl_init($endpoint);
        if ($handle === false) {
            throw new RuntimeException('Tidak dapat memulai permintaan Wikidata Query Service.');
        }

        $retryAfter = null;
        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 35,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT => $userAgent,
            CURLOPT_HTTPHEADER => [
                'Accept: application/sparql-results+json, application/json',
            ],
            CURLOPT_HEADERFUNCTION => static function ($handle, $headerLine) use (&$retryAfter) {
                if (stripos($headerLine, 'Retry-After:') === 0) {
                    $retryAfter = trim(substr($headerLine, strlen('Retry-After:')));
                }
                return strlen($headerLine);
            },
        ]);
        $body = curl_exec($handle);
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $lastError = curl_error($handle);
        curl_close($handle);
        $lastRequestAt = microtime(true);

        if ($body !== false && $status >= 200 && $status < 300) {
            $payload = json_decode($body, true);
            if (!is_array($payload) || !isset($payload['results']['bindings'])) {
                throw new RuntimeException('Respons Wikidata Query Service bukan hasil SPARQL JSON.');
            }
            return $payload['results']['bindings'];
        }

        if ($attempt === 0 && in_array($status, [429, 502, 503, 504], true)) {
            $retryDelay = 3;
            if ($retryAfter !== null && ctype_digit($retryAfter)) {
                $retryDelay = (int) $retryAfter;
            } elseif ($retryAfter !== null) {
                $retryAt = strtotime($retryAfter);
                if ($retryAt !== false) {
                    $retryDelay = max(1, $retryAt - time());
                }
            }
            if ($retryDelay > 120) {
                throw new RuntimeException(
                    'Wikidata meminta jeda Retry-After ' . $retryDelay
                    . ' detik; permintaan dihentikan dan dapat dilanjutkan nanti.'
                );
            }
            sleep(max(1, $retryDelay));
        }
    }

    throw new RuntimeException(
        'Permintaan Wikidata Query Service gagal (HTTP ' . $status . '): '
        . ($lastError ?: 'respons tidak valid')
    );
}

function dry_run_scan_report_path()
{
    $path = getenv('BUDAYA_SCAN_REPORT');
    if ($path === false || trim($path) === '') {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'budaya-nusantara-scan-38.json';
    }

    return $path;
}

function save_dry_run_scan_checkpoint($path, $scan)
{
    $encoded = json_encode(
        $scan,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
    );
    if ($encoded === false) {
        throw new RuntimeException('Checkpoint pemindaian tidak dapat dikodekan sebagai JSON.');
    }

    $directory = dirname($path);
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder checkpoint pemindaian tidak dapat dibuat: ' . $directory);
    }
    if (file_put_contents($path, $encoded . PHP_EOL, LOCK_EX) === false) {
        throw new RuntimeException('Checkpoint pemindaian tidak dapat ditulis: ' . $path);
    }
}

function load_dry_run_scan_checkpoint($path, $provinceRows)
{
    $provinceSnapshot = [];
    foreach ($provinceRows as $province) {
        $provinceSnapshot[] = ['id' => $province['id'], 'name' => $province['name']];
    }

    if (!is_file($path)) {
        return [
            'version' => 1,
            'created_at' => gmdate('c'),
            'updated_at' => gmdate('c'),
            'provinces' => $provinceSnapshot,
            'queries' => [],
        ];
    }

    $contents = file_get_contents($path);
    $scan = $contents === false ? null : json_decode($contents, true);
    if (!is_array($scan)
        || !isset($scan['version'], $scan['provinces'], $scan['queries'])
        || $scan['version'] !== 1
        || $scan['provinces'] !== $provinceSnapshot
        || !is_array($scan['queries'])) {
        throw new RuntimeException(
            'Checkpoint pemindaian tidak valid atau daftar provinsi berubah: ' . $path
        );
    }

    return $scan;
}

function scan_wikidata_province_ids($provinceRows)
{
    $labelMap = [];
    $values = [];
    foreach ($provinceRows as $province) {
        foreach (source_province_aliases($province['name']) as $alias) {
            $normalized = normalize_import_text($alias);
            if (!isset($labelMap[$normalized])) {
                $labelMap[$normalized] = [];
            }
            $labelMap[$normalized][$province['id']] = $province['id'];
            foreach (['id', 'en'] as $language) {
                $encodedLabel = json_encode($alias, JSON_UNESCAPED_UNICODE);
                if ($encodedLabel === false) {
                    throw new RuntimeException('Alias provinsi tidak dapat dikodekan untuk SPARQL.');
                }
                $values[$encodedLabel . '@' . $language] = $encodedLabel . '@' . $language;
            }
        }
    }

    $query = 'SELECT DISTINCT ?province ?provinceLabel WHERE { VALUES ?provinceLabel { '
        . implode(' ', array_values($values))
        . ' } ?province rdfs:label ?provinceLabel; wdt:P31 wd:Q5098; wdt:P17 wd:Q252. }';
    $bindings = wikidata_sparql_request($query);
    $provinceIds = [];
    foreach ($bindings as $binding) {
        if (empty($binding['province']['value']) || empty($binding['provinceLabel']['value'])) {
            continue;
        }
        $normalized = normalize_import_text($binding['provinceLabel']['value']);
        $databaseIds = isset($labelMap[$normalized]) ? array_values($labelMap[$normalized]) : [];
        if (count($databaseIds) !== 1) {
            continue;
        }

        $provinceId = $databaseIds[0];
        $entityId = basename(parse_url($binding['province']['value'], PHP_URL_PATH));
        if (!preg_match('/\AQ[1-9][0-9]*\z/', $entityId)) {
            continue;
        }
        if (!isset($provinceIds[$provinceId])) {
            $provinceIds[$provinceId] = [];
        }
        $provinceIds[$provinceId][$entityId] = $entityId;
    }

    $resolved = [];
    $errors = [];
    foreach ($provinceRows as $province) {
        $entityIds = isset($provinceIds[$province['id']])
            ? array_values($provinceIds[$province['id']])
            : [];
        if (count($entityIds) !== 1) {
            $errors[$province['id']] = count($entityIds) === 0
                ? 'Item provinsi Wikidata tidak ditemukan dari label/kelas yang tervalidasi.'
                : 'Label provinsi mengarah ke lebih dari satu item Wikidata.';
            continue;
        }
        $resolved[$province['id']] = $entityIds[0];
    }

    return ['ids' => $resolved, 'errors' => $errors];
}

function scan_wikidata_province_category($definition, $wikidataProvinceId)
{
    $query = 'SELECT DISTINCT ?item ?itemLabel ?itemDescription WHERE { '
        . $definition['clause']
        . ' ?item (wdt:P276|wdt:P131) ?place.'
        . ' ?place wdt:P131* wd:' . $wikidataProvinceId . '.'
        . ' SERVICE wikibase:label { bd:serviceParam wikibase:language "id,en". }'
        . ' } LIMIT 500';

    return wikidata_sparql_request($query);
}

function scan_wikidata_province_heritage($wikidataProvinceId)
{
    $query = 'SELECT DISTINCT ?item ?itemLabel ?itemDescription ?designationLabel ?image WHERE {'
        . ' ?item wdt:P1435 ?designation; (wdt:P276|wdt:P131) ?place.'
        . ' ?place wdt:P131* wd:' . $wikidataProvinceId . '.'
        . ' OPTIONAL { ?item wdt:P18 ?image. }'
        . ' SERVICE wikibase:label { bd:serviceParam wikibase:language "id,en". }'
        . ' } LIMIT 200';

    return wikidata_sparql_request($query);
}

function scan_candidate_has_category_keyword($candidate, $keywords)
{
    $text = strtolower(
        (isset($candidate['name']) ? $candidate['name'] : '')
        . ' ' . (isset($candidate['description']) ? $candidate['description'] : '')
    );
    foreach ($keywords as $keyword) {
        if (stripos($text, $keyword) !== false) {
            return true;
        }
    }

    return false;
}

function add_scan_cell_candidate(&$cell, $status, $candidate)
{
    $cell['candidates'][$status][] = $candidate;
}

function scan_candidate_from_binding($binding)
{
    $entityUrl = isset($binding['item']['value']) ? $binding['item']['value'] : '';
    $entityId = basename(parse_url($entityUrl, PHP_URL_PATH));
    if (!preg_match('/\AQ[1-9][0-9]*\z/', $entityId)) {
        return null;
    }

    return [
        'id' => $entityId,
        'name' => isset($binding['itemLabel']['value'])
            ? trim($binding['itemLabel']['value'])
            : '',
        'description' => isset($binding['itemDescription']['value'])
            ? trim($binding['itemDescription']['value'])
            : '',
        'source' => 'https://www.wikidata.org/wiki/' . rawurlencode($entityId),
    ];
}

function build_dry_run_scan_report($connection, $provinceRows, $scan)
{
    $definitions = dry_run_scan_definitions();
    $report = [
        'generated_at' => gmdate('c'),
        'source' => 'Wikidata Query Service, structured claims only',
        'source_scope_note' => 'No structured match is not proof that no cultural data exists.',
        'official_heritage_registry' => 'Unavailable during this scan; national cagar status needs verification.',
        'provinces' => [],
        'categories' => [],
        'scan_errors' => [],
    ];
    $provinceById = [];
    foreach ($provinceRows as $province) {
        $provinceById[$province['id']] = $province;
        $report['provinces'][$province['id']] = [
            'id' => $province['id'],
            'name' => $province['name'],
            'categories' => [],
        ];
        foreach (array_merge(array_keys($definitions), ['cagar_budaya', 'foto_cagar_budaya']) as $category) {
            $report['provinces'][$province['id']]['categories'][$category] = [
                'found' => 0,
                'ambiguous' => 0,
                'needs_verification' => 0,
                'not_found' => 0,
                'scan_status' => 'complete',
                'candidates' => [
                    'found' => [],
                    'ambiguous' => [],
                    'needs_verification' => [],
                ],
            ];
        }
    }

    $cultureEntities = [];
    $heritageEntities = [];
    $categoryComplete = [];
    foreach ($definitions as $category => $definition) {
        $categoryComplete[$category] = true;
    }

    foreach ($scan['queries'] as $query) {
        if (empty($query['ok'])) {
            $provinceId = isset($query['province_id']) ? (int) $query['province_id'] : 0;
            $category = isset($query['category']) ? $query['category'] : '';
            $report['scan_errors'][] = [
                'kind' => isset($query['kind']) ? $query['kind'] : 'unknown',
                'category' => $category,
                'province_id' => $provinceId,
                'province' => isset($provinceById[$provinceId])
                    ? $provinceById[$provinceId]['name']
                    : '',
                'message' => isset($query['error']) ? $query['error'] : 'Kueri belum selesai.',
            ];
            if (isset($categoryComplete[$category])) {
                $categoryComplete[$category] = false;
                if (isset($provinceById[$provinceId])) {
                    $report['provinces'][$provinceId]['categories'][$category]['scan_status']
                        = 'needs_verification';
                }
            }
            if (isset($query['kind']) && $query['kind'] === 'heritage'
                && isset($provinceById[$provinceId])) {
                $report['provinces'][$provinceId]['categories']['cagar_budaya']['scan_status']
                    = 'needs_verification';
                $report['provinces'][$provinceId]['categories']['foto_cagar_budaya']['scan_status']
                    = 'needs_verification';
            }
            continue;
        }

        $provinceId = isset($query['province_id']) ? (int) $query['province_id'] : 0;
        if (!isset($provinceById[$provinceId])) {
            continue;
        }
        foreach ($query['rows'] as $binding) {
            $candidate = scan_candidate_from_binding($binding);
            if ($candidate === null || $candidate['name'] === '') {
                continue;
            }

            if ($query['kind'] === 'culture') {
                $category = $query['category'];
                if (!isset($cultureEntities[$category][$candidate['id']])) {
                    $cultureEntities[$category][$candidate['id']] = $candidate;
                    $cultureEntities[$category][$candidate['id']]['provinces'] = [];
                }
                $cultureEntities[$category][$candidate['id']]['provinces'][$provinceId] = $provinceId;
                if (!empty($query['truncated'])) {
                    $report['provinces'][$provinceId]['categories'][$category]['scan_status']
                        = 'needs_verification';
                }
            } elseif ($query['kind'] === 'heritage') {
                if (!isset($heritageEntities[$candidate['id']])) {
                    $heritageEntities[$candidate['id']] = $candidate;
                    $heritageEntities[$candidate['id']]['provinces'] = [];
                    $heritageEntities[$candidate['id']]['designations'] = [];
                    $heritageEntities[$candidate['id']]['images'] = [];
                }
                $heritageEntities[$candidate['id']]['provinces'][$provinceId] = $provinceId;
                if (!empty($binding['designationLabel']['value'])) {
                    $designation = trim($binding['designationLabel']['value']);
                    $heritageEntities[$candidate['id']]['designations'][$designation] = $designation;
                }
                if (!empty($binding['image']['value'])) {
                    $image = trim($binding['image']['value']);
                    $heritageEntities[$candidate['id']]['images'][$image] = $image;
                }
                if (!empty($query['truncated'])) {
                    $report['provinces'][$provinceId]['categories']['cagar_budaya']['scan_status']
                        = 'needs_verification';
                    $report['provinces'][$provinceId]['categories']['foto_cagar_budaya']['scan_status']
                        = 'needs_verification';
                }
            }
        }
    }

    foreach ($definitions as $category => $definition) {
        foreach ($cultureEntities[$category] ?? [] as $candidate) {
            $provinceIds = array_values($candidate['provinces']);
            if (count($provinceIds) > 1) {
                $status = 'ambiguous';
            } elseif (!$categoryComplete[$category]
                || !scan_candidate_has_category_keyword($candidate, $definition['keywords'])) {
                $status = 'needs_verification';
            } else {
                $status = 'found';
            }
            $candidate['matched_provinces'] = [];
            foreach ($provinceIds as $provinceId) {
                $candidate['matched_provinces'][] = $provinceById[$provinceId]['name'];
                $cell = &$report['provinces'][$provinceId]['categories'][$category];
                $cell[$status]++;
                add_scan_cell_candidate($cell, $status, $candidate);
                unset($cell);
            }
        }

        foreach ($provinceRows as $province) {
            $cell = &$report['provinces'][$province['id']]['categories'][$category];
            if ($cell['scan_status'] === 'complete'
                && $cell['found'] === 0
                && $cell['ambiguous'] === 0
                && $cell['needs_verification'] === 0) {
                $cell['not_found'] = 1;
            } elseif ($cell['scan_status'] !== 'complete') {
                $cell['needs_verification']++;
            }
            unset($cell);
        }
    }

    foreach ($heritageEntities as $candidate) {
        $provinceIds = array_values($candidate['provinces']);
        $status = count($provinceIds) > 1 ? 'ambiguous' : 'needs_verification';
        $candidate['designation_claims'] = array_values($candidate['designations']);
        $candidate['image_claims'] = array_values($candidate['images']);
        $candidate['national_status_verified'] = false;
        $candidate['verification_note']
            = 'P1435 Wikidata claim only; national register confirmation is unavailable.';
        $candidate['matched_provinces'] = [];
        foreach ($provinceIds as $provinceId) {
            $candidate['matched_provinces'][] = $provinceById[$provinceId]['name'];
        }
        foreach ($provinceIds as $provinceId) {
            $cell = &$report['provinces'][$provinceId]['categories']['cagar_budaya'];
            $cell[$status]++;
            add_scan_cell_candidate($cell, $status, $candidate);
            unset($cell);

            $photoCell = &$report['provinces'][$provinceId]['categories']['foto_cagar_budaya'];
            if (count($provinceIds) > 1) {
                $photoCell['ambiguous']++;
                add_scan_cell_candidate($photoCell, 'ambiguous', $candidate);
            } elseif (!empty($candidate['images'])) {
                $photoCell['needs_verification']++;
                add_scan_cell_candidate($photoCell, 'needs_verification', $candidate);
            } else {
                $photoCell['not_found']++;
            }
            unset($photoCell);
        }
    }

    foreach ($provinceRows as $province) {
        $provinceId = $province['id'];
        $heritageCell = &$report['provinces'][$provinceId]['categories']['cagar_budaya'];
        if ($heritageCell['scan_status'] === 'complete'
            && $heritageCell['found'] === 0
            && $heritageCell['ambiguous'] === 0
            && $heritageCell['needs_verification'] === 0) {
            $heritageCell['scan_status'] = 'needs_verification';
            $heritageCell['verification_note']
                = 'Tidak ada kandidat terstruktur di Wikidata; registri nasional belum dapat diverifikasi.';
        }
        unset($heritageCell);

        $photoCell = &$report['provinces'][$provinceId]['categories']['foto_cagar_budaya'];
        if ($photoCell['scan_status'] === 'complete'
            && $photoCell['found'] === 0
            && $photoCell['ambiguous'] === 0
            && $photoCell['needs_verification'] === 0) {
            $photoCell['scan_status'] = 'needs_verification';
            $photoCell['verification_note']
                = 'Foto Commons belum dipindai tanpa objek cagar yang tervalidasi.';
        }
        unset($photoCell);
    }

    $verifiedPhoto = heritage_test_definition();
    $photoStatement = mysqli_prepare(
        $connection,
        'SELECT c.provinsi, c.nama_cagar_budaya, f.nama_file, f.sumber_foto, f.fotografer, f.lisensi'
        . ' FROM cagar_budaya AS c INNER JOIN foto_cagar_budaya AS f'
        . ' ON f.cagar_budaya_id = c.id WHERE f.sumber_foto = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($photoStatement, 's', $verifiedPhoto['commons_description_url']);
    mysqli_stmt_execute($photoStatement);
    mysqli_stmt_bind_result(
        $photoStatement,
        $storedProvince,
        $storedHeritageName,
        $storedFileName,
        $storedPhotoSource,
        $storedPhotographer,
        $storedLicense
    );
    $photoFound = mysqli_stmt_fetch($photoStatement);
    mysqli_stmt_close($photoStatement);
    if ($photoFound
        && resolve_local_heritage_photo($storedFileName) !== null
        && trim($storedPhotoSource) !== ''
        && trim($storedPhotographer) !== ''
        && trim($storedLicense) !== '') {
        foreach ($provinceRows as $province) {
            if (normalize_import_text($province['name']) !== normalize_import_text($storedProvince)) {
                continue;
            }
            $cell = &$report['provinces'][$province['id']]['categories']['foto_cagar_budaya'];
            foreach ($cell['candidates']['needs_verification'] as $index => $candidate) {
                if (isset($candidate['name']) && stripos($candidate['name'], 'Borobudur') !== false) {
                    unset($cell['candidates']['needs_verification'][$index]);
                    $cell['needs_verification']--;
                }
            }
            $cell['candidates']['needs_verification'] = array_values(
                $cell['candidates']['needs_verification']
            );
            $cell['found']++;
            add_scan_cell_candidate($cell, 'found', [
                'name' => $storedHeritageName,
                'source' => $storedPhotoSource,
                'photographer' => $storedPhotographer,
                'license' => $storedLicense,
                'local_path' => $storedFileName,
                'verification_note' => 'Commons metadata, lisensi, dan file lokal telah diverifikasi.',
            ]);
            unset($cell);
            break;
        }
    }

    foreach (array_merge(array_keys($definitions), ['cagar_budaya', 'foto_cagar_budaya']) as $category) {
        $report['categories'][$category] = [
            'found' => 0,
            'ambiguous' => 0,
            'needs_verification' => 0,
            'not_found_provinces' => 0,
        ];
        foreach ($provinceRows as $province) {
            $cell = $report['provinces'][$province['id']]['categories'][$category];
            $report['categories'][$category]['found'] += $cell['found'];
            $report['categories'][$category]['ambiguous'] += $cell['ambiguous'];
            $report['categories'][$category]['needs_verification'] += $cell['needs_verification'];
            $report['categories'][$category]['not_found_provinces'] += $cell['not_found'];
        }
    }

    $report['query_error_count'] = count($report['scan_errors']);
    $report['query_checkpoint'] = dry_run_scan_report_path();
    return $report;
}

function run_all_provinces_dry_run($connection)
{
    $provinceRows = get_province_rows($connection);
    $definitions = dry_run_scan_definitions();
    foreach ($definitions as $definition) {
        verify_category_schema(
            $connection,
            $definition['table'],
            ['id_provinsi', $definition['name_column'], 'deskripsi', 'asal_daerah']
        );
    }
    verify_heritage_schema($connection);

    $reportPath = dry_run_scan_report_path();
    $scan = load_dry_run_scan_checkpoint($reportPath, $provinceRows);
    if (!isset($scan['province_wikidata_ids'], $scan['province_mapping_errors'])) {
        $mapping = scan_wikidata_province_ids($provinceRows);
        $scan['province_wikidata_ids'] = $mapping['ids'];
        $scan['province_mapping_errors'] = $mapping['errors'];
        $scan['updated_at'] = gmdate('c');
        save_dry_run_scan_checkpoint($reportPath, $scan);
    }

    foreach ($provinceRows as $province) {
        $provinceId = $province['id'];
        $wikidataProvinceId = isset($scan['province_wikidata_ids'][$provinceId])
            ? $scan['province_wikidata_ids'][$provinceId]
            : null;
        foreach ($definitions as $category => $definition) {
            $key = 'culture:' . $category . ':' . $provinceId;
            if (isset($scan['queries'][$key]['ok']) && $scan['queries'][$key]['ok'] === true) {
                continue;
            }
            if ($wikidataProvinceId === null) {
                $scan['queries'][$key] = [
                    'kind' => 'culture',
                    'category' => $category,
                    'province_id' => $provinceId,
                    'ok' => false,
                    'error' => isset($scan['province_mapping_errors'][$provinceId])
                        ? $scan['province_mapping_errors'][$provinceId]
                        : 'Item provinsi Wikidata tidak tersedia.',
                ];
            } else {
                try {
                    $rows = scan_wikidata_province_category($definition, $wikidataProvinceId);
                    $scan['queries'][$key] = [
                        'kind' => 'culture',
                        'category' => $category,
                        'province_id' => $provinceId,
                        'ok' => true,
                        'truncated' => count($rows) >= 500,
                        'rows' => $rows,
                        'completed_at' => gmdate('c'),
                    ];
                } catch (Throwable $exception) {
                    $scan['queries'][$key] = [
                        'kind' => 'culture',
                        'category' => $category,
                        'province_id' => $provinceId,
                        'ok' => false,
                        'error' => $exception->getMessage(),
                        'failed_at' => gmdate('c'),
                    ];
                    import_log(
                        'scan failure category=' . $category . ' province=' . $province['name']
                        . ' error=' . $exception->getMessage()
                    );
                }
            }
            $scan['updated_at'] = gmdate('c');
            save_dry_run_scan_checkpoint($reportPath, $scan);
        }

        $key = 'heritage:' . $provinceId;
        if (!isset($scan['queries'][$key]['ok']) || $scan['queries'][$key]['ok'] !== true) {
            if ($wikidataProvinceId === null) {
                $scan['queries'][$key] = [
                    'kind' => 'heritage',
                    'category' => 'cagar_budaya',
                    'province_id' => $provinceId,
                    'ok' => false,
                    'error' => isset($scan['province_mapping_errors'][$provinceId])
                        ? $scan['province_mapping_errors'][$provinceId]
                        : 'Item provinsi Wikidata tidak tersedia.',
                ];
            } else {
                try {
                    $rows = scan_wikidata_province_heritage($wikidataProvinceId);
                    $scan['queries'][$key] = [
                        'kind' => 'heritage',
                        'category' => 'cagar_budaya',
                        'province_id' => $provinceId,
                        'ok' => true,
                        'truncated' => count($rows) >= 200,
                        'rows' => $rows,
                        'completed_at' => gmdate('c'),
                    ];
                } catch (Throwable $exception) {
                    $scan['queries'][$key] = [
                        'kind' => 'heritage',
                        'category' => 'cagar_budaya',
                        'province_id' => $provinceId,
                        'ok' => false,
                        'error' => $exception->getMessage(),
                        'failed_at' => gmdate('c'),
                    ];
                    import_log(
                        'scan failure category=cagar_budaya province=' . $province['name']
                        . ' error=' . $exception->getMessage()
                    );
                }
            }
            $scan['updated_at'] = gmdate('c');
            save_dry_run_scan_checkpoint($reportPath, $scan);
        }
    }

    $report = build_dry_run_scan_report($connection, $provinceRows, $scan);
    $report['province_mapping_errors'] = $scan['province_mapping_errors'];
    $report['query_checkpoint'] = $reportPath;
    $report['updated_at'] = isset($scan['updated_at']) ? $scan['updated_at'] : gmdate('c');
    return $report;
}

function print_all_provinces_dry_run($report)
{
    echo "DRY-RUN 38 provinsi; tidak ada INSERT/UPDATE.\n";
    echo "Sumber budaya: Wikidata Query Service, klaim terstruktur.\n";
    echo "Status cagar nasional belum dikonfirmasi; klaim Wikidata perlu verifikasi registri resmi.\n";
    echo "Foto P18 yang belum dicek metadata/lisensinya berstatus perlu verifikasi.\n";
    echo 'Kesalahan kueri: ' . $report['query_error_count'] . PHP_EOL;
    echo PHP_EOL . "RINGKASAN KATEGORI\n";
    foreach ($report['categories'] as $category => $counts) {
        echo $category
            . ' found=' . $counts['found']
            . ' ambiguous=' . $counts['ambiguous']
            . ' perlu_verifikasi=' . $counts['needs_verification']
            . ' provinsi_tanpa_kandidat=' . $counts['not_found_provinces']
            . PHP_EOL;
    }

    echo PHP_EOL . "MATRIKS PROVINSI (found/ambigu/perlu_verifikasi/tidak_ditemukan)\n";
    foreach ($report['provinces'] as $province) {
        echo $province['name'];
        foreach ($province['categories'] as $category => $counts) {
            echo ' | ' . $category . '='
                . $counts['found'] . '/'
                . $counts['ambiguous'] . '/'
                . $counts['needs_verification'] . '/'
                . $counts['not_found'];
            if ($counts['scan_status'] !== 'complete') {
                echo ' [' . $counts['scan_status'] . ']';
            }
        }
        echo PHP_EOL;
    }

    echo PHP_EOL . "KANDIDAT\n";
    foreach ($report['provinces'] as $province) {
        foreach ($province['categories'] as $category => $cell) {
            foreach (['found', 'ambiguous', 'needs_verification'] as $status) {
                foreach ($cell['candidates'][$status] as $candidate) {
                    echo strtoupper($status) . ' | ' . $province['name'] . ' | ' . $category
                        . ' | ' . (isset($candidate['name']) ? $candidate['name'] : '')
                        . ' | ' . (isset($candidate['source']) ? $candidate['source'] : '');
                    if (!empty($candidate['matched_provinces'])) {
                        echo ' | cocok=' . implode(', ', $candidate['matched_provinces']);
                    }
                    if (!empty($candidate['designation_claims'])) {
                        echo ' | penetapan=' . implode(', ', $candidate['designation_claims']);
                    }
                    if (!empty($candidate['image_claims'])) {
                        echo ' | klaim_foto=' . implode(', ', $candidate['image_claims']);
                    }
                    echo PHP_EOL;
                }
            }
            if (!empty($cell['verification_note'])) {
                echo 'CATATAN | ' . $province['name'] . ' | ' . $category
                    . ' | ' . $cell['verification_note'] . PHP_EOL;
            }
        }
    }

    foreach ($report['scan_errors'] as $error) {
        echo 'ERROR | ' . $error['province'] . ' | ' . $error['category']
            . ' | ' . $error['message'] . PHP_EOL;
    }
    echo 'Checkpoint JSON: ' . $report['query_checkpoint'] . PHP_EOL;
}

function heritage_test_definition()
{
    return [
        'name' => 'Borobudur Temple Compounds',
        'source_province' => 'Central Java',
        'category' => 'Kawasan',
        'description' => 'Kompleks candi Buddha yang dibangun pada abad ke-8 dan ke-9 di Kedu Valley, Jawa Tengah.',
        'history' => 'Dibangun pada abad ke-8 dan ke-9 pada masa Dinasti Syailendra.',
        'importance' => 'Tercatat pada Daftar Warisan Dunia UNESCO sebagai properti nomor 592.',
        'year' => null,
        'register_number' => null,
        'status' => 'Warisan Dunia UNESCO; status nasional belum diverifikasi',
        'source_url' => 'https://whc.unesco.org/en/list/592/',
        'commons_filename' => 'Borobudur-Nothwest-view.jpg',
        'commons_description_url' => 'https://commons.wikimedia.org/wiki/File:Borobudur-Nothwest-view.jpg',
    ];
}

function verify_heritage_schema($connection)
{
    verify_category_schema(
        $connection,
        'cagar_budaya',
        [
            'id',
            'nama_cagar_budaya',
            'provinsi',
            'kabupaten_kota',
            'kecamatan',
            'alamat',
            'kategori',
            'deskripsi',
            'sejarah',
            'nilai_penting',
            'tahun_penetapan',
            'nomor_register',
            'status_penetapan',
            'sumber_informasi',
        ]
    );
    verify_category_schema(
        $connection,
        'foto_cagar_budaya',
        [
            'id',
            'cagar_budaya_id',
            'nama_file',
            'keterangan',
            'sumber_foto',
            'fotografer',
            'lisensi',
        ]
    );

    $result = mysqli_query(
        $connection,
        "SELECT COUNT(*) AS relation_count FROM information_schema.KEY_COLUMN_USAGE"
        . " WHERE TABLE_SCHEMA = DATABASE()"
        . " AND TABLE_NAME = 'foto_cagar_budaya'"
        . " AND COLUMN_NAME = 'cagar_budaya_id'"
        . " AND REFERENCED_TABLE_NAME = 'cagar_budaya'"
        . " AND REFERENCED_COLUMN_NAME = 'id'"
    );
    $row = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    if ((int) $row['relation_count'] !== 1) {
        throw new RuntimeException(
            'Relasi foto_cagar_budaya.cagar_budaya_id ke cagar_budaya.id tidak tersedia.'
        );
    }
}

function find_province_by_source_label($connection, $sourceLabel)
{
    $matches = [];
    foreach (get_province_rows($connection) as $province) {
        foreach (source_province_aliases($province['name']) as $alias) {
            if (normalize_import_text($alias) === normalize_import_text($sourceLabel)) {
                $matches[$province['id']] = $province;
            }
        }
    }

    if (count($matches) !== 1) {
        throw new RuntimeException(
            'Provinsi sumber tidak dapat dipetakan secara tunggal ke tabel provinsi.'
        );
    }

    return array_values($matches)[0];
}

function commons_api_request($parameters)
{
    static $lastRequestAt = 0.0;
    $elapsed = microtime(true) - $lastRequestAt;
    if ($lastRequestAt > 0 && $elapsed < 2.0) {
        usleep((int) ((2.0 - $elapsed) * 1000000));
    }

    $url = 'https://commons.wikimedia.org/w/api.php?'
        . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    $handle = curl_init($url);
    if ($handle === false) {
        throw new RuntimeException('Tidak dapat memulai permintaan Wikimedia Commons.');
    }

    $userAgent = 'BudayaNusantaraImporter/1.0 (PHP CLI; local project importer)';
    $contact = getenv('BUDAYA_IMPORT_CONTACT');
    if ($contact !== false && trim($contact) !== '') {
        $userAgent .= ' (' . trim($contact) . ')';
    }

    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_USERAGENT => $userAgent,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $body = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $lastError = curl_error($handle);
    curl_close($handle);
    $lastRequestAt = microtime(true);

    if ($body === false || $status < 200 || $status >= 300) {
        throw new RuntimeException(
            'Permintaan Wikimedia Commons gagal (HTTP ' . $status . '): '
            . ($lastError ?: 'respons tidak valid')
        );
    }

    $payload = json_decode($body, true);
    if (!is_array($payload) || isset($payload['error'])) {
        throw new RuntimeException('Respons Wikimedia Commons bukan JSON yang valid.');
    }

    return $payload;
}

function get_verified_commons_photo($definition)
{
    $response = commons_api_request([
        'action' => 'query',
        'titles' => 'File:' . $definition['commons_filename'],
        'prop' => 'imageinfo',
        'iiprop' => 'url|extmetadata',
        'format' => 'json',
    ]);
    $pages = isset($response['query']['pages']) ? $response['query']['pages'] : [];
    $page = $pages ? reset($pages) : null;
    if (!is_array($page)
        || !isset($page['title'])
        || $page['title'] !== 'File:' . $definition['commons_filename']
        || empty($page['imageinfo'][0]['url'])
        || empty($page['imageinfo'][0]['extmetadata'])) {
        throw new RuntimeException('Berkas foto tidak ditemukan atau metadata Commons tidak lengkap.');
    }

    $image = $page['imageinfo'][0];
    $metadata = $image['extmetadata'];
    $licenseCode = isset($metadata['License']['value'])
        ? strtolower(trim($metadata['License']['value']))
        : '';
    $licenseName = isset($metadata['LicenseShortName']['value'])
        ? trim(strip_tags($metadata['LicenseShortName']['value']))
        : '';
    if ($licenseCode !== 'pd' || strcasecmp($licenseName, 'Public domain') !== 0) {
        throw new RuntimeException('Lisensi foto tidak termasuk lisensi yang diizinkan untuk uji ini.');
    }

    $description = isset($metadata['ImageDescription']['value'])
        ? trim(html_entity_decode(
            strip_tags($metadata['ImageDescription']['value']),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ))
        : '';
    $objectName = isset($metadata['ObjectName']['value'])
        ? trim(strip_tags($metadata['ObjectName']['value']))
        : '';
    if (!text_contains_phrase($definition['name'] . ' ' . $objectName . ' ' . $description, 'Borobudur')) {
        throw new RuntimeException('Deskripsi berkas Commons tidak membuktikan foto sesuai dengan objek.');
    }

    $artist = isset($metadata['Artist']['value'])
        ? trim(html_entity_decode(
            strip_tags($metadata['Artist']['value']),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ))
        : '';
    if ($artist === '') {
        throw new RuntimeException('Nama fotografer/pengunggah tidak tersedia pada metadata Commons.');
    }

    $photoUrl = $image['url'];
    $photoUrlParts = parse_url($photoUrl);
    if (!is_array($photoUrlParts)
        || !isset($photoUrlParts['scheme'], $photoUrlParts['host'], $photoUrlParts['path'])
        || strtolower($photoUrlParts['scheme']) !== 'https'
        || strtolower($photoUrlParts['host']) !== 'upload.wikimedia.org'
        || !preg_match('/\.jpe?g\z/i', $photoUrlParts['path'])) {
        throw new RuntimeException('URL foto Commons bukan URL HTTPS berkas JPEG yang diharapkan.');
    }

    return [
        'url' => $photoUrl,
        'description' => $description,
        'artist' => $artist,
        'license' => $licenseName,
        'source' => $definition['commons_description_url'],
    ];
}

function download_verified_commons_photo($photo)
{
    $handle = curl_init($photo['url']);
    if ($handle === false) {
        throw new RuntimeException('Tidak dapat memulai unduhan foto Wikimedia Commons.');
    }

    $userAgent = 'BudayaNusantaraImporter/1.0 (PHP CLI; local project importer)';
    $contact = getenv('BUDAYA_IMPORT_CONTACT');
    if ($contact !== false && trim($contact) !== '') {
        $userAgent .= ' (' . trim($contact) . ')';
    }
    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_MAXFILESIZE => 15728640,
        CURLOPT_USERAGENT => $userAgent,
        CURLOPT_HTTPHEADER => ['Accept: image/jpeg'],
    ]);
    $body = curl_exec($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $contentType = strtolower((string) curl_getinfo($handle, CURLINFO_CONTENT_TYPE));
    $lastError = curl_error($handle);
    curl_close($handle);

    if ($body === false || $status !== 200) {
        throw new RuntimeException(
            'Unduhan foto Commons gagal (HTTP ' . $status . '): '
            . ($lastError ?: 'respons tidak valid')
        );
    }
    if (strlen($body) > 15728640
        || strpos($contentType, 'image/jpeg') !== 0
        || getimagesizefromstring($body) === false) {
        throw new RuntimeException('Berkas yang diunduh bukan JPEG valid atau melebihi batas ukuran.');
    }

    return $body;
}

function find_existing_heritage_id($connection, $name, $provinceName)
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT id FROM cagar_budaya WHERE nama_cagar_budaya = ? AND provinsi = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($statement, 'ss', $name, $provinceName);
    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $heritageId);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    return $found ? (int) $heritageId : null;
}

function find_existing_heritage_photo($connection, $heritageId, $source)
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT id, nama_file FROM foto_cagar_budaya'
        . ' WHERE cagar_budaya_id = ? AND sumber_foto = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($statement, 'is', $heritageId, $source);
    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $photoId, $fileName);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    return $found
        ? ['id' => (int) $photoId, 'file_name' => $fileName]
        : null;
}

function resolve_local_heritage_photo($storedName)
{
    $storedName = trim(str_replace('\\', '/', (string) $storedName));
    if (!preg_match(
        '/\Aassets\/images\/cagar-budaya\/[A-Za-z0-9][A-Za-z0-9._\/ -]*\.jpe?g\z/i',
        $storedName
    )) {
        return null;
    }

    $projectRoot = dirname(__DIR__);
    $imagesRoot = realpath($projectRoot . DIRECTORY_SEPARATOR . 'assets'
        . DIRECTORY_SEPARATOR . 'images');
    $photoPath = realpath($projectRoot . DIRECTORY_SEPARATOR
        . str_replace('/', DIRECTORY_SEPARATOR, $storedName));
    if ($imagesRoot === false || $photoPath === false || !is_file($photoPath)) {
        return null;
    }

    $imagesPrefix = $imagesRoot . DIRECTORY_SEPARATOR;
    return strncmp($photoPath, $imagesPrefix, strlen($imagesPrefix)) === 0
        ? $photoPath
        : null;
}

function stage_heritage_photo($imageBytes)
{
    $projectRoot = dirname(__DIR__);
    $imagesDirectory = $projectRoot . DIRECTORY_SEPARATOR . 'assets'
        . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'cagar-budaya';
    if (!is_dir($imagesDirectory)
        && !mkdir($imagesDirectory, 0755, true)
        && !is_dir($imagesDirectory)) {
        throw new RuntimeException('Folder aset foto cagar budaya tidak dapat dibuat.');
    }

    $hash = hash('sha256', $imageBytes);
    $fileName = 'borobudur-northwest-view-' . substr($hash, 0, 16) . '.jpg';
    $destination = $imagesDirectory . DIRECTORY_SEPARATOR . $fileName;
    $relativePath = 'assets/images/cagar-budaya/' . $fileName;
    if (file_exists($destination)) {
        if (!is_file($destination) || hash_file('sha256', $destination) !== $hash) {
            throw new RuntimeException('Berkas tujuan sudah ada dan tidak akan ditimpa.');
        }
        return [
            'relative_path' => $relativePath,
            'temporary_path' => null,
            'destination' => $destination,
            'already_present' => true,
        ];
    }

    $temporaryPath = tempnam($imagesDirectory, '.heritage-import-');
    if ($temporaryPath === false) {
        throw new RuntimeException('Berkas sementara foto tidak dapat dibuat.');
    }
    $written = file_put_contents($temporaryPath, $imageBytes, LOCK_EX);
    if ($written !== strlen($imageBytes) || hash_file('sha256', $temporaryPath) !== $hash) {
        unlink($temporaryPath);
        throw new RuntimeException('Foto sementara gagal ditulis atau verifikasi hash gagal.');
    }

    return [
        'relative_path' => $relativePath,
        'temporary_path' => $temporaryPath,
        'destination' => $destination,
        'already_present' => false,
    ];
}

function run_heritage_test($connection, $apply)
{
    verify_heritage_schema($connection);
    $definition = heritage_test_definition();
    $province = find_province_by_source_label($connection, $definition['source_province']);
    $photo = get_verified_commons_photo($definition);

    if (strlen($definition['name']) > 200 || strlen($definition['status']) > 100) {
        throw new RuntimeException('Nama atau status melampaui panjang kolom cagar_budaya.');
    }

    $preview = [
        'name' => $definition['name'],
        'province' => $province['name'],
        'province_id_validated' => $province['id'],
        'category' => $definition['category'],
        'status' => $definition['status'],
        'description' => $definition['description'],
        'national_registration_number' => null,
        'information_source' => $definition['source_url'],
        'photo_source' => $photo['source'],
        'photographer' => $photo['artist'],
        'license' => $photo['license'],
    ];
    $heritageId = find_existing_heritage_id(
        $connection,
        $definition['name'],
        $province['name']
    );
    if ($heritageId !== null) {
        $existingPhoto = find_existing_heritage_photo(
            $connection,
            $heritageId,
            $photo['source']
        );
        if ($existingPhoto !== null) {
            if (resolve_local_heritage_photo($existingPhoto['file_name']) === null) {
                throw new RuntimeException(
                    'Foto sudah tercatat tetapi file lokalnya tidak tersedia; data lama tidak diubah.'
                );
            }

            return [
                'status' => 'duplicate',
                'preview' => $preview,
                'message' => 'Objek dan foto sudah tersimpan; tidak ada perubahan.',
            ];
        }
    }

    if (!$apply) {
        import_log(
            'dry-run heritage name=' . $definition['name']
            . ' province=' . $province['name'] . ' province_id=' . $province['id']
            . ' status=' . $definition['status']
            . ' information_source=' . $definition['source_url']
            . ' photo_source=' . $photo['source']
        );
        return [
            'status' => 'dry-run',
            'preview' => $preview,
            'message' => 'Metadata lolos validasi; belum mengunduh file atau menyimpan data.',
        ];
    }

    $imageBytes = download_verified_commons_photo($photo);
    $stagedPhoto = stage_heritage_photo($imageBytes);
    $transactionStarted = false;
    $publishedFile = false;

    try {
        mysqli_begin_transaction($connection);
        $transactionStarted = true;
        $heritageId = find_existing_heritage_id(
            $connection,
            $definition['name'],
            $province['name']
        );
        if ($heritageId === null) {
            $insertHeritage = mysqli_prepare(
                $connection,
                'INSERT INTO cagar_budaya'
                . ' (nama_cagar_budaya, provinsi, kabupaten_kota, kecamatan, alamat, kategori,'
                . ' deskripsi, sejarah, nilai_penting, tahun_penetapan, nomor_register,'
                . ' status_penetapan, sumber_informasi)'
                . ' VALUES (?, ?, NULL, NULL, NULL, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param(
                $insertHeritage,
                'ssssssssss',
                $definition['name'],
                $province['name'],
                $definition['category'],
                $definition['description'],
                $definition['history'],
                $definition['importance'],
                $definition['year'],
                $definition['register_number'],
                $definition['status'],
                $definition['source_url']
            );
            mysqli_stmt_execute($insertHeritage);
            $heritageId = (int) mysqli_insert_id($connection);
            mysqli_stmt_close($insertHeritage);
            $heritageStatus = 'inserted';
        } else {
            $heritageStatus = 'duplicate';
        }

        $existingPhoto = find_existing_heritage_photo(
            $connection,
            $heritageId,
            $photo['source']
        );
        if ($existingPhoto !== null) {
            if (resolve_local_heritage_photo($existingPhoto['file_name']) === null) {
                throw new RuntimeException(
                    'Foto sumber ini sudah tercatat tetapi file lokalnya tidak tersedia.'
                );
            }
            mysqli_commit($connection);
            $transactionStarted = false;
            if ($stagedPhoto['temporary_path'] !== null) {
                unlink($stagedPhoto['temporary_path']);
            }
            return [
                'status' => 'duplicate',
                'preview' => $preview,
                'message' => 'Objek: ' . $heritageStatus . '; foto sudah ada, tidak ada duplikasi.',
            ];
        }

        $insertPhoto = mysqli_prepare(
            $connection,
            'INSERT INTO foto_cagar_budaya'
            . ' (cagar_budaya_id, nama_file, keterangan, sumber_foto, fotografer, lisensi)'
            . ' VALUES (?, ?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $insertPhoto,
            'isssss',
            $heritageId,
            $stagedPhoto['relative_path'],
            $photo['description'],
            $photo['source'],
            $photo['artist'],
            $photo['license']
        );
        mysqli_stmt_execute($insertPhoto);
        $photoId = (int) mysqli_insert_id($connection);
        mysqli_stmt_close($insertPhoto);

        if (!$stagedPhoto['already_present']) {
            if (!rename($stagedPhoto['temporary_path'], $stagedPhoto['destination'])) {
                throw new RuntimeException('Foto tervalidasi tidak dapat dipindahkan ke folder aset.');
            }
            $publishedFile = true;
        }
        mysqli_commit($connection);
        $transactionStarted = false;
    } catch (Throwable $exception) {
        if ($transactionStarted) {
            mysqli_rollback($connection);
        }
        if ($stagedPhoto['temporary_path'] !== null
            && is_file($stagedPhoto['temporary_path'])) {
            unlink($stagedPhoto['temporary_path']);
        }
        if ($publishedFile && is_file($stagedPhoto['destination'])) {
            unlink($stagedPhoto['destination']);
        }
        throw $exception;
    }

    $message = 'Objek ' . $heritageStatus . ' dengan ID ' . $heritageId
        . '; foto tersimpan dengan ID ' . $photoId
        . ' dan path ' . $stagedPhoto['relative_path'] . '.';
    try {
        import_log(
            'inserted heritage id=' . $heritageId . ' name=' . $definition['name']
            . ' province=' . $province['name'] . ' photo_id=' . $photoId
            . ' photo_path=' . $stagedPhoto['relative_path']
            . ' photo_source=' . $photo['source']
        );
    } catch (Throwable $exception) {
        $message .= ' Peringatan log: ' . $exception->getMessage();
    }

    return [
        'status' => 'inserted',
        'preview' => $preview,
        'message' => $message,
    ];
}

function import_saman($connection, $apply)
{
    $entity = find_saman_entity();
    $name = first_entity_text($entity, 'labels');
    $description = first_entity_text($entity, 'descriptions');
    if ($name === '') {
        throw new RuntimeException('Kandidat Wikidata tidak memiliki nama yang dapat digunakan.');
    }

    $province = find_matching_province($connection, $entity);
    $sourceUrl = 'https://www.wikidata.org/wiki/' . rawurlencode($entity['id']);
    $statement = mysqli_prepare(
        $connection,
        'SELECT id_tarian FROM tarian_daerah WHERE id_provinsi = ? AND nama_tarian = ? LIMIT 1'
    );
    mysqli_stmt_bind_param($statement, 'is', $province['id'], $name);
    mysqli_stmt_execute($statement);
    mysqli_stmt_store_result($statement);
    $alreadyExists = mysqli_stmt_num_rows($statement) > 0;
    mysqli_stmt_close($statement);

    if ($alreadyExists) {
        import_log(
            'skip duplicate category=tarian_daerah province=' . $province['name']
            . ' name=' . $name . ' source=' . $sourceUrl
        );
        return 'Data sudah ada; tidak ada perubahan.';
    }

    if (!$apply) {
        import_log(
            'dry-run category=tarian_daerah province=' . $province['name']
            . ' name=' . $name . ' source=' . $sourceUrl
        );
        return 'Dry-run valid: ' . $name . ' (' . $province['name'] . '), belum disimpan.';
    }

    mysqli_begin_transaction($connection);
    try {
        $insert = mysqli_prepare(
            $connection,
            'INSERT INTO tarian_daerah (id_provinsi, nama_tarian, deskripsi, asal_daerah) VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param(
            $insert,
            'isss',
            $province['id'],
            $name,
            $description,
            $province['name']
        );
        mysqli_stmt_execute($insert);
        $insertedId = mysqli_insert_id($connection);
        mysqli_stmt_close($insert);
        mysqli_commit($connection);
    } catch (Throwable $exception) {
        mysqli_rollback($connection);
        throw $exception;
    }

    $result = 'Tersimpan: tarian_daerah.id_tarian=' . $insertedId
        . ', nama=' . $name . ', provinsi=' . $province['name'] . '.';
    try {
        import_log(
            'inserted category=tarian_daerah id=' . $insertedId
            . ' province=' . $province['name'] . ' name=' . $name
            . ' source=' . $sourceUrl
        );
    } catch (Throwable $exception) {
        return $result . ' Peringatan: data tersimpan, tetapi log gagal ditulis: '
            . $exception->getMessage();
    }

    return $result;
}

function gorontalo_curated_definitions()
{
    $foodSource = 'https://www.indonesia.travel/id/id/travel-ideas/gastronomy/makanan-khas-gorontalo';

    return [
        [
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'name' => 'Bilenthango',
            'description' => 'Hidangan ikan berbumbu cabai, bawang merah, dan tomat; dimasak di wajan dengan daun pisang tanpa dibalik.',
            'source' => $foodSource,
        ],
        [
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'name' => 'Perkedel Nike',
            'description' => 'Olahan ikan nike kecil dari Danau Limboto atau perairan sekitarnya dengan rempah dan kemangi; dapat dikukus atau digoreng.',
            'source' => $foodSource,
        ],
        [
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'name' => 'Binte Biluhuta',
            'description' => 'Sup jagung dengan ikan cakalang asap, kelapa parut, dan kemangi.',
            'source' => $foodSource,
        ],
        [
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'name' => 'Sate Balanga',
            'description' => 'Sate daging sapi atau kambing yang dimasak dalam wajan besar, bukan dibakar, dengan bumbu rempah dan santan.',
            'source' => $foodSource,
        ],
        [
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'name' => 'Sayur Putungo',
            'description' => 'Olahan jantung pisang muda dengan rempah dan ikan cakalang.',
            'source' => $foodSource,
        ],
        [
            'table' => 'tarian_daerah',
            'id_column' => 'id_tarian',
            'name_column' => 'nama_tarian',
            'name' => 'Molapi Saronde',
            'description' => 'Tarian dalam rangkaian perkawinan adat Gorontalo yang dilaksanakan pada tahap Mopotilandahu menjelang pernikahan.',
            'source' => 'https://www.indonesia.travel/id/id/travel-ideas/culture/tari-saronde',
        ],
        [
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'name' => 'Polopalo',
            'description' => 'Alat musik pukul tradisional Gorontalo dari bambu yang dimainkan dengan dipukulkan pada permukaan keras.',
            'source' => 'https://www.indonesia.travel/id/id/travel-ideas/culture/palopalo',
        ],
        [
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'name' => 'Gambusi',
            'description' => 'Alat musik petik tradisional Gorontalo dengan beberapa senar yang dimainkan menggunakan plektrum.',
            'source' => 'https://www.indonesia.travel/id/id/travel-ideas/culture/gambusi',
        ],
        [
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'name' => 'Marwas',
            'description' => 'Alat musik perkusi Gorontalo berbentuk seperti gendang kecil yang dimainkan dengan tangan.',
            'source' => 'https://www.indonesia.travel/id/id/travel-ideas/culture/marwas',
        ],
    ];
}

function find_gorontalo_culture_row($connection, $definition, $provinceId)
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT `' . $definition['id_column'] . '` FROM `' . $definition['table'] . '`'
        . ' WHERE id_provinsi = ? AND LOWER(TRIM(`' . $definition['name_column'] . '`))'
        . ' = LOWER(TRIM(?)) LIMIT 1'
    );
    mysqli_stmt_bind_param($statement, 'is', $provinceId, $definition['name']);
    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $rowId);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    return $found ? (int) $rowId : null;
}

function import_gorontalo_curated($connection, $apply)
{
    $definitions = gorontalo_curated_definitions();
    $provinceMatches = [];
    foreach (get_province_rows($connection) as $province) {
        if (normalize_import_text($province['name']) === normalize_import_text('Gorontalo')) {
            $provinceMatches[] = $province;
        }
    }
    if (count($provinceMatches) !== 1) {
        throw new RuntimeException('Provinsi Gorontalo tidak ditemukan secara tunggal pada tabel provinsi.');
    }
    $province = $provinceMatches[0];

    $previews = [];
    foreach ($definitions as $definition) {
        verify_category_schema(
            $connection,
            $definition['table'],
            [
                'id_provinsi',
                $definition['id_column'],
                $definition['name_column'],
                'deskripsi',
                'asal_daerah',
            ]
        );
        $engineStatement = mysqli_prepare(
            $connection,
            'SELECT ENGINE FROM information_schema.TABLES'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?'
        );
        mysqli_stmt_bind_param($engineStatement, 's', $definition['table']);
        mysqli_stmt_execute($engineStatement);
        mysqli_stmt_bind_result($engineStatement, $engine);
        $hasEngine = mysqli_stmt_fetch($engineStatement);
        mysqli_stmt_close($engineStatement);
        if (!$hasEngine || strcasecmp((string) $engine, 'InnoDB') !== 0) {
            throw new RuntimeException(
                'Impor dibatalkan karena tabel ' . $definition['table'] . ' tidak mendukung transaksi InnoDB.'
            );
        }

        $sourceParts = parse_url($definition['source']);
        if (!is_array($sourceParts)
            || !isset($sourceParts['scheme'], $sourceParts['host'])
            || strtolower($sourceParts['scheme']) !== 'https'
            || strtolower($sourceParts['host']) !== 'www.indonesia.travel') {
            throw new RuntimeException('URL sumber kandidat tidak lolos validasi host HTTPS.');
        }

        $existingId = find_gorontalo_culture_row($connection, $definition, $province['id']);
        $previews[] = [
            'definition' => $definition,
            'existing_id' => $existingId,
            'status' => $existingId === null ? 'ready' : 'duplicate',
            'province_id' => $province['id'],
            'province_name' => $province['name'],
        ];
    }

    if (!$apply) {
        foreach ($previews as $preview) {
            $definition = $preview['definition'];
            import_log(
                'dry-run curated province=' . $province['name']
                . ' province_id=' . $province['id']
                . ' table=' . $definition['table']
                . ' name=' . $definition['name']
                . ' status=' . $preview['status']
                . ' source=' . $definition['source']
            );
            echo strtoupper($preview['status']) . ' '
                . json_encode([
                    'table' => $definition['table'],
                    'name' => $definition['name'],
                    'province' => $province['name'],
                    'id_provinsi' => $province['id'],
                    'description' => $definition['description'],
                    'source' => $definition['source'],
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        }
        return;
    }

    $inserted = [];
    mysqli_begin_transaction($connection);
    try {
        foreach ($previews as $preview) {
            $definition = $preview['definition'];
            $existingId = find_gorontalo_culture_row($connection, $definition, $province['id']);
            if ($existingId !== null) {
                $inserted[] = [
                    'definition' => $definition,
                    'status' => 'duplicate',
                    'id' => $existingId,
                ];
                continue;
            }

            $statement = mysqli_prepare(
                $connection,
                'INSERT INTO `' . $definition['table'] . '`'
                . ' (id_provinsi, `' . $definition['name_column'] . '`, deskripsi, asal_daerah)'
                . ' VALUES (?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param(
                $statement,
                'isss',
                $province['id'],
                $definition['name'],
                $definition['description'],
                $province['name']
            );
            mysqli_stmt_execute($statement);
            $inserted[] = [
                'definition' => $definition,
                'status' => 'inserted',
                'id' => (int) mysqli_insert_id($connection),
            ];
            mysqli_stmt_close($statement);
        }
        mysqli_commit($connection);
    } catch (Throwable $exception) {
        mysqli_rollback($connection);
        throw $exception;
    }

    foreach ($inserted as $result) {
        $definition = $result['definition'];
        $message = 'category=' . $definition['table']
            . ' id=' . $result['id']
            . ' province=' . $province['name']
            . ' province_id=' . $province['id']
            . ' name=' . $definition['name']
            . ' source=' . $definition['source'];
        try {
            import_log($result['status'] . ' curated ' . $message);
        } catch (Throwable $exception) {
            fwrite(STDERR, 'Peringatan log: ' . $exception->getMessage() . PHP_EOL);
        }
        echo strtoupper($result['status']) . ' '
            . json_encode([
                'table' => $definition['table'],
                'id' => $result['id'],
                'name' => $definition['name'],
                'province' => $province['name'],
                'id_provinsi' => $province['id'],
                'source' => $definition['source'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    }
}

function bulk_verified_definitions()
{
    $acehSource = 'https://www.indonesia.travel/id/id/destination/sumatra/aceh/';
    $baliSource = 'https://www.indonesia.travel/id/id/destination/bali-nusa-tenggara/bali/';
    $baliDanceSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/tari-kecak/';
    $bengkuluSource = 'https://www.indonesia.travel/id/id/destination/sumatra/bengkulu/';
    $rejangHouseSource = 'https://www.indonesia.travel/id/id/destination/sumatra/bengkulu/rumah-adat-rejang';
    $andunSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/tari-andun/';
    $yogyakartaSource = 'https://www.indonesia.travel/id/id/destination/java/yogyakarta/';
    $eastJavaSource = 'https://www.indonesia.travel/id/id/destination/java/east-java/';
    $riauSource = 'https://www.indonesia.travel/id/id/destination/sumatra/riau';
    $jambiSource = 'https://www.indonesia.travel/id/id/destination/sumatra/jambi';
    $kalbarSource = 'https://www.indonesia.travel/id/id/destination/kalimantan/west-kalimantan';
    $betangSource = 'https://www.indonesia.travel/id/id/travel-ideas/heritage/rumah-betang';
    $kaltimSource = 'https://www.indonesia.travel/id/id/destination/kalimantan/east-kalimantan';
    $babelSource = 'https://www.indonesia.travel/id/id/destination/sumatra/bangka-belitung-islands';
    $kepriSource = 'https://www.indonesia.travel/id/id/destination/sumatra/riau-islands';
    $malukuSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/baju-cele-maluku-';
    $ntbSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/rumah-bale';
    $nttSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/sasando';
    $papuaSource = 'https://www.indonesia.travel/id/id/destination/maluku-papua/papua';
    $westPapuaSource = 'https://www.indonesia.travel/id/id/destination/maluku-papua/west-papua';
    $southwestPapuaSource = 'https://www.indonesia.travel/id/id/destination/maluku-papua/southwest-papua';
    $highlandPapuaSource = 'https://www.indonesia.travel/id/id/destination/maluku-papua/papua-pegunungan';
    $sulbarSource = 'https://www.indonesia.travel/id/id/destination/sulawesi/west-sulawesi';
    $sultengSource = 'https://www.indonesia.travel/id/id/destination/sulawesi/central-sulawesi';
    $sultraSource = 'https://www.indonesia.travel/id/id/destination/sulawesi/southeast-sulawesi';
    $sumutSource = 'https://www.indonesia.travel/id/id/destination/sumatra/north-sumatra';
    $jakartaSource = 'https://www.indonesia.travel/id/id/destination/java/jakarta';
    $bubunganSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/rumah-bubungan-tinggi';
    $lampungClothingSource = 'https://www.indonesia.travel/id/id/travel-ideas/culture/baju-adat-lampung';
    $sasaduHouseSource = 'https://www.indonesia.travel/id/id/travel-ideas/heritage/sasadu-traditional-house';

    return [
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Aceh',
            'name' => 'Mie Aceh',
            'description' => 'Hidangan khas Aceh berbahan mi kuning tebal dengan bumbu rempah kuat, disajikan goreng atau berkuah.',
            'source' => $acehSource,
        ],
        [
            'type' => 'culture',
            'category' => 'pakaian_adat',
            'table' => 'pakaian_adat',
            'id_column' => 'id_pakaian',
            'name_column' => 'nama_pakaian',
            'province' => 'Bali',
            'name' => 'Payas Agung',
            'description' => 'Salah satu pakaian adat Bali yang digunakan dalam upacara adat dan pernikahan; berbeda tingkat kelengkapan dan penggunaannya dari Payas Madya dan Payas Alit.',
            'source' => $baliSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Bali',
            'name' => 'Rumah Adat Bali',
            'description' => 'Rumah adat Bali menerapkan konsep Tri Hita Karana dan terdiri atas bangunan dengan fungsi berbeda, seperti angkul-angkul, bale manten, bale gede, dan lumbung.',
            'source' => $baliSource,
        ],
        [
            'type' => 'culture',
            'category' => 'tarian_daerah',
            'table' => 'tarian_daerah',
            'id_column' => 'id_tarian',
            'name_column' => 'nama_tarian',
            'province' => 'Bali',
            'name' => 'Tari Kecak',
            'description' => 'Seni pertunjukan tradisional Bali yang memadukan tari, drama, vokal, dan kisah Ramayana; irama dibentuk oleh paduan suara para penari.',
            'source' => $baliDanceSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Bali',
            'name' => 'Rindik',
            'description' => 'Alat musik tradisional Bali berbahan bambu.',
            'source' => $baliSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Bali',
            'name' => 'Ayam Betutu',
            'description' => 'Hidangan ayam yang dimasak dengan bumbu betutu khas Bali yang kaya rempah.',
            'source' => $baliSource,
        ],
        [
            'type' => 'culture',
            'category' => 'pakaian_adat',
            'table' => 'pakaian_adat',
            'id_column' => 'id_pakaian',
            'name_column' => 'nama_pakaian',
            'province' => 'Bengkulu',
            'name' => 'Kain Besurek',
            'description' => 'Kain tradisional Bengkulu bermotif kaligrafi Arab dan ragam hias flora, yang digunakan sebagai busana adat serta berkembang sebagai produk kriya.',
            'source' => $bengkuluSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Bengkulu',
            'name' => 'Rumah Adat Rejang',
            'description' => 'Rumah tradisional masyarakat Rejang di Provinsi Bengkulu, juga dikenal sebagai Rumah Bubungan Lima; berbentuk rumah panggung dengan konstruksi kayu dan bambu.',
            'source' => $rejangHouseSource,
        ],
        [
            'type' => 'culture',
            'category' => 'tarian_daerah',
            'table' => 'tarian_daerah',
            'id_column' => 'id_tarian',
            'name_column' => 'nama_tarian',
            'province' => 'Bengkulu',
            'name' => 'Tari Andun',
            'description' => 'Tarian tradisional khas Bengkulu yang ditampilkan dalam acara adat dan perayaan; pada awalnya menjadi bagian dari upacara panen padi.',
            'source' => $andunSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Bengkulu',
            'name' => 'Dol',
            'description' => 'Alat musik tabuh berukuran besar yang disebut sebagai musik tradisional Bengkulu.',
            'source' => $bengkuluSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Bengkulu',
            'name' => 'Pendap',
            'description' => 'Olahan ikan berbumbu rempah yang dibungkus daun talas lalu dimasak dalam waktu lama.',
            'source' => $bengkuluSource,
        ],
        [
            'type' => 'heritage',
            'category' => 'cagar_budaya',
            'table' => 'cagar_budaya',
            'id_column' => 'id',
            'name_column' => 'nama_cagar_budaya',
            'province' => 'Bengkulu',
            'name' => 'Benteng Marlborough',
            'description' => 'Benteng peninggalan Inggris di Bengkulu yang dibangun pada abad ke-18; sumber Indonesia.travel menyebutnya dikelola sebagai kawasan cagar budaya.',
            'status_penetapan' => 'Disebut kawasan cagar budaya; status nasional belum diverifikasi',
            'kategori_cagar' => 'Bangunan',
            'source' => $bengkuluSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'DI Yogyakarta',
            'name' => 'Gudeg',
            'description' => 'Hidangan berbahan nangka muda yang dimasak dengan santan dan gula aren, serta dikenal sebagai salah satu kuliner identitas Yogyakarta.',
            'source' => $yogyakartaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Jawa Timur',
            'name' => 'Rawon',
            'description' => 'Sup daging khas Jawa Timur dengan kuah hitam dari kluwek yang disebut sebagai ikon kuliner provinsi.',
            'source' => $eastJavaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'tarian_daerah',
            'table' => 'tarian_daerah',
            'id_column' => 'id_tarian',
            'name_column' => 'nama_tarian',
            'province' => 'Riau',
            'name' => 'Tari Zapin',
            'description' => 'Tari Zapin merupakan salah satu tarian tradisional yang dikenal dari Riau, dipengaruhi budaya Arab dan berkembang di sepanjang pesisir Selat Malaka.',
            'source' => $riauSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Riau',
            'name' => 'Gulai Ikan Patin',
            'description' => 'Gulai ikan patin merupakan kuliner khas Riau berkuah kuning dengan bumbu rempah.',
            'source' => $riauSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Jambi',
            'name' => 'Serangko',
            'description' => 'Serangko adalah alat musik tradisional Jambi yang dibuat dari tanduk kerbau.',
            'source' => $jambiSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Kalimantan Barat',
            'name' => 'Rumah Radakng',
            'description' => 'Rumah Radakng adalah replika rumah panjang khas Dayak Kanayatn di Pontianak yang menjadi pusat pertunjukan seni budaya.',
            'source' => $kalbarSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Kalimantan Selatan',
            'name' => 'Rumah Bubungan Tinggi',
            'description' => 'Rumah adat tradisional masyarakat Banjar di Kalimantan Selatan, berciri atap menjulang tinggi dan dahulu dihuni kalangan bangsawan serta keluarga Kesultanan Banjar.',
            'source' => $bubunganSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Kalimantan Tengah',
            'name' => 'Huma Gantung Buntoi',
            'description' => 'Huma Gantung Buntoi merupakan salah satu Rumah Betang yang berada di Kabupaten Pulang Pisau, Kalimantan Tengah.',
            'source' => $betangSource,
        ],
        [
            'type' => 'culture',
            'category' => 'pakaian_adat',
            'table' => 'pakaian_adat',
            'id_column' => 'id_pakaian',
            'name_column' => 'nama_pakaian',
            'province' => 'Kalimantan Timur',
            'name' => 'Miskat',
            'description' => 'Miskat adalah pakaian adat masyarakat Kutai di Kalimantan Timur yang digunakan dalam upacara adat maupun acara resmi.',
            'source' => $kaltimSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Kalimantan Utara',
            'name' => 'Rumah Baloi',
            'description' => 'Rumah panjang masyarakat Dayak di Kalimantan Utara dikenal dengan sebutan lamin atau baloi dan dihuni secara komunal.',
            'source' => $betangSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Kepulauan Bangka Belitung',
            'name' => 'Dambus',
            'description' => 'Dambus adalah alat musik petik tradisional Melayu Bangka Belitung yang mengiringi lagu dan Tari Dincak dalam pesta pernikahan maupun upacara adat.',
            'source' => $babelSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Kepulauan Riau',
            'name' => 'Gonggong',
            'description' => 'Gonggong adalah hidangan siput laut rebus dengan saus sambal yang dikenal sebagai makanan khas Kepulauan Riau.',
            'source' => $kepriSource,
        ],
        [
            'type' => 'culture',
            'category' => 'pakaian_adat',
            'table' => 'pakaian_adat',
            'id_column' => 'id_pakaian',
            'name_column' => 'nama_pakaian',
            'province' => 'Lampung',
            'name' => 'Baju Adat Lampung',
            'description' => 'Busana tradisional masyarakat Saibatin dan Pepadun di Lampung yang memiliki ciri busana dan siger berbeda serta digunakan dalam upacara adat dan pernikahan.',
            'source' => $lampungClothingSource,
        ],
        [
            'type' => 'culture',
            'category' => 'pakaian_adat',
            'table' => 'pakaian_adat',
            'id_column' => 'id_pakaian',
            'name_column' => 'nama_pakaian',
            'province' => 'Maluku',
            'name' => 'Baju Cele',
            'description' => 'Baju Cele adalah pakaian tradisional masyarakat Maluku bermotif garis geometris atau kotak kecil, terutama berwarna merah, yang digunakan dalam berbagai kegiatan adat.',
            'source' => $malukuSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Maluku Utara',
            'name' => 'Rumah Adat Sasadu',
            'description' => 'Rumah adat Suku Sahu di Halmahera Barat, Maluku Utara, yang berfungsi sebagai balai adat dan ruang komunal untuk pertemuan, musyawarah, upacara, serta kegiatan sosial budaya.',
            'source' => $sasaduHouseSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Nusa Tenggara Barat',
            'name' => 'Rumah Bale',
            'description' => 'Rumah Bale merupakan rumah adat Suku Sasak di Nusa Tenggara Barat yang dibangun dari bahan alami dan digunakan sebagai hunian tradisional.',
            'source' => $ntbSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Nusa Tenggara Timur',
            'name' => 'Sasando',
            'description' => 'Sasando adalah alat musik petik tradisional dari Pulau Rote, Nusa Tenggara Timur, dengan tabung bambu dan resonator dari daun lontar.',
            'source' => $nttSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Papua',
            'name' => 'Papeda',
            'description' => 'Papeda adalah makanan bertekstur kenyal dari tepung sagu yang umumnya disajikan bersama ikan dan kuah berbumbu serta dikenal sebagai kuliner khas Papua.',
            'source' => $papuaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Papua Barat',
            'name' => 'Ikan Bakar Manokwari',
            'description' => 'Hidangan khas Manokwari berbahan ikan tongkol yang dipanggang dengan lemon dan garam, lalu disajikan dengan taburan bumbu bawang merah dan cabai.',
            'source' => $westPapuaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'alat_musik',
            'table' => 'alat_musik',
            'id_column' => 'id_musik',
            'name_column' => 'nama_alat_musik',
            'province' => 'Papua Barat Daya',
            'name' => 'Krombi',
            'description' => 'Krombi adalah alat musik tradisional Suku Tehit di Kabupaten Sorong Selatan, terbuat dari kayu dan senar serat alam serta dimainkan dengan diketuk atau dipetik.',
            'source' => $southwestPapuaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'rumah_adat',
            'table' => 'rumah_adat',
            'id_column' => 'id_rumah',
            'name_column' => 'nama_rumah',
            'province' => 'Papua Pegunungan',
            'name' => 'Honai',
            'description' => 'Honai merupakan rumah tradisional masyarakat Dani atau Hubula di Lembah Baliem, Papua Pegunungan.',
            'source' => $highlandPapuaSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Sulawesi Barat',
            'name' => 'Jepa',
            'description' => 'Jepa adalah makanan tradisional Sulawesi Barat berbahan singkong dan kelapa yang dimasak menyerupai roti pipih.',
            'source' => $sulbarSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Sulawesi Tengah',
            'name' => 'Kaledo',
            'description' => 'Kaledo, singkatan dari Kaki Lembu Donggala, adalah sup tulang sapi berkuah asam pedas yang menjadi kuliner khas Sulawesi Tengah.',
            'source' => $sultengSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Sulawesi Tenggara',
            'name' => 'Sinonggi',
            'description' => 'Sinonggi adalah bubur sagu khas Sulawesi Tenggara yang disajikan dengan kuah ikan dan sambal.',
            'source' => $sultraSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'Sumatera Utara',
            'name' => 'Soto Medan',
            'description' => 'Soto Medan adalah hidangan yang identik dengan Kota Medan, berkuah santan berbumbu dan disajikan dengan ayam atau daging sapi.',
            'source' => $sumutSource,
        ],
        [
            'type' => 'culture',
            'category' => 'makanan_khas',
            'table' => 'makanan_khas',
            'id_column' => 'id_makanan',
            'name_column' => 'nama_makanan',
            'province' => 'DKI Jakarta',
            'name' => 'Kerak Telor',
            'description' => 'Kerak Telor adalah hidangan Betawi berbahan beras ketan dan telur yang secara tradisional disajikan dalam festival budaya Betawi.',
            'source' => $jakartaSource,
        ],
    ];
}

function find_bulk_verified_row($connection, $definition, $province)
{
    if ($definition['type'] === 'heritage') {
        $sql = 'SELECT id FROM cagar_budaya'
            . ' WHERE LOWER(TRIM(nama_cagar_budaya)) = LOWER(TRIM(?))'
            . ' AND LOWER(TRIM(provinsi)) = LOWER(TRIM(?)) LIMIT 1';
        $statement = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($statement, 'ss', $definition['name'], $province['name']);
    } else {
        $sql = 'SELECT `' . $definition['id_column'] . '` FROM `' . $definition['table'] . '`'
            . ' WHERE id_provinsi = ?'
            . ' AND LOWER(TRIM(`' . $definition['name_column'] . '`)) = LOWER(TRIM(?)) LIMIT 1';
        $statement = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($statement, 'is', $province['id'], $definition['name']);
    }

    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $rowId);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    return $found ? (int) $rowId : null;
}

function verify_bulk_table_engine($connection, $table)
{
    $statement = mysqli_prepare(
        $connection,
        'SELECT ENGINE FROM information_schema.TABLES'
        . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?'
    );
    mysqli_stmt_bind_param($statement, 's', $table);
    mysqli_stmt_execute($statement);
    mysqli_stmt_bind_result($statement, $engine);
    $found = mysqli_stmt_fetch($statement);
    mysqli_stmt_close($statement);

    if (!$found || strcasecmp((string) $engine, 'InnoDB') !== 0) {
        throw new RuntimeException(
            'Bulk import dibatalkan karena tabel ' . $table . ' tidak mendukung transaksi InnoDB.'
        );
    }
}

function import_bulk_verified($connection, $apply)
{
    $provinces = get_province_rows($connection);
    $provinceIndex = [];
    foreach ($provinces as $province) {
        $key = normalize_import_text($province['name']);
        if (isset($provinceIndex[$key])) {
            throw new RuntimeException('Nama provinsi tidak unik setelah normalisasi: ' . $province['name']);
        }
        $provinceIndex[$key] = $province;
    }

    $definitions = bulk_verified_definitions();
    $categorySlots = [];
    $tables = [];
    $previews = [];
    foreach ($definitions as $definition) {
        $provinceKey = normalize_import_text($definition['province']);
        if (!isset($provinceIndex[$provinceKey])) {
            throw new RuntimeException('Provinsi kandidat tidak ditemukan: ' . $definition['province']);
        }
        $province = $provinceIndex[$provinceKey];
        $slot = $province['id'] . '|' . $definition['category'];
        if (isset($categorySlots[$slot])) {
            throw new RuntimeException(
                'Lebih dari satu kandidat untuk kategori/provinsi yang sama: '
                . $definition['category'] . '/' . $province['name']
            );
        }
        $categorySlots[$slot] = true;

        $requiredColumns = $definition['type'] === 'heritage'
            ? [
                'id',
                'nama_cagar_budaya',
                'provinsi',
                'kategori',
                'deskripsi',
                'status_penetapan',
                'sumber_informasi',
            ]
            : [
                'id_provinsi',
                $definition['id_column'],
                $definition['name_column'],
                'deskripsi',
                'asal_daerah',
            ];
        verify_category_schema($connection, $definition['table'], $requiredColumns);
        if (!isset($tables[$definition['table']])) {
            verify_bulk_table_engine($connection, $definition['table']);
            $tables[$definition['table']] = true;
        }

        $source = parse_url($definition['source']);
        if (!is_array($source)
            || !isset($source['scheme'], $source['host'])
            || strtolower($source['scheme']) !== 'https'
            || strtolower($source['host']) !== 'www.indonesia.travel') {
            throw new RuntimeException('Sumber kandidat tidak lolos validasi host HTTPS.');
        }

        $previews[] = [
            'definition' => $definition,
            'province' => $province,
            'existing_id' => find_bulk_verified_row($connection, $definition, $province),
        ];
    }

    $ready = 0;
    $duplicates = 0;
    foreach ($previews as $preview) {
        $definition = $preview['definition'];
        $status = $preview['existing_id'] === null ? 'ready' : 'duplicate';
        $ready += $status === 'ready' ? 1 : 0;
        $duplicates += $status === 'duplicate' ? 1 : 0;
        $record = [
            'category' => $definition['category'],
            'name' => $definition['name'],
            'province' => $preview['province']['name'],
            'id_provinsi' => $preview['province']['id'],
            'description' => $definition['description'],
            'source' => $definition['source'],
        ];
        if ($definition['type'] === 'heritage') {
            $record['status_penetapan'] = $definition['status_penetapan'];
            $record['national_registration_verified'] = false;
        }
        echo strtoupper($status) . ' '
            . json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        import_log(
            ($apply ? 'bulk-apply-preflight ' : 'bulk-dry-run ')
            . 'category=' . $definition['category']
            . ' province=' . $preview['province']['name']
            . ' province_id=' . $preview['province']['id']
            . ' name=' . $definition['name']
            . ' status=' . $status
            . ' source=' . $definition['source']
        );
    }

    if (!$apply || $ready === 0) {
        echo 'SUMMARY ' . json_encode([
            'provinces_mapped' => count($provinces),
            'candidate_count' => count($previews),
            'ready' => $ready,
            'duplicates' => $duplicates,
            'inserted' => 0,
            'mode' => $apply ? 'apply-no-new-rows' : 'dry-run',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        return;
    }

    $results = [];
    mysqli_begin_transaction($connection);
    try {
        foreach ($previews as $preview) {
            $definition = $preview['definition'];
            $province = $preview['province'];
            $existingId = find_bulk_verified_row($connection, $definition, $province);
            if ($existingId !== null) {
                $results[] = [
                    'definition' => $definition,
                    'province' => $province,
                    'id' => $existingId,
                    'status' => 'duplicate',
                ];
                continue;
            }

            if ($definition['type'] === 'heritage') {
                $statement = mysqli_prepare(
                    $connection,
                    'INSERT INTO cagar_budaya'
                    . ' (nama_cagar_budaya, provinsi, kategori, deskripsi, status_penetapan, sumber_informasi)'
                    . ' VALUES (?, ?, ?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param(
                    $statement,
                    'ssssss',
                    $definition['name'],
                    $province['name'],
                    $definition['kategori_cagar'],
                    $definition['description'],
                    $definition['status_penetapan'],
                    $definition['source']
                );
            } else {
                $statement = mysqli_prepare(
                    $connection,
                    'INSERT INTO `' . $definition['table'] . '`'
                    . ' (id_provinsi, `' . $definition['name_column'] . '`, deskripsi, asal_daerah)'
                    . ' VALUES (?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param(
                    $statement,
                    'isss',
                    $province['id'],
                    $definition['name'],
                    $definition['description'],
                    $province['name']
                );
            }

            mysqli_stmt_execute($statement);
            $insertedId = (int) mysqli_insert_id($connection);
            mysqli_stmt_close($statement);

            $verification = mysqli_prepare(
                $connection,
                $definition['type'] === 'heritage'
                    ? 'SELECT nama_cagar_budaya, provinsi FROM cagar_budaya WHERE id = ?'
                    : 'SELECT `' . $definition['name_column'] . '`, id_provinsi FROM `'
                        . $definition['table'] . '` WHERE `' . $definition['id_column'] . '` = ?'
            );
            mysqli_stmt_bind_param($verification, 'i', $insertedId);
            mysqli_stmt_execute($verification);
            mysqli_stmt_bind_result($verification, $verifiedName, $verifiedProvince);
            $verified = mysqli_stmt_fetch($verification);
            mysqli_stmt_close($verification);
            $expectedProvince = $definition['type'] === 'heritage'
                ? $province['name']
                : $province['id'];
            if (!$verified
                || $verifiedName !== $definition['name']
                || (string) $verifiedProvince !== (string) $expectedProvince) {
                throw new RuntimeException(
                    'Verifikasi dalam transaksi gagal untuk ' . $definition['name']
                    . ' / ' . $province['name']
                );
            }

            $results[] = [
                'definition' => $definition,
                'province' => $province,
                'id' => $insertedId,
                'status' => 'inserted',
            ];
        }
        mysqli_commit($connection);
    } catch (Throwable $exception) {
        mysqli_rollback($connection);
        throw $exception;
    }

    $inserted = 0;
    foreach ($results as $result) {
        $definition = $result['definition'];
        $inserted += $result['status'] === 'inserted' ? 1 : 0;
        echo strtoupper($result['status']) . ' '
            . json_encode([
                'category' => $definition['category'],
                'id' => $result['id'],
                'name' => $definition['name'],
                'province' => $result['province']['name'],
                'id_provinsi' => $result['province']['id'],
                'source' => $definition['source'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        try {
            import_log(
                $result['status'] . ' bulk-verified category=' . $definition['category']
                . ' id=' . $result['id']
                . ' province=' . $result['province']['name']
                . ' province_id=' . $result['province']['id']
                . ' name=' . $definition['name']
                . ' source=' . $definition['source']
            );
        } catch (Throwable $exception) {
            fwrite(STDERR, 'Peringatan: data tersimpan tetapi log gagal: ' . $exception->getMessage() . PHP_EOL);
        }
    }

    echo 'SUMMARY ' . json_encode([
        'provinces_mapped' => count($provinces),
        'candidate_count' => count($previews),
        'ready_before_transaction' => $ready,
        'duplicates_before_transaction' => $duplicates,
        'inserted' => $inserted,
        'mode' => 'apply',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
}

function print_usage()
{
    echo "Uji satu kandidat per kategori dari Wikidata.\n";
    echo "Dry-run kandidat terkurasi lintas provinsi: php scripts/import_budaya.php --bulk-verified\n";
    echo "Impor batch kandidat terkurasi: php scripts/import_budaya.php --bulk-verified --apply\n";
    echo "Dry-run data Gorontalo terkurasi: php scripts/import_budaya.php --gorontalo-curated\n";
    echo "Impor data Gorontalo terkurasi: php scripts/import_budaya.php --gorontalo-curated --apply\n";
    echo "Dry-run 38 provinsi (dapat dilanjutkan): php scripts/import_budaya.php --dry-run-all\n";
    echo "Uji cagar budaya dan foto: php scripts/import_budaya.php --test-heritage [--apply]\n";
    echo "Dry-run kategori: php scripts/import_budaya.php --test-category=pakaian_adat\n";
    echo "Dry-run empat kategori: php scripts/import_budaya.php --test-categories\n";
    echo "Simpan empat kategori: php scripts/import_budaya.php --test-categories --apply\n";
    echo "Uji Tari Saman: php scripts/import_budaya.php --test-saman [--apply]\n";
}

if (in_array('--help', $argv, true)) {
    print_usage();
    exit(0);
}

$lockPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'budaya-nusantara-import.lock';
$lockHandle = fopen($lockPath, 'c');
if ($lockHandle === false || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
    fwrite(STDERR, "Proses impor lain sedang berjalan; proses ini dihentikan.\n");
    exit(3);
}

$apply = in_array('--apply', $argv, true);
try {
    if (in_array('--dry-run-all', $argv, true)) {
        if ($apply) {
            throw new RuntimeException(
                '--dry-run-all hanya baca; gunakan --bulk-verified untuk kandidat terkurasi yang sudah diverifikasi.'
            );
        }
        $report = run_all_provinces_dry_run($cnn);
        print_all_provinces_dry_run($report);
        if ($report['query_error_count'] > 0) {
            exit(2);
        }
    } elseif (in_array('--bulk-verified', $argv, true)) {
        import_bulk_verified($cnn, $apply);
    } elseif (in_array('--gorontalo-curated', $argv, true)) {
        import_gorontalo_curated($cnn, $apply);
    } elseif (in_array('--test-heritage', $argv, true)) {
        $result = run_heritage_test($cnn, $apply);
        echo strtoupper($result['status']) . ' '
            . json_encode($result['preview'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            . ' ' . $result['message'] . PHP_EOL;
    } elseif (in_array('--test-saman', $argv, true)) {
        echo import_saman($cnn, $apply) . PHP_EOL;
    } else {
        $definitions = category_test_definitions();
        $categories = [];
        foreach ($argv as $argument) {
            if (strpos($argument, '--test-category=') === 0) {
                $categories[] = substr($argument, strlen('--test-category='));
            }
        }
        if (in_array('--test-categories', $argv, true)) {
            $categories = array_keys($definitions);
        }
        if (!$categories) {
            fwrite(STDERR, "Pilih --test-saman, --test-category=..., atau --test-categories.\n");
            print_usage();
            exit(2);
        }

        $results = run_category_tests($cnn, $categories, $definitions, $apply);
        foreach ($results as $result) {
            echo strtoupper($result['status']) . ' ';
            if (isset($result['preview'])) {
                echo json_encode($result['preview'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ' ';
            } else {
                echo isset($result['category']) ? $result['category'] . ' ' : '';
            }
            echo $result['message'] . PHP_EOL;
        }
        foreach ($results as $result) {
            if ($result['status'] === 'failed') {
                exit(1);
            }
        }
    }
    echo 'Log: ' . (getenv('BUDAYA_IMPORT_LOG') ?: sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'budaya-nusantara-import.log') . PHP_EOL;
} catch (Throwable $exception) {
    try {
        import_log('failure mode=' . ($apply ? 'apply' : 'dry-run') . ' error=' . $exception->getMessage());
    } catch (Throwable $logException) {
        fwrite(STDERR, 'Gagal menulis log impor: ' . $logException->getMessage() . PHP_EOL);
    }
    fwrite(STDERR, 'Impor gagal: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
} finally {
    flock($lockHandle, LOCK_UN);
    fclose($lockHandle);
}
