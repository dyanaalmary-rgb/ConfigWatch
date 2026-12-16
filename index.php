<?php
require_once __DIR__ . '/db.php';

$result = $conn->query("SHOW TABLES");
$tableCount = $result ? $result->num_rows : 0;

$tableDescriptions = [
    'users' => 'جدول المستخدمين (المسؤولون والمراجعون وصلاحياتهم)',
    'hosts' => 'جدول السيرفرات أو الأجهزة الخاضعة للمراقبة',
    'monitored_files' => 'جدول ملفات الإعدادات الحساسة المراقبة في كل سيرفر',
    'baselines' => 'جدول النسخ المرجعية السليمة (البصمة الأصلية للملف)',
    'severity_rules' => 'جدول قواعد تحديد درجة خطورة التغيير',
    'change_events' => 'جدول حوادث التغيير المكتشفة عند تعديل أي ملف',
    'review_requests' => 'جدول طلبات المراجعة واعتماد أو رفض التغييرات',
    'preapproved_changes' => 'جدول التغييرات المعتمدة مسبقاً (الصيانة المجدولة)',
    'audit_logs' => 'جدول سجل التدقيق والعمليات لتتبع كل حركة في النظام'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ConfigWatch</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 30px;
            color: #222222;
        }
        .wrapper {
            display: flex;
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }
        .box {
            flex: 1;
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dddddd;
        }
        .en-box {
            direction: ltr;
            text-align: left;
        }
        .ar-box {
            direction: rtl;
            text-align: right;
        }
        .status {
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }
        ul {
            line-height: 1.9;
            padding-left: 20px;
            padding-right: 20px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- العمود الأيسر: إنجليزي -->
        <div class="box en-box">
            <h2>ConfigWatch - Server File Integrity Monitoring</h2>
            <p class="status">Database connected successfully (<?php echo $tableCount; ?> tables found).</p>
            <h3>Database Tables:</h3>
            <ul>
                <?php
                if ($result) {
                    $result->data_seek(0);
                    while ($row = $result->fetch_array()) {
                        echo "<li><strong>" . htmlspecialchars($row[0]) . "</strong></li>";
                    }
                }
                ?>
            </ul>
        </div>

        <!-- العمود الأيمن: عربي -->
        <div class="box ar-box">
            <h2>نظام مراقبة سلامة ملفات السيرفر (ConfigWatch)</h2>
            <p class="status">تم الاتصال بقاعدة البيانات بنجاح (عدد الجداول: <?php echo $tableCount; ?> جداول).</p>
            <h3>شرح الجداول ووظيفة كل جدول:</h3>
            <ul>
                <?php
                if ($result) {
                    $result->data_seek(0);
                    while ($row = $result->fetch_array()) {
                        $tableName = $row[0];
                        $desc = isset($tableDescriptions[$tableName]) ? $tableDescriptions[$tableName] : $tableName;
                        echo "<li><strong>" . htmlspecialchars($tableName) . ":</strong> " . htmlspecialchars($desc) . "</li>";
                    }
                }
                ?>
            </ul>
        </div>
    </div>
</body>
</html>