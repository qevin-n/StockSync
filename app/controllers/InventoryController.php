<?php
namespace App\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Middleware\AuthMiddleware;

class InventoryController {
    public function index(): void {
        AuthMiddleware::requireStaff();
        $businessId = (int) $_SESSION['business_id'];
        $page = (int) ($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $status = $_GET['status'] ?? '';

        $productModel = new Product();
        $products = $productModel->getAllWithRelations($businessId, $page, 20, $search, $category, $status);
        $categories = (new Category())->findByBusiness($businessId);
        $inventoryStats = $productModel->getInventoryStats($businessId);

        $lowStock = $inventoryStats['low_stock'] ?? 0;
        $outOfStock = $inventoryStats['out_of_stock'] ?? 0;
        $productFilter = $search;

        require APP_ROOT . '/app/views/inventory/index.php';
    }

    public function stockMovements(): void {
        AuthMiddleware::requireStaff();
        $businessId = (int) $_SESSION['business_id'];
        $page = (int) ($_GET['page'] ?? 1);
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';

        $movements = (new StockMovement())->getAllWithRelations($businessId, $page, 20, $search, $type);
        require APP_ROOT . '/app/views/inventory/stock_movements.php';
    }

    public function adjust(int $id): void {
        AuthMiddleware::requireManager();
        $businessId = (int) $_SESSION['business_id'];
        $userId = (int) $_SESSION['user_id'];

        $productModel = new Product();
        $product = $productModel->findByIdAndBusiness($id, $businessId);
        if (!$product) {
            flash_message('error', 'Product not found.');
            redirect('/inventory');
        }

        if (!validate_csrf()) {
            flash_message('error', 'Invalid request.');
            redirect('/inventory');
        }

        $prevQty = (int) $product['stock_quantity'];
        $type = $_POST['type'] ?? '';
        $adjustmentQty = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

        if (!in_array($type, ['in', 'out'], true) || $adjustmentQty === false || $adjustmentQty < 1) {
            flash_message('error', 'Invalid stock adjustment.');
            redirect('/inventory');
        }

        $newQty = $type === 'in'
            ? $prevQty + $adjustmentQty
            : $prevQty - $adjustmentQty;

        if ($newQty < 0) {
            flash_message('error', 'Cannot remove more stock than is available.');
            redirect('/inventory');
        }

        $diff = $newQty - $prevQty;

        if ($diff === 0) {
            flash_message('info', 'Stock quantity is unchanged.');
            redirect('/inventory');
        }

        try {
            if (!$productModel->beginTransaction()) {
                throw new \RuntimeException('Could not start inventory adjustment.');
            }

            if (!$productModel->setStock($id, $newQty, $businessId, $prevQty)) {
                throw new \RuntimeException('Stock could not be updated. Please refresh and try again.');
            }

            (new StockMovement())->log($businessId, $id, $userId, 'adjustment', $diff, $prevQty, $newQty, 'product', $id, trim($_POST['reason'] ?? 'Manual adjustment'));
            (new ActivityLog())->log($businessId, $userId, 'adjust', 'inventory', $id, 'Adjusted stock for "' . $product['name'] . '" from ' . $prevQty . ' to ' . $newQty);

            if ($newQty <= $product['minimum_stock'] && $newQty > 0) {
                (new Notification())->createNotification($businessId, $userId, 'low_stock', 'Low Stock Alert', 'Product "' . $product['name'] . '" is running low. Current stock: ' . $newQty);
            } elseif ($newQty === 0) {
                (new Notification())->createNotification($businessId, $userId, 'out_of_stock', 'Out of Stock', 'Product "' . $product['name'] . '" is out of stock.');
            }

            if (!$productModel->commit()) {
                throw new \RuntimeException('Could not commit inventory adjustment.');
            }
        } catch (\Throwable $e) {
            if ($productModel->inTransaction()) {
                $productModel->rollBack();
            }

            error_log('Inventory adjustment failed: ' . $e->getMessage());
            flash_message('error', 'Stock adjustment failed. Please try again.');
            redirect('/inventory');
        }

        flash_message('success', 'Stock adjusted successfully.');
        redirect('/inventory');
    }
}
