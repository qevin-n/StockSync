<?php
declare(strict_types=1);

/**
 * StockSync Demo Reset
 *
 * Usage:
 *   php scripts/reset_demo.php --dry-run
 *   php scripts/reset_demo.php --execute
 *
 * Only the dedicated StockSync Demo business is affected.
 */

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
const LOCK_NAME = 'stocksync_demo_operations';

$mode = $argv[1] ?? '';

if (!in_array($mode, ['--dry-run', '--execute'], true)) {
    fwrite(STDERR, "Usage: php scripts/reset_demo.php --dry-run|--execute\n");
    exit(1);
}

$db = Database::getConnection();
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$lockAcquired = false;

$businessTables = [
    'purchases',
    'sales',
    'stock_movements',
    'currency_conversion_batches',
    'notifications',
    'activity_logs',
    'products',
    'categories',
    'suppliers',
    'customers'
];

try {
    // Prevent simultaneous seed/reset operations.
    $lock = $db->prepare('SELECT GET_LOCK(:lock_name, 10)');
    $lock->execute(['lock_name' => LOCK_NAME]);

    if ((int) $lock->fetchColumn() !== 1) {
        throw new RuntimeException('Could not acquire reset lock.');
    }

    $lockAcquired = true;

    // Find the demo business using its stable slug.
    $stmt = $db->prepare(
        'SELECT id, name, slug
         FROM businesses
         WHERE slug = :slug'
    );
    $stmt->execute(['slug' => DEMO_SLUG]);
    $businesses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($businesses) !== 1) {
        throw new RuntimeException(
            'Expected exactly one demo business. Reset aborted.'
        );
    }

    $business = $businesses[0];
    $businessId = (int) $business['id'];

    // Verify the dedicated demo manager.
    $stmt = $db->prepare(
        'SELECT u.id, u.email, u.is_active, r.name AS role_name
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.business_id = :business_id
           AND u.email = :email'
    );
    $stmt->execute([
        'business_id' => $businessId,
        'email' => DEMO_EMAIL
    ]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) !== 1) {
        throw new RuntimeException(
            'Expected exactly one demo manager. Reset aborted.'
        );
    }

    $demoUser = $users[0];
    $demoUserId = (int) $demoUser['id'];

    if ((int) $demoUser['is_active'] !== 1 ||
        $demoUser['role_name'] !== 'manager') {
        throw new RuntimeException(
            'Demo account is not an active manager. Reset aborted.'
        );
    }

    // Count records before any possible deletion.
    $counts = [];
    $total = 0;

    foreach ($businessTables as $table) {
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM `{$table}` WHERE business_id = :business_id"
        );
        $stmt->execute(['business_id' => $businessId]);

        $counts[$table] = (int) $stmt->fetchColumn();
        $total += $counts[$table];
    }

    $stmt = $db->prepare(
        'SELECT COUNT(*)
         FROM password_resets
         WHERE user_id = :user_id
           AND email = :email'
    );
    $stmt->execute([
        'user_id' => $demoUserId,
        'email' => DEMO_EMAIL
    ]);

    $counts['password_resets'] = (int) $stmt->fetchColumn();
    $total += $counts['password_resets'];

    echo "========================================\n";
    echo " StockSync Demo Reset\n";
    echo "========================================\n\n";

    echo "Mode: " . ($mode === '--dry-run' ? 'DRY RUN' : 'EXECUTE') . "\n";
    echo "Business: {$business['name']}\n";
    echo "Slug: {$business['slug']}\n";
    echo "Account: {$demoUser['email']}\n\n";

    echo "RECORD COUNTS\n";
    echo "----------------------------------------\n";

    foreach ($counts as $table => $count) {
        printf("%-32s %d\n", $table, $count);
    }

    echo "----------------------------------------\n";
    echo "Total records: {$total}\n\n";

    if ($mode === '--dry-run') {
        echo "DRY RUN COMPLETE. No records were changed.\n";
    } elseif ($total === 0) {
        echo "Demo business is already empty. Nothing to reset.\n";
    } else {
        echo "EXECUTION MODE: deleting demo-owned records only.\n";

        $db->beginTransaction();

        // Parent deletion cascades to purchase_items and sale_items.
        $deleteOrder = [
            'purchases',
            'sales',
            'stock_movements',
            'currency_conversion_batches',
            'notifications',
            'activity_logs',
            'products',
            'categories',
            'suppliers',
            'customers'
        ];

        foreach ($deleteOrder as $table) {
            $stmt = $db->prepare(
                "DELETE FROM `{$table}` WHERE business_id = :business_id"
            );
            $stmt->execute(['business_id' => $businessId]);

            printf("Deleted %-27s %d rows\n", $table, $stmt->rowCount());
        }

        // Remove only password-reset tokens belonging to this demo manager.
        $stmt = $db->prepare(
            'DELETE FROM password_resets
             WHERE user_id = :user_id
               AND email = :email'
        );
        $stmt->execute([
            'user_id' => $demoUserId,
            'email' => DEMO_EMAIL
        ]);

        printf("Deleted %-27s %d rows\n", 'password_resets', $stmt->rowCount());

        $db->commit();

        echo "\nRESET COMPLETED SUCCESSFULLY.\n";
        echo "Preserved: demo business, demo manager, global roles, and all other businesses.\n";
    }

} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    fwrite(STDERR, "\nRESET FAILED: {$e->getMessage()}\n");
    fwrite(STDERR, "Any active transaction was rolled back.\n");
    $exitCode = 1;

} finally {
    if ($lockAcquired) {
        $stmt = $db->prepare('SELECT RELEASE_LOCK(:lock_name)');
        $stmt->execute(['lock_name' => LOCK_NAME]);
    }
}

exit($exitCode ?? 0);
