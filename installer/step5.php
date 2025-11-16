<?php
/**
 * ShippingNet Installer - Step 5: Installation Complete
 * This is the final step showing installation completion
 */

session_start();

if (!isset($_SESSION['installation_complete']) || !$_SESSION['installation_complete']) {
    header('Location: step4.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Complete!</title>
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
        }

        .header-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 18px;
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
            background: #10b981;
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
            background: #10b981;
            border: 3px solid #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            transition: all 0.3s ease;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .step-label {
            font-size: 15px;
            color: #10b981;
            font-weight: 600;
        }

        .content {
            padding: 40px;
        }

        .success-message {
            text-align: center;
            padding: 30px 0;
        }

        .success-message h2 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .success-message p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.8;
        }

        .credentials-box {
            background: #fef3c7;
            border: 2px solid #f59e0b;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
        }

        .credentials-box h3 {
            color: #92400e;
            margin-bottom: 20px;
            text-align: center;
            font-size: 20px;
        }

        .credential-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 20px;
            background: white;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .credential-item:last-child {
            margin-bottom: 0;
        }

        .credential-label {
            font-weight: 600;
            color: #374151;
        }

        .credential-value {
            color: #667eea;
            font-family: monospace;
            font-weight: 600;
        }

        .next-steps {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
        }

        .next-steps h3 {
            color: #374151;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .next-steps ul {
            list-style: none;
            padding: 0;
        }

        .next-steps li {
            padding: 12px 0;
            padding-left: 35px;
            position: relative;
            color: #6b7280;
            line-height: 1.6;
        }

        .next-steps li::before {
            content: '✓';
            position: absolute;
            left: 0;
            font-weight: bold;
            color: #10b981;
            font-size: 20px;
        }

        .warning-box {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }

        .warning-box strong {
            color: #991b1b;
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .warning-box p {
            color: #7f1d1d;
            font-size: 14px;
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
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

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="header">
            <div class="header-icon">🎉</div>
            <h1>ติดตั้งสำเร็จ!</h1>
            <p>ShippingNet พร้อมใช้งานแล้ว</p>
        </div>

        <div class="steps-container">
            <div class="step">
                <div class="step-circle">✓</div>
                <div class="step-label">ตรวจสอบไฟล์</div>
            </div>
            <div class="step">
                <div class="step-circle">✓</div>
                <div class="step-label">ตรวจสอบระบบ</div>
            </div>
            <div class="step">
                <div class="step-circle">✓</div>
                <div class="step-label">ตั้งค่า Database</div>
            </div>
            <div class="step">
                <div class="step-circle">✓</div>
                <div class="step-label">สร้าง Config</div>
            </div>
            <div class="step">
                <div class="step-circle">✓</div>
                <div class="step-label">เสร็จสิ้น</div>
            </div>
        </div>

        <div class="content">
            <div class="success-message">
                <h2>🚀 ระบบพร้อมใช้งาน</h2>
                <p>
                    การติดตั้ง ShippingNet เสร็จสมบูรณ์!<br>
                    คุณสามารถเข้าสู่ระบบด้วยข้อมูลผู้ดูแลระบบด้านล่าง
                </p>
            </div>

            <div class="credentials-box">
                <h3>🔑 ข้อมูลผู้ดูแลระบบ</h3>
                <div class="credential-item">
                    <span class="credential-label">Username:</span>
                    <span class="credential-value">admin</span>
                </div>
                <div class="credential-item">
                    <span class="credential-label">Password:</span>
                    <span class="credential-value">admin123</span>
                </div>
            </div>

            <div class="warning-box">
                <strong>⚠️ คำเตือนด้านความปลอดภัย</strong>
                <p>
                    เพื่อความปลอดภัย กรุณาเปลี่ยนรหัสผ่านผู้ดูแลระบบทันทีหลังจากเข้าสู่ระบบครั้งแรก<br>
                    และลบหรือเปลี่ยนชื่อโฟลเดอร์ "installer" เพื่อป้องกันการเข้าถึงที่ไม่ได้รับอนุญาต
                </p>
            </div>

            <div class="next-steps">
                <h3>📋 ขั้นตอนถัดไป</h3>
                <ul>
                    <li>เข้าสู่ระบบด้วยข้อมูลผู้ดูแลระบบที่แสดงด้านบน</li>
                    <li>เปลี่ยนรหัสผ่านผู้ดูแลระบบในหน้าตั้งค่า</li>
                    <li>ตั้งค่าข้อมูลระบบและบริษัทของคุณ</li>
                    <li>เพิ่มผู้ใช้งานและกำหนดสิทธิ์การเข้าถึง</li>
                    <li>เริ่มใช้งานระบบจัดการขนส่งและโลจิสติกส์</li>
                    <li>ลบหรือเปลี่ยนชื่อโฟลเดอร์ "installer" เพื่อความปลอดภัย</li>
                </ul>
            </div>

            <div class="action-buttons">
                <a href="../index.php" class="btn btn-primary">
                    เข้าสู่ระบบ →
                </a>
                <a href="https://github.com/shippingnet/docs" class="btn btn-secondary" target="_blank">
                    📚 คู่มือการใช้งาน
                </a>
            </div>
        </div>
    </div>

    <script>
        // Confetti effect on page load
        window.addEventListener('load', function() {
            console.log('🎉 Installation Complete!');
        });
    </script>
</body>
</html>
