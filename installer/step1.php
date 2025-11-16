<?php
/**
 * ShippingNet Installer - Step 1: Check main.inc file
 * This step checks for the existence of main.inc and can create it if needed
 */

// Define the path to main.inc (adjust this path as needed)
$mainIncFile = dirname(__DIR__) . '/main.inc';

// Check if main.inc exists
$mainIncExists = file_exists($mainIncFile);

// Determine if user can proceed to next step
$canProceed = $mainIncExists;

// Handle AJAX requests to create main.inc file
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_mainfile') {
    header('Content-Type: application/json');

    try {
        // Create default main.inc content
        $defaultContent = <<<'MAINFILE'
<?php
/**
 * ShippingNet Main Configuration File
 * Created by installer on <?php echo date('Y-m-d H:i:s'); ?>

 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shippingnet');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// System Configuration
define('SITE_URL', 'http://localhost');
define('SITE_NAME', 'ShippingNet');
define('TIMEZONE', 'Asia/Bangkok');

// Security
define('SALT_KEY', '<?php echo bin2hex(random_bytes(32)); ?>');
define('SESSION_LIFETIME', 3600); // 1 hour

// Application Settings
define('DEBUG_MODE', true);
define('ERROR_REPORTING', E_ALL);

// Paths
define('ROOT_PATH', __DIR__);
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('LOG_PATH', ROOT_PATH . '/logs');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting
if (DEBUG_MODE) {
    error_reporting(ERROR_REPORTING);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
MAINFILE;

        // Replace the placeholder dates and random values
        $defaultContent = str_replace('<?php echo date(\'Y-m-d H:i:s\'); ?>', date('Y-m-d H:i:s'), $defaultContent);
        $defaultContent = str_replace('<?php echo bin2hex(random_bytes(32)); ?>', bin2hex(random_bytes(32)), $defaultContent);

        // Create the file
        if (file_put_contents($mainIncFile, $defaultContent) !== false) {
            echo json_encode([
                'success' => true,
                'message' => 'สร้างไฟล์ main.inc สำเร็จ!'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ไม่สามารถสร้างไฟล์ได้ กรุณาตรวจสอบสิทธิ์การเขียนไฟล์'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Step 1: ตรวจสอบไฟล์</title>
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

        /* Progress Steps - Vertical Layout */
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

        /* Content Area */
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

        /* Alert Box */
        .alert {
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .alert-icon {
            font-size: 32px;
            flex-shrink: 0;
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .alert-message {
            font-size: 14px;
            line-height: 1.6;
        }

        .alert.success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert.error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert.info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        /* File Info Box */
        .file-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .file-info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .file-info-item:last-child {
            border-bottom: none;
        }

        .file-info-label {
            font-weight: 600;
            color: #374151;
        }

        .file-info-value {
            color: #6b7280;
            font-family: monospace;
        }

        /* Buttons */
        .button-group {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 10px;
        }

        button {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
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

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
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
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="header">
            <h1>ShippingNet Installation</h1>
            <p>ติดตั้งและตั้งค่าระบบเริ่มต้น</p>
        </div>

        <!-- Progress Steps -->
        <div class="steps-container">
            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-label">ตรวจสอบไฟล์</div>
            </div>
            <div class="step">
                <div class="step-circle">2</div>
                <div class="step-label">ตรวจสอบระบบ</div>
            </div>
            <div class="step">
                <div class="step-circle">3</div>
                <div class="step-label">ตั้งค่า Database</div>
            </div>
            <div class="step">
                <div class="step-circle">4</div>
                <div class="step-label">สร้าง Config</div>
            </div>
            <div class="step">
                <div class="step-circle">5</div>
                <div class="step-label">เสร็จสิ้น</div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content">
            <h2>ตรวจสอบไฟล์ main.inc</h2>
            <p>ระบบจำเป็นต้องมีไฟล์ main.inc สำหรับการตั้งค่าเริ่มต้น</p>

            <?php if ($mainIncExists): ?>
            <!-- ไฟล์มีอยู่แล้ว -->
            <div class="alert success">
                <div class="alert-icon">✅</div>
                <div class="alert-content">
                    <div class="alert-title">พบไฟล์ main.inc แล้ว</div>
                    <div class="alert-message">
                        ระบบตรวจพบไฟล์ main.inc อยู่ในระบบเรียบร้อยแล้ว คุณสามารถดำเนินการต่อไปยังขั้นตอนถัดไปได้
                    </div>
                </div>
            </div>

            <div class="file-info">
                <div class="file-info-item">
                    <span class="file-info-label">📄 ชื่อไฟล์:</span>
                    <span class="file-info-value">main.inc</span>
                </div>
                <div class="file-info-item">
                    <span class="file-info-label">📁 ตำแหน่ง:</span>
                    <span class="file-info-value"><?php echo htmlspecialchars($mainIncFile); ?></span>
                </div>
                <div class="file-info-item">
                    <span class="file-info-label">📊 ขนาดไฟล์:</span>
                    <span class="file-info-value"><?php echo number_format(filesize($mainIncFile)); ?> bytes</span>
                </div>
                <div class="file-info-item">
                    <span class="file-info-label">🕐 แก้ไขล่าสุด:</span>
                    <span class="file-info-value"><?php echo date('Y-m-d H:i:s', filemtime($mainIncFile)); ?></span>
                </div>
            </div>

            <?php else: ?>
            <!-- ไฟล์ไม่มี -->
            <div class="alert error">
                <div class="alert-icon">❌</div>
                <div class="alert-content">
                    <div class="alert-title">ไม่พบไฟล์ main.inc</div>
                    <div class="alert-message">
                        ระบบไม่พบไฟล์ main.inc ในตำแหน่ง:<br>
                        <code style="background:#fff; padding:5px 10px; border-radius:4px; display:inline-block; margin-top:8px;">
                            <?php echo htmlspecialchars($mainIncFile); ?>
                        </code><br><br>
                        กรุณากดปุ่ม "สร้างไฟล์ main.inc" เพื่อสร้างไฟล์ให้อัตโนมัติ
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <button class="btn-success" onclick="createMainFile()" id="createBtn">
                    สร้างไฟล์ main.inc
                </button>
            </div>

            <div class="alert info">
                <div class="alert-icon">💡</div>
                <div class="alert-content">
                    <div class="alert-title">หมายเหตุ</div>
                    <div class="alert-message">
                        ระบบจะสร้างไฟล์ main.inc พร้อมค่าเริ่มต้นให้อัตโนมัติ คุณสามารถแก้ไขค่าต่างๆ ได้ในภายหลัง
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Buttons -->
            <div class="button-group">
                <button class="btn-secondary" onclick="window.location.href='index.php'">
                    ← ย้อนกลับ
                </button>
                <button class="btn-primary" <?php echo !$canProceed ? 'disabled' : ''; ?> onclick="nextStep()">
                    ถัดไป →
                </button>
            </div>
        </div>
    </div>

    <script>
        function createMainFile() {
            const btn = document.getElementById('createBtn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>กำลังสร้างไฟล์...';

            fetch('step1.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=create_mainfile'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    location.reload();
                } else {
                    alert('❌ ' + data.message);
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            })
            .catch(error => {
                alert('เกิดข้อผิดพลาด: ' + error);
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }

        function nextStep() {
            window.location.href = 'step2.php';
        }
    </script>
</body>
</html>
