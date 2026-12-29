<?php
$pageTitle = t('add_supplier');
$breadcrumb = t('add_supplier');
$content = function () {
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0"><h5 class="fw-bold mb-0"><?= t('add_supplier') ?></h5></div>
            <div class="card-body">
                <form method="POST" action="/suppliers/create">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label"><?= t('company_name') ?></label>
                            <input type="text" name="company_name" class="form-control <?= has_error('company_name') ? 'is-invalid' : '' ?>" value="<?= old('company_name') ?>" required>
                            <?= show_error('company_name') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= t('contact_person') ?></label>
                            <input type="text" name="contact_person" class="form-control <?= has_error('contact_person') ? 'is-invalid' : '' ?>" value="<?= old('contact_person') ?>">
                            <?= show_error('contact_person') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= t('email') ?></label>
                            <input type="email" name="email" class="form-control <?= has_error('email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>">
                            <?= show_error('email') ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= t('phone') ?></label>
                            <input type="text" name="phone" class="form-control <?= has_error('phone') ? 'is-invalid' : '' ?>" value="<?= old('phone') ?>">
                            <?= show_error('phone') ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= t('address') ?></label>
                            <textarea name="address" class="form-control" rows="2"><?= old('address') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= t('website') ?></label>
                            <input type="url" name="website" class="form-control" value="<?= old('website') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label"><?= t('notes') ?></label>
                            <textarea name="notes" class="form-control" rows="2"><?= old('notes') ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><?= t('save_supplier') ?></button>
                            <a href="/suppliers" class="btn btn-outline-secondary"><?= t('cancel') ?></a>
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
