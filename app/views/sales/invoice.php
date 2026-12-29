<?php
$pageTitle = t('invoice') . ' ' . e($sale['invoice_number']);
$breadcrumb = t('sales_invoice');

$content = function () use ($sale, $items, $currency) {
    $grandTotal = (float) ($sale['final_amount'] ?? $sale['total_amount'] ?? 0);
?>
<style>
@media print {
    .no-print, .app-sidebar, .sidebar, .navbar, .app-header, footer {
        display: none !important;
    }
    body, .main-content, .content-wrapper {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .invoice-card {
        border: 0 !important;
        box-shadow: none !important;
    }
}
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <a href="/sales/<?= (int) $sale['id'] ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> <?= e(t('back_to_sale')) ?>
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bi bi-printer me-1"></i> <?= e(t('print_invoice')) ?>
        </button>
    </div>

    <div class="card border-0 shadow-sm invoice-card">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h3 class="fw-bold mb-1"><?= e(t('invoice')) ?></h3>
                    <p class="text-muted mb-0"><?= e(t('sales_invoice')) ?></p>
                </div>
                <div class="text-end">
                    <h5 class="fw-bold mb-1"><?= e($sale['invoice_number']) ?></h5>
                    <div class="small text-muted"><?= e(t('date')) ?>: <?= format_date($sale['sale_date']) ?></div>
                    <span class="badge bg-<?= $sale['status'] === 'completed' ? 'success' : ($sale['status'] === 'pending' ? 'warning text-dark' : 'danger') ?> mt-2">
                        <?= e(t($sale['status'])) ?>
                    </span>
                </div>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="small fw-bold text-muted"><?= e(t('bill_to')) ?></h6>
                    <p class="fw-semibold mb-1"><?= e($sale['customer_name'] ?? t('walk_in_customer')) ?></p>
                    <?php if (!empty($sale['customer_address'])): ?>
                        <p class="small text-muted mb-1"><?= nl2br(e($sale['customer_address'])) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($sale['customer_phone'])): ?>
                        <p class="small text-muted mb-1"><?= e($sale['customer_phone']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($sale['customer_email'])): ?>
                        <p class="small text-muted mb-1"><?= e($sale['customer_email']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <h6 class="small fw-bold text-muted"><?= e(t('invoice_details')) ?></h6>
                    <p class="small mb-1"><?= e(t('invoice')) ?>: <?= e($sale['invoice_number']) ?></p>
                    <p class="small mb-1">Date: <?= format_date($sale['sale_date']) ?></p>
                    <p class="small mb-1"><?= e(t('status')) ?>: <?= e(ucfirst($sale['status'])) ?></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th><?= e(t('item')) ?></th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div class="fw-medium"><?= e($item['product_name']) ?></div>
                                <?php if (!empty($item['sku'])): ?>
                                    <small class="text-muted"><?= e($item['sku']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-end"><?= e(format_currency((float) $item['unit_price'])) ?></td>
                            <td class="text-end"><?= (int) $item['quantity'] ?></td>
                            <td class="text-end"><?= e(format_currency((float) $item['subtotal'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-6 col-lg-5">
                    <table class="table table-sm">
                        <tr>
                            <th>Subtotal</th>
                            <td class="text-end"><?= e(format_currency((float) $sale['total_amount'])) ?></td>
                        </tr>
                        <?php if ((float) ($sale['discount_amount'] ?? 0) != 0): ?>
                        <tr>
                            <th><?= e(t('discount')) ?></th>
                            <td class="text-end">-<?= e(format_currency((float) $sale['discount_amount'])) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ((float) ($sale['tax_amount'] ?? 0) != 0): ?>
                        <tr>
                            <th><?= e(t('tax')) ?></th>
                            <td class="text-end"><?= e(format_currency((float) $sale['tax_amount'])) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="border-top">
                            <th class="fs-5"><?= e(t('grand_total')) ?></th>
                            <th class="text-end fs-5"><?= e(format_currency($grandTotal)) ?></th>
                        </tr>
                    </table>
                </div>
            </div>

            <?php if (!empty($sale['notes'])): ?>
            <div class="mt-4">
                <h6 class="small fw-bold text-muted">NOTES</h6>
                <p class="small"><?= nl2br(e($sale['notes'])) ?></p>
            </div>
            <?php endif; ?>

            <hr class="mt-4">
            <p class="text-center small text-muted mb-0"><?= e(t('thank_you')) ?></p>
        </div>
    </div>
</div>
<?php
};

require APP_ROOT . '/app/views/layouts/app.php';
