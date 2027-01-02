<?php
declare(strict_types=1);

final class AdminController
{
    public static function users(): void
    {
        $user = RBAC::requireAdmin();
        Blade::render('admin.users', [
            'pageTitle' => 'Admin · User & Role Hierarchy — ' . APP_NAME,
            'activeNav' => 'admin_users',
            'user'      => $user,
            'flash'     => Response::consumeFlash(),
            'users'     => User::all(),
            'managers'  => User::managersAndAdmins(),
        ]);
    }

    public static function storeUser(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();

        $name = Validator::cleanString($_POST['name'] ?? '', 120);
        $email = Validator::cleanEmail($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if ($name === '' || !$email || strlen($password) < 6) {
            Response::flash('error', 'Name, valid email, and password (min 6 chars) are required.');
            Response::redirect(route_url('admin/users'));
        }

        try {
            User::create([
                'name'       => $name,
                'email'      => $email,
                'password'   => $password,
                'role'       => Validator::inEnum($_POST['role'] ?? 'member', ['admin', 'manager', 'member'], 'member'),
                'manager_id' => Validator::cleanInt($_POST['manager_id'] ?? null),
                'phone'      => Validator::cleanString($_POST['phone'] ?? '', 40),
                'job_title'  => Validator::cleanString($_POST['job_title'] ?? '', 100),
                'is_active'  => !empty($_POST['is_active']) ? 1 : 0,
            ]);
            Response::flash('success', 'User account created and added to hierarchy.');
        } catch (Throwable $e) {
            Response::flash('error', 'Could not create user (email may already exist).');
        }
        Response::redirect(route_url('admin/users'));
    }

    public static function updateUser(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();

        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        if ($id <= 0) {
            Response::redirect(route_url('admin/users'));
        }

        User::update($id, [
            'name'       => Validator::cleanString($_POST['name'] ?? '', 120),
            'email'      => Validator::cleanEmail($_POST['email'] ?? '') ?? '',
            'password'   => (string)($_POST['password'] ?? ''),
            'role'       => Validator::inEnum($_POST['role'] ?? 'member', ['admin', 'manager', 'member'], 'member'),
            'manager_id' => Validator::cleanInt($_POST['manager_id'] ?? null),
            'phone'      => Validator::cleanString($_POST['phone'] ?? '', 40),
            'job_title'  => Validator::cleanString($_POST['job_title'] ?? '', 100),
            'is_active'  => !empty($_POST['is_active']) ? 1 : 0,
        ]);

        Response::flash('success', 'User updated.');
        Response::redirect(route_url('admin/users'));
    }

    public static function deleteUser(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        $id = Validator::cleanInt($_POST['id'] ?? 0, 0);
        if ($id > 1) {
            User::delete($id);
            Response::flash('success', 'User deleted.');
        } else {
            Response::flash('error', 'Primary Administrator cannot be deleted.');
        }
        Response::redirect(route_url('admin/users'));
    }

    public static function settings(): void
    {
        $user = RBAC::requireAdmin();
        Blade::render('admin.settings', [
            'pageTitle'    => 'Admin · CRM Settings & Custom Fields — ' . APP_NAME,
            'activeNav'    => 'admin_settings',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'settings'     => AdminSettings::getSettings(),
            'sources'      => AdminSettings::leadSources(false),
            'stages'       => AdminSettings::pipelineStages(false),
            'customFields' => CustomField::all(),
        ]);
    }

    public static function saveSettings(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();

        $keys = ['company_name', 'currency_symbol', 'currency_code', 'backup_frequency', 'backup_retention_days', 'session_timeout_minutes', 'project_color_theme', 'custom_primary_color'];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                AdminSettings::saveSetting($k, Validator::cleanString($_POST[$k], 120));
            }
        }
        Response::flash('success', 'System settings saved.');
        Response::redirect(route_url('admin/settings'));
    }

    public static function storeLeadSource(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        $name = Validator::cleanString($_POST['name'] ?? '', 80);
        if ($name !== '') {
            try {
                AdminSettings::createLeadSource($name, Validator::cleanString($_POST['color'] ?? '#0ea5e9', 20));
                Response::flash('success', 'Lead source added.');
            } catch (Throwable) {
                Response::flash('error', 'Lead source already exists.');
            }
        }
        Response::redirect(route_url('admin/settings'));
    }

    public static function deleteLeadSource(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        AdminSettings::deleteLeadSource(Validator::cleanInt($_POST['id'] ?? 0, 0));
        Response::flash('success', 'Lead source removed.');
        Response::redirect(route_url('admin/settings'));
    }

    public static function storePipelineStage(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        $name = Validator::cleanString($_POST['name'] ?? '', 80);
        if ($name !== '') {
            AdminSettings::createPipelineStage(
                $name,
                Validator::cleanInt($_POST['probability'] ?? 50, 50),
                Validator::cleanString($_POST['color'] ?? '#6366f1', 20),
                Validator::inEnum($_POST['stage_type'] ?? 'open', ['open', 'won', 'lost'], 'open'),
                Validator::cleanInt($_POST['sort_order'] ?? 10, 10)
            );
            Response::flash('success', 'Pipeline stage added.');
        }
        Response::redirect(route_url('admin/settings'));
    }

    public static function deletePipelineStage(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        try {
            AdminSettings::deletePipelineStage(Validator::cleanInt($_POST['id'] ?? 0, 0));
            Response::flash('success', 'Pipeline stage removed.');
        } catch (Throwable $e) {
            Response::flash('error', $e->getMessage());
        }
        Response::redirect(route_url('admin/settings'));
    }

    public static function storeCustomField(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        $label = Validator::cleanString($_POST['field_label'] ?? '', 100);
        if ($label !== '') {
            CustomField::create([
                'entity_type' => Validator::inEnum($_POST['entity_type'] ?? 'contact', ['lead', 'contact', 'company', 'deal'], 'contact'),
                'field_label' => $label,
                'field_type'  => Validator::inEnum($_POST['field_type'] ?? 'text', ['text', 'number', 'date', 'select', 'textarea'], 'text'),
                'options_raw' => Validator::cleanString($_POST['options_raw'] ?? '', 500),
                'is_required' => !empty($_POST['is_required']) ? 1 : 0,
            ]);
            Response::flash('success', 'Custom field added.');
        }
        Response::redirect(route_url('admin/settings'));
    }

    public static function deleteCustomField(): void
    {
        RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        CustomField::delete(Validator::cleanInt($_POST['id'] ?? 0, 0));
        Response::flash('success', 'Custom field deleted.');
        Response::redirect(route_url('admin/settings'));
    }

    public static function backups(): void
    {
        $user = RBAC::requireAdmin();
        Blade::render('admin.backups', [
            'pageTitle'    => 'Admin · Database Backups & Security — ' . APP_NAME,
            'activeNav'    => 'admin_backups',
            'user'         => $user,
            'flash'        => Response::consumeFlash(),
            'backups'      => AdminSettings::backups(),
            'securityLogs' => AdminSettings::securityLogs(25),
            'settings'     => AdminSettings::getSettings(),
        ]);
    }

    public static function toggleMaintenance(): void
    {
        $user = RBAC::requireAdmin();
        Csrf::verifyOrAbort();

        $enable = ($_POST['maintenance_mode'] ?? '0') === '1' ? '1' : '0';
        $message = Validator::cleanString($_POST['maintenance_message'] ?? '', 300);
        if ($message === '') {
            $message = 'We are currently performing scheduled maintenance and database backups. Please check back in a few minutes.';
        }

        AdminSettings::saveSetting('maintenance_mode', $enable);
        AdminSettings::saveSetting('maintenance_message', $message);

        Auth::logSecurityEvent(
            (int)$user['id'],
            $enable === '1' ? 'maintenance_enabled' : 'maintenance_disabled',
            $enable === '1' ? 'Maintenance mode turned ON by administrator' : 'Maintenance mode turned OFF — system is live',
            $user['email'] ?? null
        );

        Response::flash(
            'success',
            $enable === '1'
                ? 'Maintenance Mode is now ON. Managers and Staff see a 503 maintenance notice; Admins keep full access.'
                : 'Maintenance Mode is now OFF. All panels are live again.'
        );
        Response::redirect(route_url('admin/backups'));
    }

    public static function createBackup(): void
    {
        $user = RBAC::requireAdmin();
        Csrf::verifyOrAbort();
        try {
            $res = AdminSettings::generateSqlBackup((int)$user['id'], 'manual');
            Response::flash('success', "Database backup created: {$res['filename']} (" . number_format($res['size'] / 1024, 1) . " KB)");
        } catch (Throwable $e) {
            Response::flash('error', 'Backup failed: ' . $e->getMessage());
        }
        Response::redirect(route_url('admin/backups'));
    }

    public static function downloadBackup(): void
    {
        RBAC::requireAdmin();
        $file = basename(Validator::cleanString($_GET['file'] ?? '', 200));
        $path = BACKUPS_PATH . DIRECTORY_SEPARATOR . $file;
        if ($file === '' || !is_file($path)) {
            Response::flash('error', 'Backup file not found.');
            Response::redirect(route_url('admin/backups'));
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}
