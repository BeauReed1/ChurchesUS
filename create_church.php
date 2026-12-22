<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Accept 'church_name', 'org_name', or 'slug' from signup.php so field mismatches don't fail
$rawName    = trim($_POST['church_name'] ?? $_POST['org_name'] ?? $_POST['slug'] ?? '');
$portalType = ($_POST['type'] ?? 'church') === 'radio' ? 'radio' : 'church';

if (empty($rawName)) {
    die("Error: Form did not send a church or radio station name. Check your input field name in signup.php.");
}

// 2. Build a web-safe folder slug (allows hyphens) AND a MySQL-safe table prefix (underscores only)
$folderSlug  = trim(preg_replace('/[^a-z0-9-]+/', '-', strtolower($rawName)), '-');
$tablePrefix = str_replace('-', '_', $folderSlug) . '_';

// Block InfinityFree reserved folder names that automatically trigger 403 errors
$reserved = ['admin', 'template', 'testing', 'chat', 'mail', 'includes', 'assets', 'images', 'css', 'js'];
if (empty($folderSlug) || in_array($folderSlug, $reserved, true)) {
    die("Error: The folder name '{$folderSlug}' is invalid or reserved by the server. Please choose another name.");
}

// 3. Anchor strictly to your website's htdocs root so subfolders never nest inside /setup or /admin
$rootDir     = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
$templateDir = $rootDir . '/template';
$targetDir   = $rootDir . '/' . $folderSlug;

if (!is_dir($templateDir)) {
    die("Error: Master template folder not found at: {$templateDir}");
}

if (is_dir($targetDir)) {
    die("Error: A portal folder named '{$folderSlug}' already exists.");
}

// 4. Create the folder and verify it physically exists on disk
if (!mkdir($targetDir, 0755, true) || !is_dir($targetDir)) {
    $err = error_get_last();
    die("Failed to create folder '{$targetDir}'. Reason: " . ($err['message'] ?? 'Permission denied'));
}

// 5. Copy all files from /template (skip tv.php if this is a Radio portal)
$files = scandir($templateDir);
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    if ($portalType === 'radio' && $file === 'tv.php') continue;

    $src  = $templateDir . '/' . $file;
    $dest = $targetDir . '/' . $file;

    if (is_file($src)) {
        if (!copy($src, $dest) || !file_exists($dest)) {
            $err = error_get_last();
            die("Failed to copy '{$file}'. Reason: " . ($err['message'] ?? 'Copy failed'));
        }
    }
}

// 6. Generate config.php with your shared InfinityFree database & unique table prefix
$db_host = 'sql111.infinityfree.com';
$db_user = 'if0_43447056';
$db_pass = 'Reed09873215'; // Replace with your updated InfinityFree MySQL password
$db_name = 'if0_43447056_ChurchDB';

$configData = "<?php\n"
    . "\$db_host = '{$db_host}';\n"
    . "\$db_user = '{$db_user}';\n"
    . "\$db_pass = '{$db_pass}';\n"
    . "\$db_name = '{$db_name}';\n"
    . "\$table_prefix = '{$tablePrefix}';\n"
    . "\$portal_type = '{$portalType}';\n"
    . "\$org_name = '" . addslashes($rawName) . "';\n";

$configFile = $targetDir . '/config.php';
if (file_put_contents($configFile, $configData) === false || !file_exists($configFile)) {
    die("Error: Folder created, but config.php could not be written.");
}

// 7. Create the organization's isolated table inside if0_43447056_ChurchDB
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Folder created, but database connection failed: " . $conn->connect_error);
}

$prayersTable = $tablePrefix . 'prayers';
$sql = "CREATE TABLE IF NOT EXISTS `{$prayersTable}` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `prayer_request` TEXT NOT NULL,
    `status` VARCHAR(50) DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!$conn->query($sql)) {
    die("Folder created, but table creation failed: " . $conn->error);
}
$conn->close();

// 8. Redirect or display verified link
$portalUrl = "http://" . $_SERVER['HTTP_HOST'] . "/" . $folderSlug . "/";
echo "Success! Portal created at <a href='{$portalUrl}'>{$portalUrl}</a> (Table: {$prayersTable})";
?>
