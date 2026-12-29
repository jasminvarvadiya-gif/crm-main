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

// Models
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Lead.php';
require_once __DIR__ . '/models/Company.php';
require_once __DIR__ . '/models/Contact.php';
require_once __DIR__ . '/models/Deal.php';
require_once __DIR__ . '/models/Task.php';
require_once __DIR__ . '/models/Activity.php';
require_once __DIR__ . '/models/Notification.php';
require_once __DIR__ . '/models/Chat.php';
require_once __DIR__ . '/models/Report.php';
require_once __DIR__ . '/models/CustomField.php';
require_once __DIR__ . '/models/AdminSettings.php';

// Controllers
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/LeadController.php';
require_once __DIR__ . '/controllers/ContactController.php';
require_once __DIR__ . '/controllers/CompanyController.php';
require_once __DIR__ . '/controllers/DealController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/controllers/ActivityController.php';
require_once __DIR__ . '/controllers/ReportController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/SearchController.php';
require_once __DIR__ . '/controllers/NotificationController.php';
require_once __DIR__ . '/controllers/ChatController.php';
require_once __DIR__ . '/controllers/CalendarController.php';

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
        'search'                 => [DashboardController::class, 'search'],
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
        'reports'                => [ReportController::class, 'index'],
        'reports/export'         => [ReportController::class, 'exportCsv'],
        'search'                 => [SearchController::class, 'index'],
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
    ],
];

if (isset($routes[$method][$route])) {
    [$controller, $action] = $routes[$method][$route];
    $controller::$action();
} else {
    http_response_code(404);
    echo '<h1>404 — Route Not Found</h1><p><a href="' . e(route_url('dashboard')) . '">Return to CRM</a></p>';
}
