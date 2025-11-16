<?php
/**
 * ShippingNet Installer - Step 4: Create Configuration
 * This step creates the final configuration and initializes the database
 */

session_start();

$dbConfig = $_SESSION['db_config'] ?? null;

if (!$dbConfig) {
    header('Location: step3.php');
    exit;
}

$installationComplete = false;

// Handle installation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'install') {
    header('Content-Type: application/json');

    try {
        // Update main.inc with database configuration
        $mainIncFile = dirname(__DIR__) . '/main.inc';

        if (file_exists($mainIncFile)) {
            $content = file_get_contents($mainIncFile);

            // Update database configuration
            $content = preg_replace("/define\('DB_HOST',\s*'[^']*'\);/", "define('DB_HOST', '{$dbConfig['host']}');", $content);
            $content = preg_replace("/define\('DB_NAME',\s*'[^']*'\);/", "define('DB_NAME', '{$dbConfig['name']}');", $content);
            $content = preg_replace("/define\('DB_USER',\s*'[^']*'\);/", "define('DB_USER', '{$dbConfig['user']}');", $content);
            $content = preg_replace("/define\('DB_PASS',\s*'[^']*'\);/", "define('DB_PASS', '{$dbConfig['pass']}');", $content);

            file_put_contents($mainIncFile, $content);
        }

        // Create database tables
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create sample tables
        $sql = "
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `email` VARCHAR(100) NOT NULL,
            `full_name` VARCHAR(100),
            `role` ENUM('admin', 'user') DEFAULT 'user',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `shipments` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `tracking_number` VARCHAR(50) NOT NULL UNIQUE,
            `sender_name` VARCHAR(100) NOT NULL,
            `sender_address` TEXT,
            `recipient_name` VARCHAR(100) NOT NULL,
            `recipient_address` TEXT,
            `status` ENUM('pending', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending',
            `created_by` INT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `settings` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `key` VARCHAR(50) NOT NULL UNIQUE,
            `value` TEXT,
            `description` VARCHAR(255),
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

        $pdo->exec($sql);

        // Insert default settings
        $pdo->exec("INSERT INTO `settings` (`key`, `value`, `description`) VALUES
            ('site_name', 'ShippingNet', 'Website name'),
            ('site_email', 'admin@shippingnet.com', 'Contact email'),
            ('installation_date', NOW(), 'Installation date')
            ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)
        ");

        // Create default admin user (password: admin123)
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `role`) VALUES
            ('admin', '{$hashedPassword}', 'admin@shippingnet.com', 'Administrator', 'admin')
            ON DUPLICATE KEY UPDATE `username` = 'admin'
        ");

        // Mark installation as complete
        $_SESSION['installation_complete'] = true;

        echo json_encode([
            'success' => true,
            'message' => 'ติดตั้งระบบสำเร็จ!'
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
    }
    exit;
}

$installationComplete = $_SESSION['installation_complete'] ?? false;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Step 4: สร้าง Config</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .installer-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 900px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 15px;
        }

        .steps-container {
            display: flex;
            flex-direction: column;
            padding: 30px;
            background: #f8f9fa;
            position: relative;
        }

        .steps-container::before {
            content: '';
            position: absolute;
            left: 54px;
            top: 30px;
            bottom: 30px;
            width: 3px;
            background: #e0e0e0;
            z-index: 0;
        }

        .step {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
            padding: 15px 0;
        }

        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            border: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #999;
            transition: all 0.3s ease;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .step.active .step-circle {
            background: #667eea;
            border-color: #667eea;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
        }

        .step.completed .step-circle {
            background: #10b981;
            border-color: #10b981;
            color: white;
        }

        .step-label {
            font-size: 15px;
            color: #666;
            font-weight: 500;
        }

        .step.active .step-label {
            color: #667eea;
            font-weight: 600;
        }

        .step.completed .step-label {
            color: #10b981;
            font-weight: 600;
        }

        .content {
            padding: 40px;
        }

        .content h2 {
            color: #1f2937;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .content p {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 25px;
            margin: 20px 0;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #374151;
        }

        .info-value {
            color: #6b7280;
            font-family: monospace;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 10px;
        }

        button, .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover:not(:disabled) {
            background: #059669;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #ffffff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .install-section {
            text-align: center;
            padding: 30px 0;
        }
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="header">
            <h1>ShippingNet Installation</h1>
            <p>ติดตั้งและตั้งค่าระบบเริ่มต้น</p>
        </div>

        <div class="steps-container">
            <div class="step completed">
                <div class="step-circle">✓</div>
                <div class="step-label">ตรวจสอบไฟล์</div>
            </div>
            <div class="step completed">
                <div class="step-circle">✓</div>
                <div class="step-label">ตรวจสอบระบบ</div>
            </div>
            <div class="step completed">
                <div class="step-circle">✓</div>
                <div class="step-label">ตั้งค่า Database</div>
            </div>
            <div class="step active">
                <div class="step-circle">4</div>
                <div class="step-label">สร้าง Config</div>
            </div>
            <div class="step">
                <div class="step-circle">5</div>
                <div class="step-label">เสร็จสิ้น</div>
            </div>
        </div>

        <div class="content">
            <h2>สร้าง Configuration และ Database</h2>
            <p>ตรวจสอบการตั้งค่าและเริ่มการติดตั้ง</p>

            <div id="alertBox" class="alert alert-info show">
                กรุณาตรวจสอบข้อมูลด้านล่างก่อนเริ่มการติดตั้ง
            </div>

            <div class="info-box">
                <div class="info-item">
                    <span class="info-label">📁 ไฟล์ Config:</span>
                    <span class="info-value">main.inc</span>
                </div>
                <div class="info-item">
                    <span class="info-label">🗄️ Database Host:</span>
                    <span class="info-value"><?php echo htmlspecialchars($dbConfig['host']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">💾 Database Name:</span>
                    <span class="info-value"><?php echo htmlspecialchars($dbConfig['name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">👤 Database User:</span>
                    <span class="info-value"><?php echo htmlspecialchars($dbConfig['user']); ?></span>
                </div>
            </div>

            <?php if (!$installationComplete): ?>
            <div class="install-section">
                <button class="btn btn-success" onclick="startInstallation()" id="installBtn" style="font-size: 18px; padding: 15px 40px;">
                    🚀 เริ่มการติดตั้ง
                </button>
            </div>
            <?php endif; ?>

            <div class="button-group">
                <a href="step3.php" class="btn btn-secondary">
                    ← ย้อนกลับ
                </a>
                <button class="btn btn-primary" onclick="nextStep()" id="nextBtn" <?php echo !$installationComplete ? 'disabled' : ''; ?>>
                    ถัดไป →
                </button>
            </div>
        </div>
    </div>

    <script>
        function startInstallation() {
            const btn = document.getElementById('installBtn');
            const nextBtn = document.getElementById('nextBtn');
            const alertBox = document.getElementById('alertBox');
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>กำลังติดตั้ง...';

            const formData = new FormData();
            formData.append('action', 'install');

            fetch('step4.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alertBox.className = 'alert show ' + (data.success ? 'alert-success' : 'alert-error');
                alertBox.textContent = data.message;

                if (data.success) {
                    nextBtn.disabled = false;
                    btn.style.display = 'none';
                } else {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            })
            .catch(error => {
                alertBox.className = 'alert show alert-error';
                alertBox.textContent = 'เกิดข้อผิดพลาด: ' + error;
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }

        function nextStep() {
            window.location.href = 'step5.php';
        }
    </script>
</body>
</html>
