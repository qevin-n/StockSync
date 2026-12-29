<?php
$pageTitle = t('purchase_report');
$breadcrumb = t('purchase_report');
$content = function () use ($summary, $dailyPurchases, $topSuppliers, $chartLabels, $chartData, $currency, $startDate, $endDate) {
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="/reports/purchases" class="d-flex gap-2">
        <input type="date" name="start_date" class="form-control form-control-sm" value="<?= e($startDate) ?>">
        <input type="date" name="end_date" class="form-control form-control-sm" value="<?= e($endDate) ?>">
        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('total_purchases')) ?></div><h5 class="fw-bold mb-0"><?= e(format_currency((float) ($summary['total_purchases'] ?? 0))) ?></h5></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('total_orders')) ?></div><h5 class="fw-bold mb-0"><?= number_format((int)($summary['total_orders'] ?? 0)) ?></h5></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted small"><?= e(t('total_items')) ?></div><h5 class="fw-bold mb-0"><?= number_format((int)($summary['total_items'] ?? 0)) ?></h5></div></div></div>
</div>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('daily_purchases')) ?></h6></div>
    <div class="card-body"><canvas id="purchaseReportChart" height="80"></canvas></div>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('top_suppliers')) ?></h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th class="small"><?= e(t('supplier')) ?></th><th class="small text-end"><?= e(t('total_orders')) ?></th><th class="small text-end"><?= e(t('total')) ?></th></tr></thead>
                    <tbody>
                        <?php foreach ($topSuppliers as $s): ?>
                        <tr><td class="small"><?= e($s['company_name']) ?></td><td class="small text-end"><?= $s['order_count'] ?></td><td class="small text-end"><?= e(format_currency((float) ($s['total_amount'] ?? 0))) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('purchaseReportChart'), {
        type: 'bar',
        data: { labels: <?= json_encode($chartLabels) ?>, datasets: [{ label: <?= json_encode(t('purchases')) ?>, data: <?= json_encode($chartData) ?>, backgroundColor: '#0ea5e9', borderRadius: 4 }] },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)' } }, x: { grid: { display: false } } } }
    });
});
</script>
<?php
};
require APP_ROOT . '/app/views/layouts/app.php';
