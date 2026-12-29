<?php
$pageTitle = t('currency_conversion');
$breadcrumb = t('currency_conversion');

$content = function () use ($business, $conversionBatches) {
    $currencies = [
        'USD' => 'USD ($)',
        'EUR' => 'EUR (€)',
        'GBP' => 'GBP (£)',
        'CAD' => 'CAD (CA$)',
        'AUD' => 'AUD (A$)',
        'RWF' => 'RWF (Rwandan franc)',
    ];

    $currentCurrency = $business['currency'];
?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><?= e(t('currency_conversion')) ?></h5>
            </div>

            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <?= e(t('conversion_warning')) ?>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light">
                            <small class="text-muted"><?= e(t('current_currency')) ?></small>
                            <h4 class="fw-bold mb-0 mt-1">
                                <?= e($currencies[$currentCurrency] ?? $currentCurrency) ?>
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded bg-light">
                            <small class="text-muted"><?= e(t('target_currency')) ?></small>
                            <h4 class="fw-bold mb-0 mt-1">
                                <?= e(t('select_target_currency')) ?>
                            </h4>
                        </div>
                    </div>
                </div>

                <form method="POST" action="/settings/currency/preview">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="to_currency" class="form-label fw-semibold">
                            <?= e(t('target_currency')) ?>
                        </label>

                        <select name="to_currency" id="to_currency" class="form-select" required>
                            <option value=""><?= e(t('select_target_currency')) ?></option>
                            <?php foreach ($currencies as $code => $label): ?>
                                <?php if ($code !== $currentCurrency): ?>
                                    <option value="<?= e($code) ?>"><?= e($label) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-left-right me-1"></i>
                        <?= e(t('preview_conversion')) ?>
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="fw-bold mb-0"><?= e(t('conversion_history')) ?></h5>
            </div>

            <div class="card-body">
                <?php if (empty($conversionBatches)): ?>
                    <p class="text-muted mb-0">
                        <?= e(t('no_conversion_yet')) ?>
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= e(t('date')) ?></th>
                                    <th><?= e(t('current_currency')) ?></th>
                                    <th><?= e(t('target_currency')) ?></th>
                                    <th><?= e(t('exchange_rate')) ?></th>
                                    <th><?= e(t('status')) ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($conversionBatches as $batch): ?>
                                    <tr>
                                        <td><?= e($batch['created_at']) ?></td>
                                        <td><?= e($batch['from_currency']) ?></td>
                                        <td><?= e($batch['to_currency']) ?></td>
                                        <td><?= e($batch['exchange_rate']) ?></td>
                                        <td>
                                            <?php
                                            $statusClass = match ($batch['status']) {
                                                'completed' => 'success',
                                                'failed' => 'danger',
                                                'expired' => 'secondary',
                                                default => 'warning',
                                            };
                                            ?>
                                            <span class="badge bg-<?= e($statusClass) ?>">
                                                <?= e(ucfirst($batch['status'])) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
};

require APP_ROOT . '/app/views/layouts/app.php';
