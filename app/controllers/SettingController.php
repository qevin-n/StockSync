<?php
namespace App\Controllers;

use App\Models\Business;
use App\Models\ActivityLog;
use App\Middleware\AuthMiddleware;

class SettingController {
    public function index(): void {
        AuthMiddleware::requireAdmin();

        $businessId = (int) $_SESSION['business_id'];
        $userId = (int) $_SESSION['user_id'];

        $businessModel = new Business();
        $business = $businessModel->findById($businessId);

        if (!$business) {
            flash_message('error', 'Business not found.');
            redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validate_csrf()) {
                flash_message('error', 'Invalid request.');
                redirect('/settings');
                return;
            }

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $taxNumber = trim($_POST['tax_number'] ?? '');
            $currency = strtoupper(trim($_POST['currency'] ?? 'USD'));
            $language = trim($_POST['language'] ?? 'en');

            $allowedCurrencies = ['USD', 'EUR', 'GBP', 'CAD', 'AUD', 'RWF'];
            $allowedLanguages = ['en', 'rw', 'fr'];

            if ($name === '') {
                flash_message('error', 'Business name is required.');
                redirect('/settings');
                return;
            }

            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash_message('error', 'Please enter a valid email address.');
                redirect('/settings');
                return;
            }

            if (!in_array($currency, $allowedCurrencies, true)) {
                flash_message('error', 'Invalid currency selected.');
                redirect('/settings');
                return;
            }

            $currentBusiness = $businessModel->findById($businessId);
            $currentCurrency = strtoupper(trim($currentBusiness['currency'] ?? 'USD'));

            if ($currentCurrency === '$') {
                $currentCurrency = 'USD';
            }

            if ($currency !== $currentCurrency) {
                flash_message(
                    'error',
                    'Currency changes require the currency conversion process. Your existing financial records have not been changed.'
                );
                redirect('/settings');
                return;
            }

            if (!in_array($language, $allowedLanguages, true)) {
                flash_message('error', 'Invalid language selected.');
                redirect('/settings');
                return;
            }

            $updated = $businessModel->update($businessId, [
                'name' => $name,
                'email' => $email !== '' ? $email : null,
                'phone' => $phone,
                'address' => $address,
                'tax_number' => $taxNumber,
                'currency' => $currentCurrency,
                'language' => $language
            ]);

            if (!$updated) {
                flash_message('error', 'Could not update business settings.');
                redirect('/settings');
                return;
            }

            (new ActivityLog())->log(
                $businessId,
                $userId,
                'update',
                'setting',
                $businessId,
                $_SESSION['user_name'] . ' updated business settings.'
            );

            flash_message('success', 'Settings saved successfully.');
            redirect('/settings');
            return;
        }

        require APP_ROOT . '/app/views/settings/index.php';
    }

    public function changeLanguage(): void {
        AuthMiddleware::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validate_csrf()) {
            flash_message('error', 'Invalid request.');
            redirect('/dashboard');
            return;
        }

        $language = trim($_POST['language'] ?? '');
        $allowedLanguages = ['en', 'rw', 'fr'];

        if (!in_array($language, $allowedLanguages, true)) {
            flash_message('error', 'Invalid language selected.');
            redirect('/dashboard');
            return;
        }

        $businessId = (int) $_SESSION['business_id'];
        $updated = (new Business())->update($businessId, [
            'language' => $language
        ]);

        if (!$updated) {
            flash_message('error', 'Could not update language.');
            redirect('/dashboard');
            return;
        }

        (new ActivityLog())->log(
            $businessId,
            (int) $_SESSION['user_id'],
            'update',
            'setting',
            $businessId,
            $_SESSION['user_name'] . ' changed the business language.'
        );

        flash_message('success', 'Language updated successfully.');

        $returnTo = $_POST['return_to'] ?? '/dashboard';
        if (!is_string($returnTo) || !str_starts_with($returnTo, '/') || str_starts_with($returnTo, '//')) {
            $returnTo = '/dashboard';
        }

        redirect($returnTo);
    }
}
