<?php
function load_env_file($path)
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || substr($line, 0, 1) === '#') {
            continue;
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            continue;
        }

        $name = trim(substr($line, 0, $separator));
        $value = trim(substr($line, $separator + 1));
        if ($name === '' || getenv($name) !== false) {
            continue;
        }

        $length = strlen($value);
        if (
            $length >= 2
            && (($value[0] === '"' && substr($value, -1) === '"')
                || ($value[0] === "'" && substr($value, -1) === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        putenv($name . '=' . $value);
    }
}

load_env_file(__DIR__ . '/.env');

$host = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: 'localhost');
$port = (int) (getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: 3306));
$user = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root');
$password = getenv('DB_PASSWORD') ?: (getenv('MYSQLPASSWORD') ?: '');
$database = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'budaya_pulihan');

$cnn = mysqli_connect($host, $user, $password, $database, $port);

if (!$cnn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($cnn, "utf8mb4");
?>