<?php
defined('MIKANBOX') or die();
// Users and their devices (SQLite edition). Included by views/site.php.
// The contents are shared with the flat edition: views/device-accounts-body.php.
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$db = getDb();
$multiUser = true;
$deviceRefresh = '#users-mgmt';
$usersList = [];
try {
    $resUsers = $db->query("SELECT username, display_name FROM users ORDER BY username ASC");
    while ($resUsers && ($u = $resUsers->fetchArray(SQLITE3_ASSOC))) $usersList[] = $u;
} catch (Exception $ex) {}
?>
    <!-- Devices and Users Section -->
    <div id="users-mgmt">
        <div class="section-container section-tight">
            <details class="section-accordion"<?= !empty($_SESSION['device_code_flash']) ? ' open' : '' ?>>
                <summary class="header section-header accordion-summary">
                    <h2 class="accordion-title">
                        <?= $e(t('device_section_title')) ?> <span class="accordion-arrow">▼</span>
                    </h2>
                </summary>
                <div class="editor-container editor-container-sub">
<?php require __DIR__ . '/device-accounts-body.php'; ?>
                </div>
            </details>
        </div>
    </div>
