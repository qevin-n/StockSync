<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\StockMovement;
use App\Models\Category;
use App\Middleware\AuthMiddleware;

class ReportController {
    public function index(): void {
        AuthMiddleware::requireManager();
        $businessId = (int) $_SESSION['business_id'];

        $start = $_GET['start_date'] ?? date('Y-m-01');
        $end = $_GET['end_date'] ?? today();

        $saleModel = new Sale();
        $purchaseModel = new Purchase();
        $productModel = new Product();

        $totalSales = $saleModel->getTotalSales($businessId, $start, $end);
        $totalPurchases = $purchaseModel->getTotalPurchases($businessId, $start, $end);
        $profit = $totalSales - $totalPurchases;

        $salesByDate = $saleModel->getSalesByDate($businessId, $start, $end);
        $topProducts = $productModel->getTopSelling($businessId, 10, $start, $end);
        $lowStock = $productModel->getLowStock($businessId);
        $salesByCategory = $productModel->getSalesByCategory($businessId, $start, $end);

        $chartLabels = [];
        $chartValues = [];
        $period = new \DatePeriod(new \DateTime($start), new \DateInterval('P1D'), (new \DateTime($end))->modify('+1 day'));
        foreach ($period as $date) {
            $d = $date->format('Y-m-d');
            $chartLabels[] = $date->format('M d');
            $chartValues[$d] = 0;
        }
        foreach ($salesByDate as $row) {
            $chartValues[$row['date']] = (float) $row['total'];
        }

        $categoryData = [];
        foreach ($salesByCategory as $row) {
            $categoryData['labels'][] = $row['category_name'] ?? 'Uncategorized';
            $categoryData['values'][] = (float) ($row['total'] ?? $row['total_sales'] ?? 0);
        }

        require APP_ROOT . '/app/views/reports/index.php';
    }

    public function sales(): void {
        AuthMiddleware::requireManager();

        $businessId = (int) $_SESSION['business_id'];
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? today();
        $page = (int) ($_GET['page'] ?? 1);

        $saleModel = new Sale();
        $productModel = new Product();

        $sales = $saleModel->getAllWithRelations(
            $businessId, $page, 50, '', '', $startDate, $endDate
        );

        $summary = $saleModel->getReportSummary(
            $businessId, $startDate, $endDate
        );

        $dailySales = $saleModel->getSalesByDate(
            $businessId, $startDate, $endDate
        );

        $topProducts = $productModel->getTopSelling(
            $businessId, 10, $startDate, $endDate
        );

        $salesByCategory = $productModel->getSalesByCategory(
            $businessId, $startDate, $endDate
        );

        $chartLabels = [];
        $chartValues = [];

        $period = new \DatePeriod(
            new \DateTime($startDate),
            new \DateInterval('P1D'),
            (new \DateTime($endDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $day = $date->format('Y-m-d');
            $chartLabels[] = $date->format('M d');
            $chartValues[$day] = 0;
        }

        foreach ($dailySales as $row) {
            $day = $row['date'];
            if (array_key_exists($day, $chartValues)) {
                $chartValues[$day] = (float) $row['total'];
            }
        }

        $chartData = array_values($chartValues);

        $currentUser = (new \App\Models\User())->findByIdWithRole(
            (int) ($_SESSION['user_id'] ?? 0)
        );
        $currency = $currentUser['currency'] ?? '$';

        require APP_ROOT . '/app/views/reports/sales.php';
    }

    public function purchases(): void {
        AuthMiddleware::requireManager();

        $businessId = (int) $_SESSION['business_id'];
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? today();

        $purchaseModel = new Purchase();

        $summary = $purchaseModel->getReportSummary($businessId, $startDate, $endDate);
        $dailyPurchases = $purchaseModel->getDailyPurchases($businessId, $startDate, $endDate);
        $topSuppliers = $purchaseModel->getTopSuppliers($businessId, $startDate, $endDate);

        $chartLabels = [];
        $chartValues = [];

        $period = new \DatePeriod(
            new \DateTime($startDate),
            new \DateInterval('P1D'),
            (new \DateTime($endDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $day = $date->format('Y-m-d');
            $chartLabels[] = $date->format('M d');
            $chartValues[$day] = 0;
        }

        foreach ($dailyPurchases as $row) {
            $day = $row['purchase_date'];
            if (array_key_exists($day, $chartValues)) {
                $chartValues[$day] = (float) $row['total_amount'];
            }
        }

        $chartData = array_values($chartValues);

        $currentUser = (new \App\Models\User())->findByIdWithRole(
            (int) ($_SESSION['user_id'] ?? 0)
        );
        $currency = $currentUser['currency'] ?? '$';

        require APP_ROOT . '/app/views/reports/purchases.php';
    }

    public function stock(): void {
        AuthMiddleware::requireManager();
        $businessId = (int) $_SESSION['business_id'];

        $productModel = new Product();
        $summary = $productModel->getStockReportSummary($businessId);
        $lowStock = $productModel->getLowStock($businessId);
        $stockValuation = $productModel->getTotalValue($businessId);

        $movementResult = (new StockMovement())->getAllWithRelations(
            $businessId,
            1,
            8
        );

        $recentMovements = array_map(function (array $movement): array {
            $movement['type'] = match ($movement['type']) {
                'in' => 'purchase',
                'out' => 'sale',
                default => 'adjustment'
            };

            return $movement;
        }, $movementResult['items'] ?? []);

        require APP_ROOT . '/app/views/reports/stock.php';
    }
}
