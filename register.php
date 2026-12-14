<?php
require_once __DIR__ . '/auth_common.php';

if (!empty($_SESSION['user']['id'])) {
    redirect_to('index.html');
}

$errors = [];
$fullName = '';
$username = '';
$email = '';
$province = '';
$regency = '';
$district = '';
$village = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim(isset($_POST['nama_lengkap']) ? $_POST['nama_lengkap'] : '');
    $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
    $email = strtolower(trim(isset($_POST['email']) ? $_POST['email'] : ''));
    $province = trim(isset($_POST['provinsi']) ? $_POST['provinsi'] : '');
    $regency = trim(isset($_POST['kabupaten_kota']) ? $_POST['kabupaten_kota'] : '');
    $district = trim(isset($_POST['kecamatan']) ? $_POST['kecamatan'] : '');
    $village = trim(isset($_POST['desa_kelurahan']) ? $_POST['desa_kelurahan'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmation = isset($_POST['konfirmasi_password']) ? $_POST['konfirmasi_password'] : '';

    if (!is_valid_csrf_token(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba kembali.';
    } else {
        if ($fullName === '' || $username === '' || $email === '' || $province === ''
            || $regency === '' || $district === '' || $village === ''
            || $password === '' || $confirmation === '') {
            $errors[] = 'Semua kolom wajib diisi.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        if ($password !== $confirmation) {
            $errors[] = 'Password dan konfirmasi password tidak sama.';
        }
        if (strlen($fullName) > 400 || strlen($username) > 200 || strlen($email) > 400
            || strlen($province) > 400 || strlen($regency) > 400
            || strlen($district) > 400 || strlen($village) > 400) {
            $errors[] = 'Salah satu data melebihi panjang yang diizinkan.';
        }
    }

    if (!$errors) {
        require __DIR__ . '/koneksi.php';

        $columns = mysqli_query($cnn, 'SHOW COLUMNS FROM `login`');
        if ($columns === false) {
            error_log('Gagal memeriksa kolom tabel login: ' . mysqli_error($cnn));
            http_response_code(500);
            exit('Registrasi belum dapat diproses. Silakan coba beberapa saat lagi.');
        }

        $availableColumns = [];
        while ($column = mysqli_fetch_assoc($columns)) {
            $availableColumns[] = $column['Field'];
        }
        mysqli_free_result($columns);

        $requiredRegionColumns = ['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan'];
        $missingRegionColumns = array_diff($requiredRegionColumns, $availableColumns);
        if ($missingRegionColumns) {
            error_log('Kolom wilayah belum tersedia pada tabel login: ' . implode(', ', $missingRegionColumns));
            http_response_code(503);
            exit('Penyimpanan wilayah belum siap. Tambahkan kolom provinsi, kabupaten_kota, kecamatan, dan desa_kelurahan pada tabel login, lalu coba kembali.');
        }

        $check = mysqli_prepare(
            $cnn,
            'SELECT username, email FROM `login` WHERE username = ? OR email = ? LIMIT 1'
        );

        if ($check === false) {
            error_log('Gagal menyiapkan pemeriksaan akun: ' . mysqli_error($cnn));
            http_response_code(500);
            exit('Registrasi belum dapat diproses. Silakan coba beberapa saat lagi.');
        }

        mysqli_stmt_bind_param($check, 'ss', $username, $email);
        if (!mysqli_stmt_execute($check)) {
            error_log('Gagal menjalankan pemeriksaan akun: ' . mysqli_stmt_error($check));
            mysqli_stmt_close($check);
            http_response_code(500);
            exit('Registrasi belum dapat diproses. Silakan coba beberapa saat lagi.');
        }
        mysqli_stmt_bind_result($check, $existingUsername, $existingEmail);
        $accountExists = mysqli_stmt_fetch($check);
        if ($accountExists === false) {
            error_log('Gagal membaca hasil pemeriksaan akun: ' . mysqli_stmt_error($check));
            mysqli_stmt_close($check);
            http_response_code(500);
            exit('Registrasi belum dapat diproses. Silakan coba beberapa saat lagi.');
        }
        mysqli_stmt_close($check);

        if ($accountExists) {
            if ($existingUsername === $username) {
                $errors[] = 'Username tersebut sudah digunakan. Silakan pilih username lain.';
            }
            if ($existingEmail === $email) {
                $errors[] = 'Email tersebut sudah terdaftar. Silakan gunakan email lain.';
            }
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = mysqli_prepare(
                $cnn,
                'INSERT INTO `login` (nama_lengkap, username, email, password, provinsi, kabupaten_kota, kecamatan, desa_kelurahan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );

            if ($insert === false) {
                error_log('Gagal menyiapkan penyimpanan akun: ' . mysqli_error($cnn));
                http_response_code(500);
                exit('Registrasi belum dapat diproses. Silakan coba beberapa saat lagi.');
            }

            mysqli_stmt_bind_param(
                $insert,
                'ssssssss',
                $fullName,
                $username,
                $email,
                $passwordHash,
                $province,
                $regency,
                $district,
                $village
            );

            try {
                $registered = mysqli_stmt_execute($insert);
                if (!$registered) {
                    error_log('Gagal menyimpan akun: ' . mysqli_stmt_error($insert));
                    $errors[] = 'Registrasi belum berhasil karena terjadi kendala pada database.';
                }
            } catch (mysqli_sql_exception $exception) {
                $registered = false;
                if ($exception->getCode() === 1062) {
                    $errors[] = 'Username atau email sudah digunakan. Silakan periksa kembali.';
                } else {
                    error_log('Gagal menyimpan akun: ' . $exception->getMessage());
                    $errors[] = 'Registrasi belum berhasil karena terjadi kendala pada database.';
                }
            }

            mysqli_stmt_close($insert);

            if ($registered) {
                $_SESSION['auth_notice'] = 'Registrasi berhasil. Silakan login dengan akun Anda.';
                unset($_SESSION['csrf_token']);
                redirect_to('login.php');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi | Budaya Nusantara</title>
    <link rel="stylesheet" href="auth.css?v=4">
    <script src="auth.js" defer></script>
</head>
<body>
    <main class="auth-shell">
        <section class="auth-card auth-card-register" aria-labelledby="page-title">
            <div class="brand-mark" aria-hidden="true"><span>BN</span></div>
            <p class="eyebrow">Menjadi bagian dari cerita</p>
            <h1 id="page-title">Buat akun</h1>
            <p class="intro">Daftar dan mulai mengenal keberagaman budaya Indonesia.</p>

            <?php if ($errors): ?>
                <div class="message message-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= escape_html($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                <label for="nama_lengkap">Nama lengkap</label>
                <input
                    id="nama_lengkap"
                    name="nama_lengkap"
                    type="text"
                    autocomplete="name"
                    maxlength="100"
                    value="<?= escape_html($fullName) ?>"
                    placeholder="Nama sesuai identitas"
                    required
                >

                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    autocomplete="username"
                    maxlength="50"
                    value="<?= escape_html($username) ?>"
                    placeholder="Buat username"
                    required
                >

                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    maxlength="100"
                    value="<?= escape_html($email) ?>"
                    placeholder="nama@email.com"
                    required
                >

                <p class="region-help">Pilih wilayah tempat tinggal Anda.</p>
                <div id="region-error" class="message message-error region-error" role="alert" hidden>
                    <span id="region-error-text"></span>
                    <button id="region-retry" class="region-retry" type="button" hidden>Coba lagi</button>
                </div>
                <p id="region-status" class="region-status" role="status" aria-live="polite">Memuat daftar provinsi...</p>

                <label for="provinsi">Provinsi</label>
                <input id="search-provinsi" class="region-search" type="search" placeholder="Cari provinsi..." aria-label="Cari provinsi" disabled>
                <select id="provinsi" name="provinsi" autocomplete="address-level1" required disabled>
                    <option value="">Pilih provinsi</option>
                    <?php if ($province !== ''): ?>
                        <option value="<?= escape_html($province) ?>" selected><?= escape_html($province) ?></option>
                    <?php endif; ?>
                </select>

                <label for="kabupaten_kota">Kabupaten/Kota</label>
                <input id="search-kabupaten_kota" class="region-search" type="search" placeholder="Cari kabupaten/kota..." aria-label="Cari kabupaten atau kota" disabled>
                <select id="kabupaten_kota" name="kabupaten_kota" autocomplete="address-level2" required disabled>
                    <option value="">Pilih kabupaten/kota</option>
                    <?php if ($regency !== ''): ?>
                        <option value="<?= escape_html($regency) ?>" selected><?= escape_html($regency) ?></option>
                    <?php endif; ?>
                </select>

                <label for="kecamatan">Kecamatan</label>
                <input id="search-kecamatan" class="region-search" type="search" placeholder="Cari kecamatan..." aria-label="Cari kecamatan" disabled>
                <select id="kecamatan" name="kecamatan" required disabled>
                    <option value="">Pilih kecamatan</option>
                    <?php if ($district !== ''): ?>
                        <option value="<?= escape_html($district) ?>" selected><?= escape_html($district) ?></option>
                    <?php endif; ?>
                </select>

                <label for="desa_kelurahan">Desa/Kelurahan</label>
                <input id="search-desa_kelurahan" class="region-search" type="search" placeholder="Cari desa/kelurahan..." aria-label="Cari desa atau kelurahan" disabled>
                <select id="desa_kelurahan" name="desa_kelurahan" required disabled>
                    <option value="">Pilih desa/kelurahan</option>
                    <?php if ($village !== ''): ?>
                        <option value="<?= escape_html($village) ?>" selected><?= escape_html($village) ?></option>
                    <?php endif; ?>
                </select>

                <label for="password">Password</label>
                <div class="password-field">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Buat password"
                        required
                    >
                    <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>

                <label for="konfirmasi_password">Konfirmasi password</label>
                <div class="password-field">
                    <input
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        required
                    >
                    <button class="password-toggle" type="button" data-password-toggle="konfirmasi_password" aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>

                <button class="button button-primary" type="submit">Registrasi</button>
            </form>

            <p class="auth-switch">Sudah punya akun? <a href="login.php">Login</a></p>
            <p class="card-footnote">Satu negeri, ribuan cerita budaya.</p>
        </section>
    </main>
</body>
</html>
