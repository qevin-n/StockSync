<?php
$pageTitle = t('stock_movements_title');
$breadcrumb = t('stock_movements_title');
$content = function () use ($movements, $page, $search) {
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <form method="GET" action="/inventory/stock-movements" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="<?= e(t('search_reference_product')) ?>" value="<?= e($search) ?>">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="/inventory" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> <?= e(t('back_inventory')) ?></a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th class="small fw-semibold"><?= e(t('date')) ?></th><th class="small fw-semibold"><?= e(t('product')) ?></th><th class="small fw-semibold"><?= e(t('type')) ?></th><th class="small fw-semibold text-end"><?= e(t('quantity')) ?></th><th class="small fw-semibold"><?= e(t('reference')) ?></th><th class="small fw-semibold"><?= e(t('user')) ?></th></tr>
            </thead>
            <tbody>
                <?php foreach ($movements['data'] as $m): ?>
                <tr>
                    <td class="small"><?= format_date($m['created_at']) ?></td>
                    <td class="small fw-medium"><?= e($m['product_name'] ?? '-') ?></td>
                    <td class="small"><span class="badge bg-<?= $m['type'] === 'in' ? 'success' : ($m['type'] === 'out' ? 'danger' : 'warning') ?>"><?= e($m['type'] === 'in' ? t('stock_in') : ($m['type'] === 'out' ? t('stock_out') : ucfirst($m['type']))) ?></span></td>
                    <td class="small text-end fw-medium <?= ($m['type'] === 'adjustment' ? (int) $m['quantity'] < 0 : $m['type'] === 'out') ? 'text-danger' : 'text-success' ?>">
                        <?= sprintf('%+d', $m['type'] === 'adjustment' ? (int) $m['quantity'] : ($m['type'] === 'out' ? -abs((int) $m['quantity']) : abs((int) $m['quantity']))) ?>
                    </td>
                    <td class="small"><?= !empty($m['reference_type']) ? e(ucfirst($m['reference_type']) . (!empty($m['reference_id']) ? ' #' . $m['reference_id'] : '')) : '-' ?></td>
                    <td class="small"><?= e($m['user_name'] ?? 'System') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($movements['data'])): ?>
                <tr><td colspan="6" class="text-center text-muted py-4"><?= e(t('no_stock_movements')) ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($movements['total_pages'] > 1): ?>
    <div class="card-footer bg-white d-flex justify-content-center">
        <?= pagination($movements['total_pages'], $movements['current_page'], $movements['total'], function($p) { return '/inventory/stock-movements?page=' . $p; }) ?>
    </div>
    <?php endif; ?>
</div>
<?php
};
require APP_ROOT . '/app/views/layouts/app.php';
