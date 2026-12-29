<?php
$pageTitle = t('products');
$breadcrumb = t('products');

$content = function () use ($products, $categories, $page, $search, $category, $status) {

    $query = [
        'search' => $search,
        'category' => $category,
        'status' => $status
    ];

    $query = array_filter($query, static fn($value) => $value !== '');

    $stockStatus = static function ($quantity, $minimum): array {
        $quantity = (int) $quantity;
        $minimum = (int) $minimum;

        if ($quantity <= 0) {
            return ['danger', 'Out of stock'];
        }

        if ($quantity <= $minimum) {
            return ['warning text-dark', 'Low stock'];
        }

        return ['success', 'In stock'];
    };
?>

<style>
.products-page {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.products-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.products-heading p {
    margin: .25rem 0 0;
    color: #64748b;
    font-size: .875rem;
}

.products-filter,
.products-table-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
}

.products-filter {
    padding: 1rem;
}

.products-filter form {
    display: grid;
    grid-template-columns: minmax(180px, 2fr) repeat(2, minmax(140px, 1fr)) auto auto;
    gap: .75rem;
    align-items: end;
}

.products-filter label {
    display: block;
    margin-bottom: .35rem;
    color: #475569;
    font-size: .75rem;
    font-weight: 600;
}

.products-table-card {
    overflow: hidden;
}

.products-table {
    margin: 0;
    min-width: 850px;
}

.products-table thead th {
    padding: .9rem 1rem;
    background: #f8fafc;
    color: #64748b;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .035em;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}

.products-table tbody td {
    padding: .85rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.products-table tbody tr:last-child td {
    border-bottom: 0;
}

.product-identity {
    display: flex;
    align-items: center;
    gap: .75rem;
    min-width: 190px;
}

.product-image,
.product-placeholder {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    border-radius: 9px;
    object-fit: cover;
}

.product-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #64748b;
}

.product-name {
    color: #0f172a;
    font-size: .875rem;
    font-weight: 600;
}

.product-meta {
    margin-top: 2px;
    color: #94a3b8;
    font-size: .75rem;
}

.product-stock {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    padding: .35rem .55rem;
    border-radius: 7px;
    font-size: .75rem;
    font-weight: 700;
}

.product-actions {
    display: flex;
    justify-content: flex-end;
    gap: .35rem;
}

.products-empty {
    padding: 3rem 1rem !important;
    text-align: center;
    color: #64748b;
}

.products-pagination {
    display: flex;
    justify-content: center;
    padding: 1rem;
    border-top: 1px solid #e2e8f0;
}

@media (max-width: 900px) {
    .products-filter form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .products-filter .search-field {
        grid-column: 1 / -1;
    }
}

@media (max-width: 520px) {
    .products-filter form {
        grid-template-columns: 1fr;
    }

    .products-filter .search-field {
        grid-column: auto;
    }

    .products-heading {
        align-items: stretch;
    }

    .products-heading .btn {
        width: 100%;
    }
}
</style>

<div class="products-page">

    <section class="products-heading">
        <div>
            <h5 class="mb-0 fw-bold"><?= e(t('products')) ?></h5>
            <p><?= e(t('manage_products_description')) ?></p>
        </div>

        <?php if (is_manager()): ?>
            <a href="/products/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                <?= e(t('add_product')) ?>
            </a>
        <?php endif; ?>
    </section>

    <section class="products-filter">
        <form method="GET" action="/products">

            <div class="search-field">
                <label for="product-search"><?= e(t('search_products')) ?></label>
                <input
                    type="search"
                    id="product-search"
                    name="search"
                    class="form-control"
                    placeholder="<?= e(t('search_products')) ?>"
                    value="<?= e($search) ?>"
                >
            </div>

            <div>
                <label for="product-category"><?= e(t('categories')) ?></label>
                <select id="product-category" name="category" class="form-select">
                    <option value=""><?= e(t('all_categories')) ?></option>
                    <?php foreach ($categories as $c): ?>
                        <option
                            value="<?= (int) $c['id'] ?>"
                            <?= (string) $category === (string) $c['id'] ? 'selected' : '' ?>
                        >
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="product-status"><?= e(t('all_status')) ?></label>
                <select id="product-status" name="status" class="form-select">
                    <option value=""><?= e(t('all_status')) ?></option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>
                        <?= e(t('active')) ?>
                    </option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>
                        <?= e(t('inactive')) ?>
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>
                <?= e(t('search')) ?>
            </button>

            <a href="/products" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                <?= e(t('reset')) ?>
            </a>

        </form>
    </section>

    <section class="products-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle products-table">

                <thead>
                    <tr>
                        <th><?= e(t('product')) ?></th>
                        <th><?= e(t('sku')) ?></th>
                        <th><?= e(t('categories')) ?></th>
                        <th class="text-end"><?= e(t('stock')) ?></th>
                        <th class="text-end"><?= e(t('price')) ?></th>
                        <th><?= e(t('all_status')) ?></th>
                        <th class="text-end"><?= e(t('actions')) ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products['data'] as $p): ?>
                        <?php
                            [$stockColor, $stockLabel] = $stockStatus(
                                $p['stock_quantity'],
                                $p['minimum_stock'] ?? 0
                            );
                        ?>

                        <tr>
                            <td>
                                <div class="product-identity">
                                    <?php if (!empty($p['image'])): ?>
                                        <img
                                            src="/uploads/<?= e($p['image']) ?>"
                                            alt=""
                                            class="product-image"
                                        >
                                    <?php else: ?>
                                        <div class="product-placeholder">
                                            <i class="bi bi-box-seam"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <div class="product-name"><?= e($p['name']) ?></div>
                                        <div class="product-meta">
                                            <?= e($p['barcode'] ?? '') ?>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="small font-monospace">
                                <?= e($p['sku']) ?>
                            </td>

                            <td class="small">
                                <?= e($p['category_name'] ?? '-') ?>
                            </td>

                            <td class="text-end">
                                <span class="product-stock bg-<?= $stockColor ?>">
                                    <?= number_format((int) $p['stock_quantity']) ?>
                                </span>
                            </td>

                            <td class="text-end fw-semibold small">
                                <?= e(format_currency((float) $p['selling_price'])) ?>
                            </td>

                            <td>
                                <span class="badge bg-<?= $p['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= e(t($p['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <div class="product-actions">

                                    <a
                                        href="/products/<?= (int) $p['id'] ?>"
                                        class="btn btn-sm btn-outline-info"
                                        title="View product"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <?php if (is_manager()): ?>
                                        <a
                                            href="/products/<?= (int) $p['id'] ?>/edit"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit product"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (is_admin()): ?>
                                        <form
                                            method="POST"
                                            action="/products/<?= (int) $p['id'] ?>/delete"
                                            onsubmit="return confirm('<?= e(t('delete_product')) ?>');"
                                        >
                                            <?= csrf_field() ?>
                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete product"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($products['data'])): ?>
                        <tr>
                            <td colspan="7" class="products-empty">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <?= e(t('no_products_found')) ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

        <?php if ($products['total_pages'] > 1): ?>
            <div class="products-pagination">
                <?= pagination(
                    $products['total_pages'],
                    $products['current_page'],
                    $products['total'],
                    function ($p) use ($query) {
                        $query['page'] = $p;
                        return '/products?' . http_build_query($query);
                    }
                ) ?>
            </div>
        <?php endif; ?>

    </section>

</div>

<?php
};

require APP_ROOT . '/app/views/layouts/app.php';
