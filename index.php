<?php
declare(strict_types=1);

/**
 * Front Controller & Router
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// Core
require_once __DIR__ . '/core/Csrf.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/core/Blade.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/RBAC.php';
require_once __DIR__ . '/core/Firewall.php';

// Models (Staff Panel — Core CRM Entities)
require_once __DIR__ . '/staff/models/BaseModel.php';
require_once __DIR__ . '/staff/models/Lead.php';
require_once __DIR__ . '/staff/models/Company.php';
require_once __DIR__ . '/staff/models/Contact.php';
require_once __DIR__ . '/staff/models/Deal.php';
require_once __DIR__ . '/staff/models/Task.php';
require_once __DIR__ . '/staff/models/Activity.php';
require_once __DIR__ . '/staff/models/Notification.php';

// Models (Manager Panel — Analytics & Team Chat)
require_once __DIR__ . '/manager/models/Chat.php';
require_once __DIR__ . '/manager/models/Report.php';

// Models (Admin Panel — Users, Settings & Custom Fields)
require_once __DIR__ . '/admin/models/User.php';
require_once __DIR__ . '/admin/models/CustomField.php';
require_once __DIR__ . '/admin/models/AdminSettings.php';

// Controllers (Staff Panel)
require_once __DIR__ . '/staff/controllers/AuthController.php';
require_once __DIR__ . '/staff/controllers/DashboardController.php';
require_once __DIR__ . '/staff/controllers/LeadController.php';
require_once __DIR__ . '/staff/controllers/ContactController.php';
require_once __DIR__ . '/staff/controllers/CompanyController.php';
require_once __DIR__ . '/staff/controllers/DealController.php';
require_once __DIR__ . '/staff/controllers/TaskController.php';
require_once __DIR__ . '/staff/controllers/ActivityController.php';
require_once __DIR__ . '/staff/controllers/ProfileController.php';
require_once __DIR__ . '/staff/controllers/SearchController.php';
require_once __DIR__ . '/staff/controllers/NotificationController.php';

// Controllers (Manager Panel)
require_once __DIR__ . '/manager/controllers/ReportController.php';
require_once __DIR__ . '/manager/controllers/ChatController.php';
require_once __DIR__ . '/manager/controllers/CalendarController.php';

// Controllers (Admin Panel)
require_once __DIR__ . '/admin/controllers/AdminController.php';

Auth::startSession();
Firewall::enforce();

$route = trim((string)($_GET['r'] ?? ''), '/');
if ($route === '') {
    $route = Auth::check() ? 'dashboard' : 'login';
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'GET' => [
        'login'                  => [AuthController::class, 'showLogin'],
        'logout'                 => [AuthController::class, 'logout'],
        'dashboard'              => [DashboardController::class, 'index'],
        'search'                 => [SearchController::class, 'index'],
        'search/quick'           => [DashboardController::class, 'search'],
        'notifications'          => [DashboardController::class, 'notifications'],
        'leads'                  => [LeadController::class, 'index'],
        'leads/create'           => [LeadController::class, 'create'],
        'leads/show'             => [LeadController::class, 'show'],
        'leads/edit'             => [LeadController::class, 'edit'],
        'leads/export'           => [LeadController::class, 'exportCsv'],
        'leads/import'           => [LeadController::class, 'showImport'],
        'contacts'               => [ContactController::class, 'index'],
        'contacts/create'        => [ContactController::class, 'create'],
        'contacts/show'          => [ContactController::class, 'show'],
        'contacts/edit'          => [ContactController::class, 'edit'],
        'contacts/export'        => [ContactController::class, 'exportCsv'],
        'companies'              => [CompanyController::class, 'index'],
        'companies/create'       => [CompanyController::class, 'create'],
        'companies/show'         => [CompanyController::class, 'show'],
        'companies/edit'         => [CompanyController::class, 'edit'],
        'deals'                  => [DealController::class, 'index'],
        'deals/create'           => [DealController::class, 'create'],
        'deals/show'             => [DealController::class, 'show'],
        'deals/edit'             => [DealController::class, 'edit'],
        'tasks'                  => [TaskController::class, 'index'],
        'calendar'               => [CalendarController::class, 'index'],
        'activities'             => [ActivityController::class, 'index'],
        'chat'                   => [ChatController::class, 'index'],
        'chat/poll'              => [ChatController::class, 'poll'],
        'chat/file'              => [ChatController::class, 'file'],
        'reports'                => [ReportController::class, 'index'],
        'reports/export'         => [ReportController::class, 'exportCsv'],
        'profile'                => [ProfileController::class, 'index'],
        'admin/users'            => [AdminController::class, 'users'],
        'admin/settings'         => [AdminController::class, 'settings'],
        'admin/backups'          => [AdminController::class, 'backups'],
        'admin/backups/download' => [AdminController::class, 'downloadBackup'],
    ],
    'POST' => [
        'login'                       => [AuthController::class, 'login'],
        'leads/store'                 => [LeadController::class, 'store'],
        'leads/update'                => [LeadController::class, 'update'],
        'leads/convert'               => [LeadController::class, 'convert'],
        'leads/auto-assign'           => [LeadController::class, 'autoAssign'],
        'leads/import/store'          => [LeadController::class, 'importCsv'],
        'leads/delete'                => [LeadController::class, 'delete'],
        'contacts/store'              => [ContactController::class, 'store'],
        'contacts/update'             => [ContactController::class, 'update'],
        'contacts/delete'             => [ContactController::class, 'delete'],
        'companies/store'             => [CompanyController::class, 'store'],
        'companies/update'            => [CompanyController::class, 'update'],
        'companies/delete'            => [CompanyController::class, 'delete'],
        'deals/store'                 => [DealController::class, 'store'],
        'deals/update'                => [DealController::class, 'update'],
        'deals/move-stage'            => [DealController::class, 'moveStage'],
        'deals/delete'                => [DealController::class, 'delete'],
        'tasks/store'                 => [TaskController::class, 'store'],
        'tasks/toggle'                => [TaskController::class, 'toggle'],
        'tasks/delete'                => [TaskController::class, 'delete'],
        'activities/store'            => [ActivityController::class, 'store'],
        'chat/send'                   => [ChatController::class, 'send'],
        'chat/edit'                   => [ChatController::class, 'edit'],
        'chat/delete'                 => [ChatController::class, 'delete'],
        'reports/targets/save'        => [ReportController::class, 'saveTarget'],
        'notifications/read'          => [NotificationController::class, 'markRead'],
        'profile/update'              => [ProfileController::class, 'updateInfo'],
        'profile/avatar'              => [ProfileController::class, 'uploadAvatar'],
        'profile/avatar/remove'       => [ProfileController::class, 'removeAvatar'],
        'profile/preferences'         => [ProfileController::class, 'updatePreferences'],
        'profile/theme'               => [ProfileController::class, 'toggleTheme'],
        'profile/password'            => [ProfileController::class, 'updatePassword'],
        'admin/users/store'           => [AdminController::class, 'storeUser'],
        'admin/users/update'          => [AdminController::class, 'updateUser'],
        'admin/users/delete'          => [AdminController::class, 'deleteUser'],
        'admin/settings/save'         => [AdminController::class, 'saveSettings'],
        'admin/sources/store'         => [AdminController::class, 'storeLeadSource'],
        'admin/sources/delete'        => [AdminController::class, 'deleteLeadSource'],
        'admin/stages/store'          => [AdminController::class, 'storePipelineStage'],
        'admin/stages/delete'         => [AdminController::class, 'deletePipelineStage'],
        'admin/custom-fields/store'   => [AdminController::class, 'storeCustomField'],
        'admin/custom-fields/delete'  => [AdminController::class, 'deleteCustomField'],
        'admin/backups/create'        => [AdminController::class, 'createBackup'],
        'admin/maintenance/toggle'    => [AdminController::class, 'toggleMaintenance'],
    ],
];

// Enforce Maintenance Mode for non-admin users when enabled in Admin -> Backups & Security
$__maintenanceAllowed = ['login', 'logout', 'admin/backups', 'admin/backups/download', 'admin/backups/create', 'admin/maintenance/toggle'];
if (!in_array($route, $__maintenanceAllowed, true)) {
    try {
        $__sysSettings = AdminSettings::getSettings();
        if (($__sysSettings['maintenance_mode'] ?? '0') === '1' && !RBAC::isAdmin()) {
            http_response_code(503);
            header('Retry-After: 300');
            $__ajaxRoutes = ['search/quick', 'notifications', 'chat/poll', 'chat/send', 'chat/edit', 'chat/delete', 'deals/move-stage', 'notifications/read'];
            if (in_array($route, $__ajaxRoutes, true)) {
                Response::json(['error' => 'System is currently in maintenance mode.'], 503);
            }
            Blade::render('auth.maintenance', [
                'pageTitle'          => 'Maintenance Mode — ' . APP_NAME,
                'maintenanceMessage' => (string)($__sysSettings['maintenance_message'] ?? 'We are currently performing scheduled maintenance and database backups. Please check back in a few minutes.'),
            ]);
            exit;
        }
    } catch (Throwable) {
        // Ignore if database is not yet initialized
    }
}

if (isset($routes[$method][$route])) {
    [$controller, $action] = $routes[$method][$route];
    $controller::$action();
} else {
    http_response_code(404);
    echo '<h1>404 — Route Not Found</h1><p><a href="' . e(route_url('dashboard')) . '">Return to CRM</a></p>';
}
