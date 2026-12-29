<?php
$pageTitle = t('new_sale');
$breadcrumb = t('new_sale');
$content = function () use ($customers, $products) {
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('add_items')) ?></h6></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><?= e(t('select_product')) ?></label>
                    <select id="productSelect" class="form-select">
                        <option value=""><?= e(t('choose_product')) ?></option>
                        <?php foreach ($products as $p): ?>
                        <option value="<?= $p['id'] ?>" data-name="<?= e($p['name']) ?>" data-price="<?= $p['selling_price'] ?>" data-stock="<?= $p['quantity'] ?>"><?= e($p['name']) ?> (<?= e($p['sku']) ?>) - <?= e(format_currency((float) $p['selling_price'])) ?> - Stock: <?= $p['quantity'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?= e(t('quantity')) ?></label>
                    <input type="number" id="qtyInput" class="form-control" min="1" value="1">
                </div>
                <button type="button" class="btn btn-outline-primary" onclick="addItem()"><i class="bi bi-plus-lg me-1"></i> <?= e(t('add_to_sale')) ?></button>
            </div>
        </div>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('sale_items')) ?></h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="itemsTable">
                    <thead class="table-light">
                        <tr><th class="small"><?= e(t('product')) ?></th><th class="small text-end"><?= e(t('price')) ?></th><th class="small text-end"><?= e(t('quantity')) ?></th><th class="small text-end"><?= e(t('subtotal')) ?></th><th class="small"></th></tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end"><?= e(t('total')) ?>:</th><th class="text-end" id="saleTotal"><?= e(format_currency(0)) ?></th><th></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h6 class="fw-semibold mb-0"><?= e(t('sale_details')) ?></h6></div>
            <div class="card-body">
                <form method="POST" action="/sales/create" id="saleForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label"><?= e(t('customer')) ?></label>
                        <select name="customer_id" class="form-select">
                            <option value=""><?= e(t('walk_in_customer')) ?></option>
                            <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= e(t('sale_date')) ?></label>
                        <input type="date" name="sale_date" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= e(t('notes')) ?></label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div id="itemsHidden"></div>
                    <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled><?= e(t('complete_sale')) ?></button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
const saleCurrency = <?= json_encode($GLOBALS['app_currency'] ?? 'USD') ?>;
const saleDecimals = saleCurrency === 'RWF' ? 0 : 2;

function formatSaleCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: saleCurrency,
        minimumFractionDigits: saleDecimals,
        maximumFractionDigits: saleDecimals
    }).format(amount);
}

let items = [];
function addItem() {
    const select = document.getElementById('productSelect');
    const qty = parseInt(document.getElementById('qtyInput').value) || 1;
    if (!select.value) return alert(<?= json_encode(t('select_product_alert')) ?>);
    const opt = select.options[select.selectedIndex];
    const stock = parseInt(opt.dataset.stock);
    const existing = items.find(i => i.id == select.value);
    const currentQty = existing ? existing.qty + qty : qty;
    if (currentQty > stock) return alert(<?= json_encode(t('insufficient_stock_alert')) ?> + stock);
    if (existing) { existing.qty = currentQty; } else {
        items.push({id: select.value, name: opt.dataset.name, price: parseFloat(opt.dataset.price), qty: qty});
    }
    renderItems();
    select.value = '';
}
function removeItem(idx) { items.splice(idx, 1); renderItems(); }
function renderItems() {
    const tbody = document.querySelector('#itemsTable tbody');
    const hidden = document.getElementById('itemsHidden');
    let total = 0; let html = '';
    items.forEach((item, idx) => {
        const sub = item.price * item.qty; total += sub;
        html += `<tr><td class="small">${item.name}</td><td class="small text-end">${formatSaleCurrency(item.price)}</td><td class="small text-end">${item.qty}</td><td class="small text-end fw-medium">${formatSaleCurrency(sub)}</td><td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(${idx})"><i class="bi bi-trash"></i></button></td></tr>`;
    });
    tbody.innerHTML = html;
    document.getElementById('saleTotal').textContent = formatSaleCurrency(total);
    hidden.innerHTML = items.map((item, i) => `<input type="hidden" name="items[${i}][product_id]" value="${item.id}"><input type="hidden" name="items[${i}][quantity]" value="${item.qty}"><input type="hidden" name="items[${i}][unit_price]" value="${item.price}">`).join('');
    document.getElementById('submitBtn').disabled = items.length === 0;
}
</script>
<?php
};
require APP_ROOT . '/app/views/layouts/app.php';
