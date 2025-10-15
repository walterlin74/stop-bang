<?php
/**
 * 問卷提交處理程式
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// 使用 PRG (Post-Redirect-Get) 模式防止重複提交
// 檢查是否為顯示結果頁面
if (isset($_GET['success'])) {
    // 從 Session 取得結果資料
    if (!isset($_SESSION['submit_result'])) {
        header('Location: index.php');
        exit;
    }

    $result_data = $_SESSION['submit_result'];
    $success = $result_data['success'];
    $message = $result_data['message'];
    $name = $result_data['name'];
    $phone = $result_data['phone'];
    $total_score = $result_data['total_score'];
    $risk_level = $result_data['risk_level'];
    $consent = $result_data['consent'];

    // 清除 Session 資料,防止重新整理再次顯示
    unset($_SESSION['submit_result']);

    // 跳到顯示結果的部分
    goto display_result;
}

// 檢查是否為 POST 請求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// 接收表單資料
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$height = isset($_POST['height']) ? floatval($_POST['height']) : 0;
$weight = isset($_POST['weight']) ? floatval($_POST['weight']) : 0;
$bmi = isset($_POST['bmi']) ? floatval($_POST['bmi']) : 0;
$consent = isset($_POST['consent']) ? true : false;

// 接收問卷答案
$q1 = isset($_POST['q1']) ? intval($_POST['q1']) : 0;
$q2 = isset($_POST['q2']) ? intval($_POST['q2']) : 0;
$q3 = isset($_POST['q3']) ? intval($_POST['q3']) : 0;
$q4 = isset($_POST['q4']) ? intval($_POST['q4']) : 0;
$q5 = isset($_POST['q5']) ? intval($_POST['q5']) : 0;
$q6 = isset($_POST['q6']) ? intval($_POST['q6']) : 0;
$q7 = isset($_POST['q7']) ? intval($_POST['q7']) : 0;
$q8 = isset($_POST['q8']) ? intval($_POST['q8']) : 0;

// 接收計算結果
$total_score = isset($_POST['total_score']) ? intval($_POST['total_score']) : 0;
$risk_level = isset($_POST['risk_level']) ? htmlspecialchars($_POST['risk_level']) : '';

// 驗證必要欄位
// 如果同意追蹤,姓名和電話為必填
if ($consent && (empty($name) || empty($phone))) {
    die('錯誤: 同意追蹤時,姓名和聯絡電話為必填欄位');
}

// 身高體重永遠必填
if ($height <= 0 || $weight <= 0) {
    die('錯誤: 請填寫身高和體重');
}

// 檢查電話號碼是否已存在 (只在同意追蹤時檢查)
if ($consent && !empty($phone) && $phone !== '-') {
    $db = new Database();
    if ($db->isPhoneExists($phone)) {
        $success = false;
        $message = '此電話號碼已經填寫過問卷,每個電話號碼僅能記錄一次。';

        // 儲存結果到 Session 並重導向
        $_SESSION['submit_result'] = [
            'success' => $success,
            'message' => $message,
            'name' => $name,
            'phone' => $phone,
            'total_score' => 0,
            'risk_level' => '',
            'consent' => $consent
        ];

        header('Location: submit.php?success=0');
        exit;
    }
}

// 如果總分為 0,重新計算(防止前端未正確傳送)
if ($total_score === 0) {
    $total_score = $q1 + $q2 + $q3 + $q4 + $q5 + $q6 + $q7 + $q8;

    $firstFourScore = $q1 + $q2 + $q3 + $q4;
    $isMale = $q8 === 1;
    $highBMI = $q5 === 1;
    $largeNeck = $q7 === 1;

    $isHighRisk = $total_score >= 5 ||
                  ($firstFourScore >= 2 && $isMale) ||
                  ($firstFourScore >= 2 && $highBMI) ||
                  ($firstFourScore >= 2 && $largeNeck);

    if ($isHighRisk) {
        $risk_level = '高度風險';
    } elseif ($total_score >= 3) {
        $risk_level = '中度風險';
    } else {
        $risk_level = '低度風險';
    }
}

// 準備儲存的資料
// 如果未同意追蹤且沒填寫姓名/電話,使用預設值
$data = [
    'name' => !empty($name) ? $name : '匿名',
    'phone' => !empty($phone) ? $phone : '-',
    'height' => $height,
    'weight' => $weight,
    'bmi' => $bmi,
    'consent' => $consent,
    'q1' => $q1,
    'q2' => $q2,
    'q3' => $q3,
    'q4' => $q4,
    'q5' => $q5,
    'q6' => $q6,
    'q7' => $q7,
    'q8' => $q8,
    'total_score' => $total_score,
    'risk_level' => $risk_level,
    'created_at' => date('Y-m-d H:i:s')
];

// 儲存到資料庫
try {
    if (!isset($db)) {
        $db = new Database();
    }
    $result = $db->saveQuestionnaireResponse($data);

    if ($result) {
        $success = true;
        $message = '問卷已成功提交,感謝您的填寫!';
    } else {
        $success = false;
        $message = '提交失敗,請稍後再試或聯繫管理員。';
    }
} catch (Exception $e) {
    $success = false;
    $message = '系統錯誤: ' . $e->getMessage();
    error_log('Questionnaire submission error: ' . $e->getMessage());
}

// 使用 PRG 模式: 儲存結果到 Session 並重導向
$_SESSION['submit_result'] = [
    'success' => $success,
    'message' => $message,
    'name' => $name,
    'phone' => $phone,
    'total_score' => $total_score,
    'risk_level' => $risk_level,
    'consent' => $consent
];

header('Location: submit.php?success=' . ($success ? '1' : '0'));
exit;

display_result:
// 準備風險描述
if ($risk_level === '高度風險') {
    $riskClass = 'high';
    $riskDescription = '您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>高度風險</strong>。<br><br>
        <strong>總分：' . $total_score . ' 分</strong><br>
        建議您盡快諮詢睡眠專科醫師或耳鼻喉科醫師,進行進一步的睡眠檢查與評估。';
} elseif ($risk_level === '中度風險') {
    $riskClass = 'medium';
    $riskDescription = '您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>中度風險</strong>。<br><br>
        <strong>總分：' . $total_score . ' 分</strong><br>
        建議您諮詢醫療專業人員,評估是否需要進行睡眠檢查。';
} else {
    $riskClass = 'low';
    $riskDescription = '您的評估結果顯示阻塞型睡眠呼吸中止症(OSA)的<strong>低度風險</strong>。<br><br>
        <strong>總分：' . $total_score . ' 分</strong><br>
        目前風險較低,但若有持續的睡眠問題,仍建議諮詢醫療專業人員。';
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>提交結果 - STOP-Bang 問卷</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="upper-container container">
        <img src="img/drsnorehome.png" alt="止鼾專家" class="header-image">
    </div>

    <?php if ($success): ?>
        <div class="container">
            <h1>問卷提交成功</h1>
            <div class="subtitle">感謝您完成 STOP-Bang 問卷</div>

            <!-- 顯示評估結果 -->
            <div id="result" class="result <?php echo $riskClass; ?>" style="display: block;">
                <div class="result-title"><?php echo htmlspecialchars($risk_level); ?></div>
                <div class="result-text"><?php echo $riskDescription; ?></div>
            </div>

            <!-- 個人資訊 -->
            <?php if ($consent): ?>
                <div style="background: #edf2f7; border-radius: 10px; padding: 25px; margin-top: 25px; border: 1px solid #cbd5e0;">
                    <h3 style="color: #1e3a5f; margin-bottom: 15px;">您的資訊</h3>
                    <p style="margin: 15px 0 0 0; color: #2c5282;">
                        <strong>✓</strong> 您已同意診所保存您的聯絡資訊以便後續追蹤
                    </p>
                </div>
            <?php endif; ?>

            <!-- 重要提醒 -->
            <div class="warning">
                <strong>重要提醒：</strong>此問卷僅供初步風險評估參考,不能取代專業醫療診斷。如有疑慮,請諮詢專業醫療人員。
            </div>

            <!-- 返回按鈕 -->
            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="submit-btn" style="display: inline-block; text-decoration: none;">返回首頁</a>
            </div>
        </div>
    <?php else: ?>
        <div class="container">
            <h1>提交失敗</h1>
            <div class="subtitle">很抱歉,您的問卷提交失敗</div>

            <div style="background: #f8d7da; border-left: 4px solid #dc3545; padding: 20px; border-radius: 6px; margin: 30px 0;">
                <strong style="color: #721c24;">錯誤訊息：</strong>
                <p style="color: #721c24; margin: 10px 0 0 0;"><?php echo htmlspecialchars($message); ?></p>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="submit-btn" style="display: inline-block; text-decoration: none;">返回重新填寫</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="container" style="padding: 0;">
        <img src="img/footer.jpg" alt="Footer" class="footer-image">
    </div>
</body>
</html>
