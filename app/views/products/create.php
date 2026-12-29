<?php
$pageTitle = t('add_product');
$breadcrumb = t('add_product');
$content = function () use ($categories, $suppliers) {
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="/products/create" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= e(t('product_name')) ?> <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="<?= e(t('auto_generated_empty')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value=""><?= e(t('select_category')) ?></option>
                                <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value=""><?= e(t('select_supplier')) ?></option>
                                <?php foreach ($suppliers as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= e($s['company_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= e(t('barcode')) ?></label>
                            <input type="text" name="barcode" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active"><?= e(t('active')) ?></option>
                                <option value="inactive"><?= e(t('inactive')) ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= e(t('purchase_price')) ?></label>
                            <input type="number" step="0.01" name="purchase_price" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= e(t('selling_price')) ?></label>
                            <input type="number" step="0.01" name="selling_price" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= e(t('initial_stock')) ?></label>
                            <input type="number" name="initial_stock" class="form-control" value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= e(t('minimum_stock_level')) ?></label>
                            <input type="number" name="minimum_stock" class="form-control" value="10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= e(t('product_image')) ?></label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= e(t('description')) ?></label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><?= e(t('save_product')) ?></button>
                            <a href="/products" class="btn btn-outline-secondary"><?= e(t('cancel')) ?></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
};
require APP_ROOT . '/app/views/layouts/app.php';
