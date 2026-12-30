<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI access only.\n");
}

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/config/config.php';
require_once dirname(__DIR__) . '/app/config/database.php';

use App\Config\Database;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;

$db = Database::getConnection();

$lockName = 'stocksync_demo_operations';
$lockAcquired = false;

try {
    $lock = $db->prepare('SELECT GET_LOCK(:lock_name, 10)');
    $lock->execute(['lock_name' => $lockName]);

    if ((int) $lock->fetchColumn() !== 1) {
        throw new RuntimeException('Could not acquire the demo seed lock.');
    }

    $lockAcquired = true;

    // Identify the demo business by its stable slug.
    $stmt = $db->prepare(
        "SELECT id FROM businesses WHERE slug = :slug LIMIT 2"
    );
    $stmt->execute(['slug' => 'stocksync-demo']);
    $businesses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($businesses) !== 1) {
        throw new RuntimeException(
            'Expected exactly one StockSync Demo business.'
        );
    }

    $businessId = (int) $businesses[0]['id'];

    // Identify exactly one active manager belonging to this business.
    $stmt = $db->prepare("
        SELECT u.id
        FROM users u
        INNER JOIN roles r ON r.id = u.role_id
        WHERE u.email = :email
          AND u.business_id = :business_id
          AND u.is_active = 1
          AND r.name = 'manager'
        LIMIT 2
    ");
    $stmt->execute([
        'email' => 'demo@stocksync.local',
        'business_id' => $businessId
    ]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) !== 1) {
        throw new RuntimeException(
            'Expected exactly one active demo manager.'
        );
    }

    $userId = (int) $users[0]['id'];

    // Never add duplicate sample data.
    $protectedTables = [
        'categories',
        'suppliers',
        'customers',
        'products',
        'purchases',
        'sales'
    ];

    foreach ($protectedTables as $table) {
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM {$table} WHERE business_id = :business_id"
        );
        $stmt->execute(['business_id' => $businessId]);

        if ((int) $stmt->fetchColumn() !== 0) {
            throw new RuntimeException(
                "Demo business already contains records in {$table}. Seeding stopped."
            );
        }
    }

    $db->beginTransaction();

    $categoryModel = new Category();
    $supplierModel = new Supplier();
    $customerModel = new Customer();
    $productModel = new Product();
    $purchaseModel = new Purchase();
    $saleModel = new Sale();
    $movementModel = new StockMovement();

    // Categories.
    $categoryIds = [];

    foreach (['Computers', 'Networking', 'Accessories'] as $name) {
        $categoryIds[$name] = $categoryModel->create([
            'business_id' => $businessId,
            'name' => $name,
            'description' => 'Demo inventory category'
        ]);
    }

    // Suppliers.
    $supplierIds = [];

    $suppliers = [
        [
            'company_name' => 'TechSource Distribution',
            'contact_person' => 'Alex Morgan',
            'email' => 'sales@techsource.example',
            'phone' => '+250 788 100 101',
            'address' => 'Kigali, Rwanda',
            'status' => 'active'
        ],
        [
            'company_name' => 'Network Supply Co.',
            'contact_person' => 'Jordan Lee',
            'email' => 'orders@networksupply.example',
            'phone' => '+250 788 100 102',
            'address' => 'Kigali, Rwanda',
            'status' => 'active'
        ]
    ];

    foreach ($suppliers as $supplier) {
        $supplier['business_id'] = $businessId;
        $supplierIds[] = $supplierModel->create($supplier);
    }

    // Customers.
    $customerIds = [];

    $customers = [
        ['name' => 'Kigali Office Solutions', 'email' => 'office@example.test'],
        ['name' => 'Bright Future School', 'email' => 'school@example.test'],
        ['name' => 'Urban Tech Services', 'email' => 'urban@example.test'],
        ['name' => 'Green Valley Enterprises', 'email' => 'green@example.test']
    ];

    foreach ($customers as $customer) {
        $customer['business_id'] = $businessId;
        $customerIds[] = $customerModel->create($customer);
    }

    // Products start at zero. Stock is added through received purchases.
    $productDefinitions = [
        [
            'sku' => 'DEMO-LAP-001',
            'name' => 'Business Laptop 14-inch',
            'category' => 'Computers',
            'supplier' => 0,
            'unit' => 'piece',
            'purchase_price' => 450,
            'selling_price' => 599,
            'min_stock_level' => 2
        ],
        [
            'sku' => 'DEMO-ROU-001',
            'name' => 'Dual-Band Wi-Fi Router',
            'category' => 'Networking',
            'supplier' => 1,
            'unit' => 'piece',
            'purchase_price' => 35,
            'selling_price' => 59,
            'min_stock_level' => 4
        ],
        [
            'sku' => 'DEMO-SWI-001',
            'name' => '8-Port Gigabit Switch',
            'category' => 'Networking',
            'supplier' => 1,
            'unit' => 'piece',
            'purchase_price' => 55,
            'selling_price' => 89,
            'min_stock_level' => 3
        ],
        [
            'sku' => 'DEMO-CAB-001',
            'name' => 'Cat6 Ethernet Cable',
            'category' => 'Networking',
            'supplier' => 1,
            'unit' => 'piece',
            'purchase_price' => 4,
            'selling_price' => 8,
            'min_stock_level' => 5
        ],
        [
            'sku' => 'DEMO-ADA-001',
            'name' => 'USB-C Multiport Adapter',
            'category' => 'Accessories',
            'supplier' => 0,
            'unit' => 'piece',
            'purchase_price' => 8,
            'selling_price' => 15,
            'min_stock_level' => 4
        ],
        [
            'sku' => 'DEMO-SSD-001',
            'name' => '500GB Solid State Drive',
            'category' => 'Computers',
            'supplier' => 0,
            'unit' => 'piece',
            'purchase_price' => 35,
            'selling_price' => 59,
            'min_stock_level' => 3
        ],
        [
            'sku' => 'DEMO-KEY-001',
            'name' => 'USB Keyboard',
            'category' => 'Accessories',
            'supplier' => 0,
            'unit' => 'piece',
            'purchase_price' => 12,
            'selling_price' => 22,
            'min_stock_level' => 3
        ],
        [
            'sku' => 'DEMO-MOU-001',
            'name' => 'Wireless Optical Mouse',
            'category' => 'Accessories',
            'supplier' => 0,
            'unit' => 'piece',
            'purchase_price' => 6,
            'selling_price' => 12,
            'min_stock_level' => 5
        ]
    ];

    $products = [];

    foreach ($productDefinitions as $definition) {
        $supplierIndex = $definition['supplier'];

        $products[$definition['sku']] = [
            'id' => $productModel->create([
                'business_id' => $businessId,
                'category_id' => $categoryIds[$definition['category']],
                'supplier_id' => $supplierIds[$supplierIndex],
                'sku' => $definition['sku'],
                'name' => $definition['name'],
                'description' => 'StockSync demonstration product',
                'unit' => $definition['unit'],
                'purchase_price' => $definition['purchase_price'],
                'selling_price' => $definition['selling_price'],
                'quantity' => 0,
                'min_stock_level' => $definition['min_stock_level'],
                'status' => 'active'
            ]),
            'cost' => $definition['purchase_price'],
            'price' => $definition['selling_price']
        ];
    }

    // Create a received purchase and apply its stock movements.
    $createPurchase = function (
        string $number,
        int $supplierId,
        int $daysAgo,
        array $lines
    ) use (
        $purchaseModel,
        $productModel,
        $movementModel,
        $businessId,
        $userId
    ): void {
        $items = [];
        $total = 0.0;

        foreach ($lines as $line) {
            $lineTotal = round($line['quantity'] * $line['unit_price'], 2);
            $total += $lineTotal;

            $items[] = [
                'product_id' => $line['product_id'],
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'total_price' => $lineTotal
            ];
        }

        $purchaseId = $purchaseModel->createPurchase([
            'business_id' => $businessId,
            'supplier_id' => $supplierId,
            'purchase_number' => $number,
            'purchase_date' => date('Y-m-d', strtotime("-{$daysAgo} days")),
            'total_amount' => $total,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'final_amount' => $total,
            'status' => 'received',
            'notes' => 'Demo sample purchase',
            'created_by' => $userId
        ], $items);

        foreach ($lines as $line) {
            $productId = $line['product_id'];
            $quantity = $line['quantity'];

            $product = $productModel->findByIdAndBusiness(
                $productId,
                $businessId
            );

            $previous = (int) $product['stock_quantity'];

            if (!$productModel->changeStockForBusiness(
                $productId,
                $businessId,
                $quantity
            )) {
                throw new RuntimeException('Could not apply purchase stock.');
            }

            $movementModel->log(
                $businessId,
                $productId,
                $userId,
                'purchase',
                $quantity,
                $previous,
                $previous + $quantity,
                'purchase',
                $purchaseId,
                "Demo purchase {$number}"
            );
        }
    };

    $purchaseOne = [
        ['sku' => 'DEMO-ROU-001', 'quantity' => 12],
        ['sku' => 'DEMO-SWI-001', 'quantity' => 8],
        ['sku' => 'DEMO-CAB-001', 'quantity' => 20]
    ];

    $lines = [];
    foreach ($purchaseOne as $line) {
        $lines[] = [
            'product_id' => $products[$line['sku']]['id'],
            'quantity' => $line['quantity'],
            'unit_price' => $products[$line['sku']]['cost']
        ];
    }

    $createPurchase(
        'DEMO-PUR-001',
        $supplierIds[1],
        30,
        $lines
    );

    $purchaseTwo = [
        ['sku' => 'DEMO-LAP-001', 'quantity' => 6],
        ['sku' => 'DEMO-ADA-001', 'quantity' => 3],
        ['sku' => 'DEMO-SSD-001', 'quantity' => 2],
        ['sku' => 'DEMO-KEY-001', 'quantity' => 10],
        ['sku' => 'DEMO-MOU-001', 'quantity' => 15]
    ];

    $lines = [];
    foreach ($purchaseTwo as $line) {
        $lines[] = [
            'product_id' => $products[$line['sku']]['id'],
            'quantity' => $line['quantity'],
            'unit_price' => $products[$line['sku']]['cost']
        ];
    }

    $createPurchase(
        'DEMO-PUR-002',
        $supplierIds[0],
        20,
        $lines
    );

    // Create completed sales and apply matching stock movements.
    $createSale = function (
        string $number,
        int $customerId,
        int $daysAgo,
        array $lines
    ) use (
        $saleModel,
        $productModel,
        $movementModel,
        $businessId,
        $userId
    ): void {
        $items = [];
        $total = 0.0;

        foreach ($lines as $line) {
            $lineTotal = round($line['quantity'] * $line['unit_price'], 2);
            $total += $lineTotal;

            $items[] = [
                'product_id' => $line['product_id'],
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'total_price' => $lineTotal
            ];
        }

        $saleId = $saleModel->createSale([
            'business_id' => $businessId,
            'customer_id' => $customerId,
            'sale_number' => $number,
            'sale_date' => date('Y-m-d', strtotime("-{$daysAgo} days")),
            'total_amount' => $total,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'final_amount' => $total,
            'status' => 'completed',
            'payment_status' => 'paid',
            'notes' => 'Demo sample sale',
            'created_by' => $userId
        ], $items);

        foreach ($lines as $line) {
            $productId = $line['product_id'];
            $quantity = $line['quantity'];

            $product = $productModel->findByIdAndBusiness(
                $productId,
                $businessId
            );

            $previous = (int) $product['stock_quantity'];

            if (!$productModel->changeStockForBusiness(
                $productId,
                $businessId,
                -$quantity
            )) {
                throw new RuntimeException('Could not apply sale stock.');
            }

            $movementModel->log(
                $businessId,
                $productId,
                $userId,
                'sale',
                $quantity,
                $previous,
                $previous - $quantity,
                'sale',
                $saleId,
                "Demo sale {$number}"
            );
        }
    };

    $saleDefinitions = [
        [
            'number' => 'DEMO-SAL-001',
            'customer' => 0,
            'days' => 1,
            'items' => [
                ['sku' => 'DEMO-LAP-001', 'quantity' => 1],
                ['sku' => 'DEMO-ROU-001', 'quantity' => 2]
            ]
        ],
        [
            'number' => 'DEMO-SAL-002',
            'customer' => 1,
            'days' => 4,
            'items' => [
                ['sku' => 'DEMO-ADA-001', 'quantity' => 1],
                ['sku' => 'DEMO-SSD-001', 'quantity' => 1]
            ]
        ],
        [
            'number' => 'DEMO-SAL-003',
            'customer' => 2,
            'days' => 8,
            'items' => [
                ['sku' => 'DEMO-CAB-001', 'quantity' => 5],
                ['sku' => 'DEMO-MOU-001', 'quantity' => 3],
                ['sku' => 'DEMO-KEY-001', 'quantity' => 2]
            ]
        ]
    ];

    foreach ($saleDefinitions as $definition) {
        $lines = [];

        foreach ($definition['items'] as $line) {
            $lines[] = [
                'product_id' => $products[$line['sku']]['id'],
                'quantity' => $line['quantity'],
                'unit_price' => $products[$line['sku']]['price']
            ];
        }

        $createSale(
            $definition['number'],
            $customerIds[$definition['customer']],
            $definition['days'],
            $lines
        );
    }

    $db->commit();

    echo "Demo sample data created successfully.\n";
    echo "Business: StockSync Demo\n";
    echo "Categories: 3\n";
    echo "Suppliers: 2\n";
    echo "Customers: 4\n";
    echo "Products: 8\n";
    echo "Purchases: 2 received\n";
    echo "Sales: 3 completed and paid\n";
    echo "Stock movements: created alongside purchases and sales\n";

} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    fwrite(STDERR, "Demo seeding failed: {$e->getMessage()}\n");
    $exitCode = 1;

} finally {
    if ($lockAcquired) {
        $release = $db->prepare('SELECT RELEASE_LOCK(:lock_name)');
        $release->execute(['lock_name' => $lockName]);
    }
}

exit($exitCode ?? 0);
