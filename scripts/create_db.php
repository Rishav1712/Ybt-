<?php
// scripts/create_db.php
// CLI helper to create database and application user, and optionally run migrations.
// Usage:
// php scripts/create_db.php --host=127.0.0.1 --root-user=root --root-pass="" --db=ybt_dev --app-user=ybt --app-pass=yourpassword [--migrate] [--sql-dir="scripts"]
// Note: passing passwords on the command line can be visible to other users/processes; consider using an interactive prompt or environment variables for production.

$options = getopt('', ['host::','root-user::','root-pass::','db:','app-user:','app-pass:','migrate::','sql-dir::']);
$host = $options['host'] ?? '127.0.0.1';
$rootUser = $options['root-user'] ?? 'root';
$rootPass = $options['root-pass'] ?? '';
$db = $options['db'] ?? null;
$appUser = $options['app-user'] ?? null;
$appPass = $options['app-pass'] ?? null;
$migrate = isset($options['migrate']);
$sqlDir = $options['sql-dir'] ?? __DIR__;

function usage()
{
    echo "Usage: php scripts/create_db.php --db=DBNAME --app-user=USER --app-pass=PASS [--host=127.0.0.1] [--root-user=root] [--root-pass=ROOTPASS] [--migrate] [--sql-dir=dir]\n";
    exit(1);
}

if (!$db || !$appUser || $appPass === null) {
    usage();
}

try {
    $dsn = "mysql:host={$host};charset=utf8mb4";
    $pdo = new PDO($dsn, $rootUser, $rootPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "Connected to MySQL on {$host}\n";

    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `{$db}` created or already exists.\n";

    // Create app user and grant privileges
    // We will create user for 'localhost' and for host's IP as well to be flexible
    $userQuoted = $pdo->quote($appUser);
    $passQuoted = $pdo->quote($appPass);

    $hosts = [ 'localhost', $host ];
    foreach ($hosts as $h) {
        try {
            $pdo->exec("CREATE USER IF NOT EXISTS {$userQuoted}@'{$h}' IDENTIFIED BY {$passQuoted}");
            echo "User {$appUser}@{$h} created or already exists.\n";
        } catch (PDOException $e) {
            echo "Warning: could not create user {$appUser}@{$h}: " . $e->getMessage() . "\n";
        }
        try {
            $pdo->exec("GRANT ALL PRIVILEGES ON `{$db}`.* TO {$userQuoted}@'{$h}'");
            echo "Granted privileges to {$appUser}@{$h} on {$db}.\n";
        } catch (PDOException $e) {
            echo "Warning: could not grant privileges to {$appUser}@{$h}: " . $e->getMessage() . "\n";
        }
    }

    $pdo->exec('FLUSH PRIVILEGES');
    echo "FLUSH PRIVILEGES executed.\n";

    if ($migrate) {
        echo "Running migrations from {$sqlDir}...\n";
        // reconnect using the created database so SQL files execute against it
        try {
            $pdoDb = new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $rootUser, $rootPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } catch (PDOException $e) {
            echo "Warning: could not connect to newly created database {$db}: " . $e->getMessage() . "\n";
            $pdoDb = $pdo; // fallback to original connection (may not have db selected)
        }

        $files = glob(rtrim($sqlDir, '\\/') . DIRECTORY_SEPARATOR . '*.sql');
        sort($files);
        foreach ($files as $f) {
            echo "Applying {$f}...\n";
            $sql = file_get_contents($f);
            if ($sql === false) {
                echo "Could not read {$f}\n"; continue;
            }
            try {
                $pdoDb->exec($sql);
                echo "Applied {$f}\n";
            } catch (PDOException $e) {
                echo "Error applying {$f}: " . $e->getMessage() . "\n";
            }
        }
        echo "Migrations done.\n";
    }

    echo "Done. DB: {$db}, App user: {$appUser}\n";
    echo "Add your DB settings to config/config.php (copy config/config.example.php).\n";
} catch (PDOException $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
