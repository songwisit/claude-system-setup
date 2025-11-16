<?php
/**
 * ShippingNet - Main Application Entry Point
 *
 * This is the main application file. If you're seeing this page and haven't
 * installed the system yet, please navigate to /installer/ to begin installation.
 */

// Check if main.inc exists
$mainIncFile = __DIR__ . '/main.inc';

if (!file_exists($mainIncFile)) {
    // Not installed yet - redirect to installer
    header('Location: installer/index.php');
    exit;
}

// Load configuration
require_once $mainIncFile;

// Simple login check (this would be replaced with actual authentication)
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo defined('SITE_NAME') ? SITE_NAME : 'ShippingNet'; ?></title>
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

        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px;
            text-align: center;
            max-width: 600px;
            width: 100%;
        }

        h1 {
            color: #1f2937;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        p {
            color: #6b7280;
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .login-box {
            background: #f9fafb;
            border-radius: 8px;
            padding: 30px;
            margin-top: 30px;
        }

        .login-box h2 {
            color: #374151;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 15px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            width: 100%;
            padding: 14px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .info-box {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            border-radius: 6px;
            padding: 15px;
            margin-top: 20px;
            text-align: left;
        }

        .info-box p {
            color: #1e40af;
            font-size: 14px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🚢</div>
        <h1><?php echo defined('SITE_NAME') ? SITE_NAME : 'ShippingNet'; ?></h1>
        <p>ระบบจัดการขนส่งและโลจิสติกส์</p>

        <?php if (defined('SITE_NAME')): ?>
        <div class="login-box">
            <h2>เข้าสู่ระบบ</h2>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">เข้าสู่ระบบ</button>
            </form>

            <div class="info-box">
                <p><strong>ℹ️ หมายเหตุ:</strong> นี่เป็นหน้าตัวอย่าง กรุณาพัฒนาระบบ authentication ที่สมบูรณ์</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
