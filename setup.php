<?php
declare(strict_types=1);

/**
 * One-Click Database Setup & Seed Script
 * Run via browser (/crm/setup.php) or CLI (php setup.php) to create `crm_db`,
 * import schema & seed data, and set all demo passwords to `Password@123`.
 */

require_once __DIR__ . '/config/database.php';

try {
    $pdo = Database::getServerConnection();
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    $seed   = file_get_contents(__DIR__ . '/database/seed.sql');

    // Execute multi-statement SQL cleanly
    $pdo->exec($schema);
    $pdo->exec($seed);

    // Ensure demo accounts use Password@123
    $hash = password_hash('Password@123', PASSWORD_DEFAULT);
    $crmPdo = Database::getInstance();
    $crmPdo->prepare('UPDATE users SET password_hash = ?')->execute([$hash]);

    $msg = "CRM Database `crm_db` initialized & seeded successfully!\nDemo password for all accounts: Password@123\n";
    if (PHP_SAPI === 'cli') {
        echo $msg;
    } else {
        echo '<div style="font-family:system-ui;max-width:560px;margin:40px auto;padding:24px;border:1px solid #cbd5e1;border-radius:12px;">';
        echo '<h2 style="margin-top:0;color:#0f172a;">CRM Setup Complete</h2>';
        echo '<p style="color:#334155;">Database <code>crm_db</code> created and seeded with 3-level hierarchy & demo records.</p>';
        echo '<ul><li><strong>Admin:</strong> admin@crm.local</li><li><strong>Manager:</strong> manager@crm.local</li><li><strong>Member:</strong> member@crm.local</li><li><strong>Password:</strong> Password@123</li></ul>';
        echo '<p><a href="index.php?r=login" style="display:inline-block;padding:10px 18px;background:#2563eb;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;">Go to Login</a></p>';
        echo '</div>';
    }
} catch (Throwable $e) {
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Setup failed: " . $e->getMessage() . "\n");
        exit(1);
    }
    echo '<pre style="color:#b91c1c;">Setup failed: ' . htmlspecialchars($e->getMessage()) . '</pre>';
}
