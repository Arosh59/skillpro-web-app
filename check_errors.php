<!DOCTYPE html>
<html>
<head>
    <title>SkillPro - Error Check Report</title>
    <style>
        body { font-family: 'Courier New', monospace; padding: 30px; background: #1e1e1e; color: #d4d4d4; }
        .section { background: #252526; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #007acc; }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .warning { color: #dcdcaa; }
        h1 { color: #4ec9b0; border-bottom: 2px solid #007acc; padding-bottom: 10px; }
        h2 { color: #569cd6; margin-top: 0; }
        pre { background: #1e1e1e; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #4ec9b0; color: #000; }
        .badge-error { background: #f48771; color: #000; }
    </style>
</head>
<body>

<h1>🔍 SkillPro Web App - Error Check Report</h1>
<p><strong>Generated:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>

<?php
$total_errors = 0;
$total_warnings = 0;
?>

<!-- PHP Syntax Check -->
<div class="section">
    <h2>1. PHP Syntax Check</h2>
    <?php
    $files_to_check = [
        'index.php', 'login.php', 'register.php', 'logout.php', 'courses.php', 'contact.php',
        'admin/index.php', 'admin/courses.php', 'admin/users.php', 'admin/partials/admin_header.php',
        'student/index.php', 'student/courses.php', 'student/partials/student_header.php',
        'instructor/index.php', 'instructor/partials/instructor_header.php',
        'includes/functions.php', 'includes/auth.php', 'includes/header.php', 'includes/footer.php',
    ];
    
    $syntax_errors = 0;
    foreach ($files_to_check as $file) {
        $path = __DIR__ . '/' . $file;
        if (file_exists($path)) {
            $output = [];
            exec("php -l \"$path\" 2>&1", $output, $return_code);
            if ($return_code === 0) {
                echo "<div class='success'>✅ $file</div>";
            } else {
                echo "<div class='error'>❌ $file - ERROR</div>";
                $syntax_errors++;
                $total_errors++;
            }
        } else {
            echo "<div class='warning'>⚠️  $file - FILE NOT FOUND</div>";
            $total_warnings++;
        }
    }
    if ($syntax_errors === 0) {
        echo "<p><span class='badge badge-success'>ALL PASSED</span> No syntax errors found</p>";
    } else {
        echo "<p><span class='badge badge-error'>$syntax_errors ERRORS</span></p>";
    }
    ?>
</div>

<!-- Database Connection -->
<div class="section">
    <h2>2. Database Connection</h2>
    <?php
    try {
        require_once __DIR__ . '/config/db.php';
        echo "<div class='success'>✅ Database connection successful</div>";
        
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "<p><strong>Tables Found:</strong> " . count($tables) . "</p>";
        echo "<pre>";
        foreach ($tables as $table) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo sprintf("%-20s %5d records\n", $table, $count);
        }
        echo "</pre>";
    } catch (Exception $e) {
        echo "<div class='error'>❌ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        $total_errors++;
    }
    ?>
</div>

<!-- Password Verification -->
<div class="section">
    <h2>3. Password Hash Verification</h2>
    <?php
    try {
        $test_user = $pdo->query("SELECT email, password FROM users WHERE role='admin' LIMIT 1")->fetch();
        if ($test_user) {
            $verified = password_verify('password123', $test_user['password']);
            if ($verified) {
                echo "<div class='success'>✅ Password verification: SUCCESS</div>";
                echo "<p>Test User: <code>{$test_user['email']}</code></p>";
                echo "<p>Password: <code>password123</code> (verified)</p>";
            } else {
                echo "<div class='error'>❌ Password verification: FAILED</div>";
                echo "<p>The stored hash does not match 'password123'</p>";
                $total_errors++;
            }
        }
    } catch (Exception $e) {
        echo "<div class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</div>";
        $total_errors++;
    }
    ?>
</div>

<!-- Configuration Check -->
<div class="section">
    <h2>4. Configuration Files</h2>
    <?php
    $config_file = __DIR__ . '/config/db.php';
    if (file_exists($config_file)) {
        echo "<div class='success'>✅ config/db.php exists</div>";
        $config_content = file_get_contents($config_file);
        $checks = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'];
        foreach ($checks as $check) {
            if (strpos($config_content, $check) !== false) {
                echo "<div class='success'>✅ $check defined</div>";
            } else {
                echo "<div class='error'>❌ $check NOT defined</div>";
                $total_errors++;
            }
        }
    } else {
        echo "<div class='error'>❌ config/db.php NOT FOUND</div>";
        $total_errors++;
    }
    ?>
</div>

<!-- File Structure -->
<div class="section">
    <h2>5. Directory Structure</h2>
    <?php
    $dirs = ['admin', 'student', 'instructor', 'includes', 'config', 'assets', 'database'];
    foreach ($dirs as $dir) {
        $path = __DIR__ . '/' . $dir;
        if (is_dir($path) && is_readable($path)) {
            echo "<div class='success'>✅ $dir/ - OK</div>";
        } else {
            echo "<div class='error'>❌ $dir/ - NOT FOUND or NOT READABLE</div>";
            $total_errors++;
        }
    }
    ?>
</div>

<!-- Summary -->
<div class="section">
    <h2>📊 Summary</h2>
    <?php
    echo "<p><strong>Total Errors:</strong> <span class='badge " . ($total_errors === 0 ? 'badge-success' : 'badge-error') . "'>$total_errors</span></p>";
    echo "<p><strong>Total Warnings:</strong> <span class='badge " . ($total_warnings === 0 ? 'badge-success' : 'badge-error') . "'>$total_warnings</span></p>";
    
    if ($total_errors === 0 && $total_warnings === 0) {
        echo "<div class='success'><h3>🎉 All Checks Passed!</h3><p>Your application is ready to use.</p></div>";
        echo "<p><a href='login.php' style='background:#007acc;color:#fff;padding:10px 20px;text-decoration:none;border-radius:4px;display:inline-block;'>Go to Login Page</a></p>";
    } else {
        echo "<div class='error'><h3>⚠️  Issues Found</h3><p>Please review the errors and warnings above.</p></div>";
    }
    ?>
</div>

</body>
</html>
