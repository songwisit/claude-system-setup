<?php
/**
 * ShippingNet Installer - Step 3: Database Configuration
 * This step configures the database connection
 */

session_start();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'test_connection') {
    header('Content-Type: application/json');

    $host = $_POST['db_host'] ?? '';
    $name = $_POST['db_name'] ?? '';
    $user = $_POST['db_user'] ?? '';
    $pass = $_POST['db_pass'] ?? '';

    try {
        $dsn = "mysql:host={$host};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Try to create database if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Save to session
        $_SESSION['db_config'] = [
            'host' => $host,
            'name' => $name,
            'user' => $user,
            'pass' => $pass
        ];

        echo json_encode([
            'success' => true,
            'message' => 'เชื่อมต่อฐานข้อมูลสำเร็จ!'
        ]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . $e->getMessage()
        ]);
    }
    exit;
}

// Get saved config from session
$savedConfig = $_SESSION['db_config'] ?? null;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Step 3: ตั้งค่า Database</title>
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

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #6b7280;
            font-size: 13px;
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

        .btn-success:hover {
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
            <div class="step active">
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
            <h2>ตั้งค่าฐานข้อมูล</h2>
            <p>กรุณากรอกข้อมูลการเชื่อมต่อฐานข้อมูล MySQL</p>

            <div id="alertBox" class="alert"></div>

            <form id="dbForm">
                <div class="form-group">
                    <label for="db_host">Database Host</label>
                    <input type="text" id="db_host" name="db_host" value="<?php echo $savedConfig['host'] ?? 'localhost'; ?>" required>
                    <small>ที่อยู่เซิร์ฟเวอร์ฐานข้อมูล (ปกติคือ localhost)</small>
                </div>

                <div class="form-group">
                    <label for="db_name">Database Name</label>
                    <input type="text" id="db_name" name="db_name" value="<?php echo $savedConfig['name'] ?? 'shippingnet'; ?>" required>
                    <small>ชื่อฐานข้อมูล (จะสร้างให้อัตโนมัติหากยังไม่มี)</small>
                </div>

                <div class="form-group">
                    <label for="db_user">Database Username</label>
                    <input type="text" id="db_user" name="db_user" value="<?php echo $savedConfig['user'] ?? 'root'; ?>" required>
                    <small>ชื่อผู้ใช้ฐานข้อมูล</small>
                </div>

                <div class="form-group">
                    <label for="db_pass">Database Password</label>
                    <input type="password" id="db_pass" name="db_pass" value="<?php echo $savedConfig['pass'] ?? ''; ?>">
                    <small>รหัสผ่านฐานข้อมูล (เว้นว่างถ้าไม่มี)</small>
                </div>

                <button type="button" class="btn btn-success" onclick="testConnection()" id="testBtn">
                    ทดสอบการเชื่อมต่อ
                </button>
            </form>

            <div class="button-group">
                <a href="step2.php" class="btn btn-secondary">
                    ← ย้อนกลับ
                </a>
                <button class="btn btn-primary" onclick="nextStep()" id="nextBtn" <?php echo !$savedConfig ? 'disabled' : ''; ?>>
                    ถัดไป →
                </button>
            </div>
        </div>
    </div>

    <script>
        function testConnection() {
            const btn = document.getElementById('testBtn');
            const nextBtn = document.getElementById('nextBtn');
            const alertBox = document.getElementById('alertBox');
            const originalText = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>กำลังทดสอบ...';

            const formData = new FormData();
            formData.append('action', 'test_connection');
            formData.append('db_host', document.getElementById('db_host').value);
            formData.append('db_name', document.getElementById('db_name').value);
            formData.append('db_user', document.getElementById('db_user').value);
            formData.append('db_pass', document.getElementById('db_pass').value);

            fetch('step3.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alertBox.className = 'alert show ' + (data.success ? 'alert-success' : 'alert-error');
                alertBox.textContent = data.message;

                if (data.success) {
                    nextBtn.disabled = false;
                }

                btn.disabled = false;
                btn.innerHTML = originalText;
            })
            .catch(error => {
                alertBox.className = 'alert show alert-error';
                alertBox.textContent = 'เกิดข้อผิดพลาด: ' + error;
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }

        function nextStep() {
            window.location.href = 'step4.php';
        }
    </script>
</body>
</html>
