<?php
$pageTitle = t('stock_report');
$breadcrumb = t('stock_report');
$content = function () use ($summary, $lowStock, $stockValuation, $recentMovements) {
?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('total_products')) ?></div><h5 class="fw-bold mb-0"><?= number_format((int)($summary['total_products'] ?? 0)) ?></h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('stock_value')) ?></div><h5 class="fw-bold mb-0"><?= e(format_currency((float) ($summary['stock_value'] ?? 0))) ?></h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('low_stock_items')) ?></div><h5 class="fw-bold mb-0 text-danger"><?= number_format((int)($summary['low_stock_count'] ?? 0)) ?></h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('movements_today')) ?></div><h5 class="fw-bold mb-0"><?= number_format((int)($summary['movements_today'] ?? 0)) ?></h5></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('low_stock_alerts')) ?></h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th class="small"><?= e(t('product')) ?></th><th class="small text-end"><?= e(t('stock')) ?></th><th class="small text-end"><?= e(t('minimum')) ?></th></tr></thead>
                    <tbody>
                        <?php foreach ($lowStock as $p): ?>
                        <tr><td class="small"><?= e($p['name']) ?></td><td class="small text-end text-danger fw-medium"><?= $p['quantity'] ?></td><td class="small text-end"><?= $p['min_stock_level'] ?></td></tr>
                        <?php endforeach; ?>
                        <?php if (empty($lowStock)): ?><tr><td colspan="3" class="text-center text-muted py-3"><?= e(t('all_stock_healthy')) ?></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('recent_stock_movements')) ?></h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th class="small"><?= e(t('product')) ?></th><th class="small text-end"><?= e(t('qty')) ?></th><th class="small"><?= e(t('type')) ?></th><th class="small"><?= e(t('date')) ?></th></tr></thead>
                    <tbody>
                        <?php foreach ($recentMovements as $m): ?>
                        <tr>
                            <td class="small"><?= e($m['product_name'] ?? t('na')) ?></td>
                            <td class="small text-end fw-medium <?= ((int) $m['quantity'] < 0 || $m['type'] === 'sale') ? 'text-danger' : 'text-success' ?>">
                                <?= sprintf('%+d', $m['type'] === 'adjustment' ? (int) $m['quantity'] : ($m['type'] === 'sale' ? -abs((int) $m['quantity']) : abs((int) $m['quantity']))) ?>
                            </td>
                            <td class="small"><span class="badge bg-<?= $m['type'] === 'purchase' ? 'info' : ($m['type'] === 'sale' ? 'success' : 'warning text-dark') ?>"><?= ucfirst($m['type']) ?></span></td>
                            <td class="small"><?= format_date($m['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
};
require APP_ROOT . '/app/views/layouts/app.php';
