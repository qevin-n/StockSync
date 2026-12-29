<?php
namespace App\Controllers;

use App\Config\Database;
use App\Models\Business;
use App\Middleware\AuthMiddleware;

class CurrencyController {
    public function index(): void {
        AuthMiddleware::requireAdmin();

        $businessId = (int) ($_SESSION['business_id'] ?? 0);

        if ($businessId <= 0) {
            flash_message('error', 'Invalid business session.');
            redirect('/dashboard');
            return;
        }

        $business = (new Business())->findById($businessId);

        if (!$business) {
            flash_message('error', 'Business not found.');
            redirect('/dashboard');
            return;
        }

        $business['currency'] = strtoupper(trim($business['currency'] ?? 'USD'));

        if ($business['currency'] === '$') {
            $business['currency'] = 'USD';
        }

        $db = Database::getConnection();

        $stmt = $db->prepare(
            "SELECT id, from_currency, to_currency, exchange_rate,
                    rate_source, status, created_at, completed_at
             FROM currency_conversion_batches
             WHERE business_id = ?
             ORDER BY id DESC
             LIMIT 10"
        );

        $stmt->execute([$businessId]);
        $conversionBatches = $stmt->fetchAll();

        require APP_ROOT . '/app/views/settings/currency.php';
    }
}
