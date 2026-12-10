<?php
// ============================================
// فایل توابع
// ============================================

/**
 * تعیین وضعیت دانش‌آموز بر اساس نمره
 * @param float $score نمره دانش‌آموز
 * @param array $rules قوانین نمره‌دهی
 * @return string وضعیت دانش‌آموز
 */
function getStatus($score, $rules) {
    if ($score >= $rules["excellent"]) {
        return "ممتاز";
    } elseif ($score >= $rules["pass"]) {
        return "قبول";
    } else {
        return "مردود";
    }
}

/**
 * تعیین رنگ CSS برای هر وضعیت
 * @param string $status وضعیت دانش‌آموز
 * @return string نام کلاس CSS
 */
function getColor($status) {
    if ($status === "ممتاز") {
        return "excellent";
    } elseif ($status === "قبول") {
        return "pass";
    } else {
        return "fail";
    }
}

/**
 * محاسبه میانگین کلاس
 * @param array $students آرایه دانش‌آموزان
 * @return float میانگین
 */
function getAverage($students) {
    $sum = 0;
    $count = 0;
    foreach ($students as $score) {
        $sum += $score;
        $count++;
    }
    return $sum / $count;
}
?>
