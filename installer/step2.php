<?php
/**
 * ShippingNet Installer - Step 2: System Requirements Check
 * This step checks if the system meets all requirements
 */

// Check PHP version
$phpVersion = phpversion();
$phpVersionOk = version_compare($phpVersion, '7.4.0', '>=');

// Check required extensions
$requiredExtensions = ['pdo', 'mysqli', 'mbstring', 'json', 'curl', 'gd'];
$extensionsStatus = [];
foreach ($requiredExtensions as $ext) {
    $extensionsStatus[$ext] = extension_loaded($ext);
}

// Check file permissions
$directories = [
    dirname(__DIR__) => 'Root Directory',
    dirname(__DIR__) . '/uploads' => 'Uploads Directory',
    dirname(__DIR__) . '/logs' => 'Logs Directory'
];

$permissionsStatus = [];
foreach ($directories as $dir => $label) {
    if (!file_exists($dir)) {
        @mkdir($dir, 0755, true);
    }
    $permissionsStatus[$dir] = [
        'label' => $label,
        'exists' => file_exists($dir),
        'writable' => is_writable($dir)
    ];
}

// Determine if can proceed
$canProceed = $phpVersionOk && !in_array(false, $extensionsStatus) &&
              !in_array(false, array_column($permissionsStatus, 'writable'));
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Step 2: ตรวจสอบระบบ</title>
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

        .check-section {
            margin: 30px 0;
        }

        .check-section h3 {
            color: #374151;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e7eb;
        }

        .check-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f9fafb;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .check-label {
            font-weight: 500;
            color: #374151;
        }

        .check-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
        }

        .status-ok {
            color: #10b981;
        }

        .status-error {
            color: #ef4444;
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

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
            <div class="step active">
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

        <div class="content">
            <h2>ตรวจสอบข้อกำหนดของระบบ</h2>
            <p>ตรวจสอบว่าเซิร์ฟเวอร์ของคุณมีข้อกำหนดที่จำเป็นทั้งหมดหรือไม่</p>

            <!-- PHP Version Check -->
            <div class="check-section">
                <h3>🔧 PHP Version</h3>
                <div class="check-item">
                    <span class="check-label">PHP Version (ต้องการ 7.4+)</span>
                    <span class="check-status <?php echo $phpVersionOk ? 'status-ok' : 'status-error'; ?>">
                        <?php echo $phpVersionOk ? '✓' : '✗'; ?>
                        <?php echo $phpVersion; ?>
                    </span>
                </div>
            </div>

            <!-- PHP Extensions Check -->
            <div class="check-section">
                <h3>📦 PHP Extensions</h3>
                <?php foreach ($extensionsStatus as $ext => $loaded): ?>
                <div class="check-item">
                    <span class="check-label"><?php echo strtoupper($ext); ?> Extension</span>
                    <span class="check-status <?php echo $loaded ? 'status-ok' : 'status-error'; ?>">
                        <?php echo $loaded ? '✓ ติดตั้งแล้ว' : '✗ ไม่พบ'; ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Directory Permissions Check -->
            <div class="check-section">
                <h3>📁 File Permissions</h3>
                <?php foreach ($permissionsStatus as $status): ?>
                <div class="check-item">
                    <span class="check-label"><?php echo $status['label']; ?></span>
                    <span class="check-status <?php echo $status['writable'] ? 'status-ok' : 'status-error'; ?>">
                        <?php echo $status['writable'] ? '✓ เขียนได้' : '✗ ไม่สามารถเขียนได้'; ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="button-group">
                <a href="step1.php" class="btn btn-secondary">
                    ← ย้อนกลับ
                </a>
                <a href="step3.php" class="btn btn-primary" <?php echo !$canProceed ? 'style="opacity:0.5; pointer-events:none;"' : ''; ?>>
                    ถัดไป →
                </a>
            </div>
        </div>
    </div>
</body>
</html>
