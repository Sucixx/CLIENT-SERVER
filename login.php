<?php
require_once __DIR__ . '/auth_common.php';

if (!empty($_SESSION['user']['id'])) {
    redirect_to('index.html');
}

$errors = [];
$username = '';
$notice = isset($_SESSION['auth_notice']) ? $_SESSION['auth_notice'] : '';
unset($_SESSION['auth_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (!is_valid_csrf_token(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba kembali.';
    } elseif ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    } else {
        require __DIR__ . '/koneksi.php';

        $statement = mysqli_prepare(
            $cnn,
            'SELECT id, nama_lengkap, username, password FROM `login` WHERE username = ? LIMIT 1'
        );

        if ($statement === false) {
            error_log('Gagal menyiapkan query login: ' . mysqli_error($cnn));
            http_response_code(500);
            exit('Login belum dapat diproses. Silakan coba beberapa saat lagi.');
        }

        mysqli_stmt_bind_param($statement, 's', $username);
        if (!mysqli_stmt_execute($statement)) {
            error_log('Gagal menjalankan query login: ' . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            http_response_code(500);
            exit('Login belum dapat diproses. Silakan coba beberapa saat lagi.');
        }
        mysqli_stmt_bind_result($statement, $userId, $fullName, $storedUsername, $passwordHash);
        $userFound = mysqli_stmt_fetch($statement);
        if ($userFound === false) {
            error_log('Gagal membaca hasil query login: ' . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            http_response_code(500);
            exit('Login belum dapat diproses. Silakan coba beberapa saat lagi.');
        }
        mysqli_stmt_close($statement);

        if ($userFound && password_verify($password, $passwordHash)) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $userId,
                'nama_lengkap' => $fullName,
                'username' => $storedUsername,
            ];
            unset($_SESSION['csrf_token']);
            redirect_to('index.html');
        }

        $errors[] = 'Username atau password salah. Periksa kembali kredensial Anda.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Budaya Nusantara</title>
    <link rel="stylesheet" href="auth.css?v=3">
    <script src="auth.js" defer></script>
</head>
<body>
    <main class="auth-shell">
        <section class="auth-card" aria-labelledby="page-title">
            <div class="brand-mark" aria-hidden="true"><span>BN</span></div>
            <p class="eyebrow">Jelajahi warisan Indonesia</p>
            <h1 id="page-title">Selamat datang kembali</h1>
            <p class="intro">Masuk untuk melanjutkan perjalanan mengenal kekayaan budaya Nusantara.</p>

            <?php if ($notice !== ''): ?>
                <div class="message message-success" role="status"><?= escape_html($notice) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="message message-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= escape_html($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    autocomplete="username"
                    maxlength="50"
                    value="<?= escape_html($username) ?>"
                    placeholder="Masukkan username"
                    required
                >

                <label for="password">Password</label>
                <div class="password-field">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >
                    <button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>

                <button class="button button-primary" type="submit">Login</button>
            </form>

            <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            <p class="card-footnote">Satu negeri, ribuan cerita budaya.</p>
        </section>
    </main>
</body>
</html>
