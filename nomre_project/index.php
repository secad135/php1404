<?php
// ============================================
// فایل اصلی نمایش
// ============================================

require "config.php";     // اتصال به داده‌ها
require "functions.php";  // اتصال به توابع

// پردازش نمرات
$average = getAverage($students);
$passCount = 0;
$failCount = 0;
$excellentCount = 0;

foreach ($students as $name => $score) {
    $status = getStatus($score, $rules);
    if ($status === "ممتاز") {
        $excellentCount++;
    } elseif ($status === "قبول") {
        $passCount++;
    } else {
        $failCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سیستم نمرات دانش‌آموزان</title>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }
        h1 { color: #2c3e50; text-align: center; }
        table {
            width: 100%;
            max-width: 800px;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th {
            background: #3498db;
            color: #fff;
            padding: 12px;
        }
        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .excellent { color: #27ae60; font-weight: bold; }
        .pass      { color: #2980b9; font-weight: bold; }
        .fail      { color: #e74c3c; font-weight: bold; }
        .summary {
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<h1>📋 گزارش نمرات دانش‌آموزان</h1>

<table>
    <thead>
        <tr>
            <th>ردیف</th>
            <th>نام دانش‌آموز</th>
            <th>نمره</th>
            <th>وضعیت</th>
        </tr>
    </thead>
    <tbody>
        <?php $row = 1; ?>
        <?php foreach ($students as $name => $score): ?>
            <?php
                $status = getStatus($score, $rules);
                $color  = getColor($status);
            ?>
            <tr>
                <td><?php echo $row++; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $score; ?></td>
                <td class="<?php echo $color; ?>"><?php echo $status; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="summary">
    <h3>📊 خلاصه آمار کلاس</h3>
    <p>میانگین نمرات کلاس: <strong><?php echo number_format($average, 2); ?></strong></p>
    <p>تعداد ممتازها: <strong class="excellent"><?php echo $excellentCount; ?></strong></p>
    <p>تعداد قبول‌ها: <strong class="pass"><?php echo $passCount; ?></strong></p>
    <p>تعداد مردودها: <strong class="fail"><?php echo $failCount; ?></strong></p>
</div>

</body>
</html>
