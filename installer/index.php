<?php
/**
 * ShippingNet Installer - Welcome Page
 * This is the entry point for the installation process
 */

// Start session for tracking installation progress
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShippingNet Installation - ยินดีต้อนรับ</title>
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
            max-width: 800px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .header p {
            opacity: 0.9;
            font-size: 18px;
        }

        .content {
            padding: 50px 40px;
        }

        .welcome-message {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome-message h2 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .welcome-message p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 40px 0;
        }

        .feature-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-title {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .feature-description {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
        }

        .requirements {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
        }

        .requirements h3 {
            color: #92400e;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .requirements ul {
            list-style: none;
            padding: 0;
        }

        .requirements li {
            color: #78350f;
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }

        .requirements li::before {
            content: '✓';
            position: absolute;
            left: 0;
            font-weight: bold;
            color: #f59e0b;
        }

        .start-button {
            display: block;
            width: 100%;
            padding: 16px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .start-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #9ca3af;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
        }

        @media (max-width: 768px) {
            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="installer-container">
        <div class="header">
            <h1>🚢 ShippingNet</h1>
            <p>ระบบจัดการขนส่งและโลจิสติกส์</p>
        </div>

        <div class="content">
            <div class="welcome-message">
                <h2>ยินดีต้อนรับสู่การติดตั้ง</h2>
                <p>ขอบคุณที่เลือกใช้ ShippingNet! ตัวช่วยติดตั้งนี้จะแนะนำคุณผ่านขั้นตอนการตั้งค่าระบบ<br>
                กระบวนการทั้งหมดใช้เวลาเพียงไม่กี่นาที</p>
            </div>

            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <div class="feature-title">ติดตั้งง่าย</div>
                    <div class="feature-description">ระบบจะตรวจสอบและติดตั้งให้อัตโนมัติ</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <div class="feature-title">ปลอดภัย</div>
                    <div class="feature-description">มีระบบรักษาความปลอดภัยในตัว</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <div class="feature-title">ตั้งค่าได้</div>
                    <div class="feature-description">ปรับแต่งระบบได้ตามต้องการ</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <div class="feature-title">รายงานครบถ้วน</div>
                    <div class="feature-description">ดูข้อมูลและสถิติแบบเรียลไทม์</div>
                </div>
            </div>

            <div class="requirements">
                <h3>📋 ข้อกำหนดของระบบ</h3>
                <ul>
                    <li>PHP 7.4 หรือสูงกว่า</li>
                    <li>MySQL 5.7 หรือ MariaDB 10.2 ขึ้นไป</li>
                    <li>Apache/Nginx Web Server</li>
                    <li>สิทธิ์ในการเขียนไฟล์ในโฟลเดอร์ติดตั้ง</li>
                    <li>PHP Extensions: PDO, mysqli, mbstring, json</li>
                </ul>
            </div>

            <a href="step1.php" class="start-button">
                เริ่มการติดตั้ง →
            </a>
        </div>

        <div class="footer">
            <p>© <?php echo date('Y'); ?> ShippingNet. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
