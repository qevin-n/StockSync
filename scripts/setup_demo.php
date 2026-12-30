<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI access only.\n");
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

use App\Config\Database;

const DEMO_SLUG = 'stocksync-demo';
const DEMO_EMAIL = 'demo@stocksync.local';

$db = Database::getConnection();

try {
    $db->beginTransaction();

    $check = $db->prepare(
        "SELECT
            (SELECT COUNT(*) FROM businesses WHERE slug = :slug) AS business_count,
            (SELECT COUNT(*) FROM users WHERE email = :email) AS user_count"
    );

    $check->execute([
        'slug' => DEMO_SLUG,
        'email' => DEMO_EMAIL
    ]);

    $existing = $check->fetch();

    if ((int)$existing['business_count'] !== 0 ||
        (int)$existing['user_count'] !== 0) {
        throw new RuntimeException('Demo identifiers already exist. Nothing was created.');
    }

    $roles = $db->query(
        "SELECT id FROM roles WHERE name = 'manager'"
    )->fetchAll(PDO::FETCH_COLUMN);

    if (count($roles) !== 1) {
        throw new RuntimeException(
            'Expected exactly one manager role; found ' . count($roles) . '.'
        );
    }

    $role = (int)$roles[0];

    $business = $db->prepare(
        "INSERT INTO businesses
            (name, slug, email, currency, language, tax_rate)
         VALUES
            (:name, :slug, :email, 'USD', 'en', 0)"
    );

    $business->execute([
        'name' => 'StockSync Demo',
        'slug' => DEMO_SLUG,
        'email' => DEMO_EMAIL
    ]);

    $businessId = (int)$db->lastInsertId();

    $password = bin2hex(random_bytes(16));
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($passwordHash === false) {
        throw new RuntimeException('Could not securely hash the demo password.');
    }

    $user = $db->prepare(
        "INSERT INTO users
            (business_id, role_id, name, email, password, is_active)
         VALUES
            (:business_id, :role_id, 'StockSync Demo Manager',
             :email, :password, 1)"
    );

    $user->execute([
        'business_id' => $businessId,
        'role_id' => (int)$role,
        'email' => DEMO_EMAIL,
        'password' => $passwordHash
    ]);

    $credentialFile = '/root/stocksync-demo-credentials.txt';
    $credentialTempFile = null;
    $credentialFileCreated = false;

    if (file_exists($credentialFile)) {
        throw new RuntimeException(
            'Credential file already exists. Inspect it before running setup.'
        );
    }

    $credentialText =
        "StockSync Demo Login\n" .
        "Email: " . DEMO_EMAIL . "\n" .
        "Password: " . $password . "\n";

    $credentialTempFile = tempnam('/root', 'stocksync-demo-credentials-');

    if ($credentialTempFile === false) {
        throw new RuntimeException('Could not create temporary credential file.');
    }

    if (!chmod($credentialTempFile, 0600)) {
        throw new RuntimeException('Could not secure temporary credential file.');
    }

    $written = file_put_contents($credentialTempFile, $credentialText, LOCK_EX);

    if ($written !== strlen($credentialText)) {
        throw new RuntimeException('Could not write complete credentials.');
    }

    if (!chmod($credentialTempFile, 0600) ||
        (fileperms($credentialTempFile) & 0777) !== 0600) {
        throw new RuntimeException('Credential file permissions are not secure.');
    }

    if (!link($credentialTempFile, $credentialFile)) {
        throw new RuntimeException('Could not install credential file safely.');
    }

    if (!unlink($credentialTempFile)) {
        throw new RuntimeException('Could not remove temporary credential file.');
    }

    $credentialTempFile = null;
    $credentialFileCreated = true;

    $db->commit();

    echo "SUCCESS: Demo business and manager account created.\n";
    echo "Business ID: {$businessId}\n";
    echo "Credentials saved securely to {$credentialFile}\n";

} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    if (isset($credentialTempFile) && $credentialTempFile !== null &&
        file_exists($credentialTempFile)) {
        unlink($credentialTempFile);
    }

    if (!empty($credentialFileCreated) && isset($credentialFile) &&
        file_exists($credentialFile)) {
        unlink($credentialFile);
    }

    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
