<?php
declare(strict_types=1);

require_once __DIR__ . '/template/qr_widget.php';

// Determine portal type from query string (?type=radio or ?type=church)
$portal_type = (isset($_GET['type']) && $_GET['type'] === 'radio') ? 'radio' : 'church';
$is_radio = ($portal_type === 'radio');

$error = '';
$success_data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $org_name      = trim((string) ($_POST['org_name'] ?? ''));
    $subfolder     = trim((string) ($_POST['subfolder'] ?? ''));
    $password      = (string) ($_POST['admin_password'] ?? '');
    $selected_type = (isset($_POST['portal_type']) && $_POST['portal_type'] === 'radio') ? 'radio' : 'church';
    $is_radio      = ($selected_type === 'radio');

    // Block reserved system folder names
    $reserved = ['admin', 'template', 'testing', 'chat', 'mail', 'includes', 'assets', 'images', 'css', 'js'];

    // Basic validation
    if ($org_name === '' || mb_strlen($org_name) > 100) {
        $error = 'Please enter a valid organization name (up to 100 characters).';
    } elseif (!preg_match('/^[a-z0-9\-]{3,30}$/', $subfolder) || in_array($subfolder, $reserved, true)) {
        $error = 'Subfolder name must be 3–30 characters long (lowercase letters, numbers, and hyphens) and cannot be a reserved word.';
    } elseif (mb_strlen($password) < 10) {
        $error = 'Admin password must be at least 10 characters long.';
    } else {
        $template_dir = __DIR__ . '/template';
        $target_dir   = __DIR__ . '/' . $subfolder;

        if (!is_dir($template_dir)) {
            $error = 'System error: Template folder not found on the server.';
        } elseif (is_dir($target_dir)) {
            $error = 'That URL folder name is already taken. Please choose another one.';
        } else {
            // 1. Create the new folder
            if (!mkdir($target_dir, 0755, true) || !is_dir($target_dir)) {
                $err = error_get_last();
                $error = 'Failed to create folder: ' . ($err['message'] ?? 'Permission denied');
            } else {
                // 2. Copy all files from template directory into the new folder
                $copy_ok = true;
                foreach (scandir($template_dir) as $file) {
                    if ($file === '.' || $file === '..') continue;
                    // Skip tv.php if Radio portal
                    if ($is_radio && $file === 'tv.php') continue;

                    $src  = $template_dir . '/' . $file;
                    $dest = $target_dir . '/' . $file;

                    if (is_file($src)) {
                        if (!copy($src, $dest)) {
                            $copy_ok = false;
                            $error = "Failed to copy file: {$file}";
                            break;
                        }
                    }
                }

                // 3. Generate config.php matching your exact constant structure & create table
                if ($copy_ok) {
                    $db_host   = 'sql111.infinityfree.com';
                    $db_user   = 'if0_43447056';
                    $db_pass   = 'Reed09873215';
                    $db_name   = 'if0_43447056_ChurchDB';
                    $db_table  = 'prayers_' . str_replace('-', '_', $subfolder);
                    $app_salt  = bin2hex(random_bytes(16));
                    $pass_hash = password_hash($password, PASSWORD_BCRYPT);

                    $config_file = $target_dir . '/config.php';
                    $config_content = "<?php\n"
                        . "// Auto-generated configuration for " . str_replace(["\r", "\n"], '', $org_name) . "\n"
                        . "define('CHURCH_NAME', " . var_export($org_name, true) . ");\n"
                        . "define('CHURCH_DIR', " . var_export($subfolder, true) . ");\n"
                        . "define('DB_TABLE', " . var_export($db_table, true) . ");\n"
                        . "define('PORTAL_TYPE', " . var_export($selected_type, true) . ");\n\n"
                        . "define('DB_HOST', " . var_export($db_host, true) . ");\n"
                        . "define('DB_USER', " . var_export($db_user, true) . ");\n"
                        . "define('DB_PASS', " . var_export($db_pass, true) . ");\n"
                        . "define('DB_NAME', " . var_export($db_name, true) . ");\n\n"
                        . "define('APP_DEBUG', false);\n"
                        . "define('APP_SALT', " . var_export($app_salt, true) . ");\n\n"
                        . "define('ADMIN_PASSWORD_HASH', " . var_export($pass_hash, true) . ");\n"
                        . "?>\n";

                    if (file_put_contents($config_file, $config_content) !== false) {
                        // Create the organization's isolated table (e.g., prayers_first_baptist)
                        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
                        if (!$conn->connect_error) {
                            $sql = "CREATE TABLE IF NOT EXISTS `{$db_table}` (
                                `id` INT AUTO_INCREMENT PRIMARY KEY,
                                `name` VARCHAR(255) NOT NULL,
                                `prayer_request` TEXT NOT NULL,
                                `status` VARCHAR(50) DEFAULT 'pending',
                                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
                            $conn->query($sql);
                            $conn->close();
                        }

                        $success_data = [
                            'org_name'    => $org_name,
                            'subfolder'   => $subfolder,
                            'portal_type' => $selected_type,
                            'admin_url'   => $subfolder . '/admin.php',
                            'form_url'    => $subfolder . '/submit.php',
                        ];
                    } else {
                        $error = 'Folder and files were created, but failed to write config.php.';
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your <?= $is_radio ? 'Radio Station' : 'Church' ?> Portal — ChurchesUS</title>
    <style>
        :root {
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --accent-amber: #d97706;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-light);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container { max-width: 540px; width: 100%; }
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .logo-area { text-align: center; margin-bottom: 24px; }
        .logo-area img { height: 48px; border-radius: 6px; }
        h1 { font-size: 1.75rem; font-weight: 800; color: #0c4a6e; text-align: center; margin-bottom: 8px; }
        p.subtitle { color: var(--text-muted); text-align: center; font-size: 0.95rem; margin-bottom: 28px; }
        
        .type-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 24px;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
        }
        .type-btn {
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            color: var(--text-muted);
            transition: all 0.2s;
        }
        .type-btn.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            font: inherit;
            color: var(--text-dark);
        }
        input:focus { outline: 2px solid var(--primary); outline-offset: 1px; }
        .hint { font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; }
        
        .btn {
            display: block;
            width: 100%;
            background: var(--primary);
            color: #fff;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            text-align: center;
            transition: background 0.2s;
        }
        .btn:hover { background: var(--primary-dark); }
        .btn-radio { background: #0f172a; }
        .btn-radio:hover { background: #1e293b; }

        .alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .success-box { text-align: center; }
        .success-box h2 { color: #166534; margin-bottom: 12px; }
        .link-box {
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 14px;
            border-radius: 8px;
            margin: 16px 0;
            text-align: left;
            font-size: 0.9rem;
        }
        .back-link { display: block; text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--text-muted); }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo-area">
                <a href="index.php"><img src="https://i.ibb.co/CgwbmzT/IMG-2654.jpg" alt="ChurchesUS Logo"></a>
            </div>

            <?php if ($success_data): ?>
                <div class="success-box">
                    <h2>🎉 Portal Provisioned Successfully!</h2>
                    <p class="subtitle">Your private <?= $success_data['portal_type'] === 'radio' ? 'radio station' : 'church' ?> prayer platform has been set up.</p>
                    
                    <div class="link-box">
                        <p><strong>Organization:</strong> <?= htmlspecialchars($success_data['org_name']) ?></p>
                        <p style="margin-top: 6px;"><strong>Admin Dashboard:</strong><br><a href="<?= htmlspecialchars($success_data['admin_url']) ?>" target="_blank"><?= htmlspecialchars($success_data['admin_url']) ?></a></p>
                        <p style="margin-top: 6px;"><strong>Prayer Request Form:</strong><br><a href="<?= htmlspecialchars($success_data['form_url']) ?>" target="_blank"><?= htmlspecialchars($success_data['form_url']) ?></a></p>
                    </div>

                    <div style="margin-top: 24px; text-align: left;">
                        <?php render_qr_widget($success_data['form_abs'], $success_data['org_name'], 'Your prayer form QR code'); ?>
                    </div>

                    <a href="index.php" class="btn" style="margin-top: 20px;">Return to Homepage</a>
                </div>
            <?php else: ?>
                <h1>Create Your Portal</h1>
                <p class="subtitle">Set up your instant digital prayer form and management dashboard.</p>

                <!-- Switcher Tabs -->
                <div class="type-toggle">
                    <a href="signup.php?type=church" class="type-btn <?= !$is_radio ? 'active' : '' ?>">⛪ Church Portal</a>
                    <a href="signup.php?type=radio" class="type-btn <?= $is_radio ? 'active' : '' ?>">📻 Radio Station</a>
                </div>

                <?php if ($error): ?>
                    <div class="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="portal_type" value="<?= $is_radio ? 'radio' : 'church' ?>">

                    <div class="form-group">
                        <label for="org_name"><?= $is_radio ? 'Radio Station Name' : 'Church Name' ?></label>
                        <input type="text" id="org_name" name="org_name" required placeholder="<?= $is_radio ? 'e.g. WQXB Gospel 100.1' : 'e.g. First Baptist Church' ?>" value="<?= htmlspecialchars($_POST['org_name'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="subfolder">Custom URL Folder Name</label>
                        <input type="text" id="subfolder" name="subfolder" required placeholder="<?= $is_radio ? 'wqxb-radio' : 'first-baptist' ?>" value="<?= htmlspecialchars($_POST['subfolder'] ?? '') ?>">
                        <div class="hint">Your folder path will be: churchesus.42web.io/<strong>your-name</strong></div>
                    </div>

                    <div class="form-group">
                        <label for="admin_password">Secure Admin Password</label>
                        <input type="password" id="admin_password" name="admin_password" required minlength="10" placeholder="At least 10 characters">
                        <div class="hint">Used to sign into your private admin dashboard.</div>
                    </div>

                    <button type="submit" class="btn <?= $is_radio ? 'btn-radio' : '' ?>">
                        <?= $is_radio ? 'Create Radio Station Portal →' : 'Create Church Portal →' ?>
                    </button>
                </form>

                <a href="index.php" class="back-link">← Back to ChurchesUS Home</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
