<?php
/**
 * 問卷詳情頁面
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// 要求登入
Auth::requireLogin();

$admin = Auth::getCurrentAdmin();
$db = new Database();

// 取得問卷 ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id === 0) {
    header('Location: dashboard.php');
    exit;
}

// 取得問卷資料
$response = $db->getQuestionnaireResponse($id);

if (!$response) {
    header('Location: dashboard.php?error=not_found');
    exit;
}

// 取得追蹤紀錄
$followUpRecords = $db->getFollowUpRecords($id);

// 問題標題
$questions = [
    'q1' => '打呼?',
    'q2' => '疲勞?',
    'q3' => '觀察到?',
    'q4' => '血壓?',
    'q5' => 'BMI > 35?',
    'q6' => '年紀 > 50?',
    'q7' => '頸圍大號?',
    'q8' => '性別(男)?'
];
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>問卷詳情 - STOP-Bang 問卷系統</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- 側邊欄 -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>STOP-Bang</h2>
                <p>問卷管理系統</p>
            </div>
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link">
                    <span>📋</span> 問卷名單
                </a>
                <a href="change_password.php" class="nav-link">
                    <span>🔑</span> 變更密碼
                </a>
                <a href="logout.php" class="nav-link">
                    <span>🚪</span> 登出
                </a>
            </nav>
            <div class="sidebar-footer">
                <p>登入身份: <strong><?php echo htmlspecialchars($admin['name']); ?></strong></p>
            </div>
        </aside>

        <!-- 主要內容區 -->
        <main class="main-content">
            <div class="content-header">
                <a href="dashboard.php" class="back-link">← 返回列表</a>
                <h1>問卷詳情</h1>
            </div>

            <div class="detail-grid">
                <!-- 基本資料 -->
                <div class="detail-card">
                    <h2>基本資料</h2>
                    <div class="detail-row">
                        <span class="detail-label">姓名:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($response['name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">聯絡電話:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($response['phone']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">身高:</span>
                        <span class="detail-value"><?php echo $response['height']; ?> 公分</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">體重:</span>
                        <span class="detail-value"><?php echo $response['weight']; ?> 公斤</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">BMI:</span>
                        <span class="detail-value"><?php echo number_format($response['bmi'], 1); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">填寫時間:</span>
                        <span class="detail-value"><?php echo date('Y-m-d H:i:s', strtotime($response['created_at'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">同意追蹤:</span>
                        <span class="detail-value">
                            <?php if ($response['consent'] === true || $response['consent'] === 't'): ?>
                                <span class="badge badge-success">✓ 是</span>
                            <?php else: ?>
                                <span class="badge badge-gray">✗ 否</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <!-- 評估結果 -->
                <div class="detail-card">
                    <h2>評估結果</h2>
                    <div class="detail-row">
                        <span class="detail-label">總分:</span>
                        <span class="detail-value"><strong style="font-size: 24px;"><?php echo $response['total_score']; ?></strong> 分</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">風險等級:</span>
                        <span class="detail-value">
                            <span class="risk-badge risk-<?php
                                echo $response['risk_level'] === '高度風險' ? 'high' :
                                     ($response['risk_level'] === '中度風險' ? 'medium' : 'low');
                            ?>" style="font-size: 18px; padding: 8px 20px;">
                                <?php echo htmlspecialchars($response['risk_level']); ?>
                            </span>
                        </span>
                    </div>
                </div>

                <!-- 問卷答案 -->
                <div class="detail-card full-width">
                    <h2>問卷答案</h2>
                    <div class="answers-grid">
                        <?php foreach ($questions as $key => $label): ?>
                            <div class="answer-item">
                                <span class="answer-label"><?php echo $label; ?></span>
                                <span class="answer-value <?php echo $response[$key] == 1 ? 'answer-yes' : 'answer-no'; ?>">
                                    <?php echo $response[$key] == 1 ? '✓ 是' : '✗ 否'; ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 追蹤紀錄 -->
                <div class="detail-card full-width">
                    <div class="card-header">
                        <h2>追蹤紀錄</h2>
                        <a href="follow_up.php?action=add&questionnaire_id=<?php echo $id; ?>"
                           class="btn btn-primary btn-small">+ 新增追蹤紀錄</a>
                    </div>

                    <?php if ($followUpRecords && count($followUpRecords) > 0): ?>
                        <div class="follow-up-list">
                            <?php foreach ($followUpRecords as $record): ?>
                                <div class="follow-up-item">
                                    <div class="follow-up-header">
                                        <div>
                                            <strong><?php echo date('Y-m-d', strtotime($record['follow_up_date'])); ?></strong>
                                            <span class="follow-up-method"><?php echo htmlspecialchars($record['contact_method']); ?></span>
                                            <span class="badge badge-<?php
                                                echo $record['status'] === '已完成' ? 'success' :
                                                     ($record['status'] === '已聯絡' ? 'info' : 'warning');
                                            ?>">
                                                <?php echo htmlspecialchars($record['status']); ?>
                                            </span>
                                        </div>
                                        <div class="follow-up-actions">
                                            <a href="follow_up.php?action=edit&id=<?php echo $record['id']; ?>"
                                               class="btn btn-small btn-secondary">編輯</a>
                                        </div>
                                    </div>
                                    <div class="follow-up-content">
                                        <?php echo nl2br(htmlspecialchars($record['notes'])); ?>
                                    </div>
                                    <div class="follow-up-footer">
                                        負責人員: <?php echo htmlspecialchars($record['staff_name']); ?>
                                        | 建立時間: <?php echo date('Y-m-d H:i', strtotime($record['created_at'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>尚無追蹤紀錄</p>
                            <a href="follow_up.php?action=add&questionnaire_id=<?php echo $id; ?>"
                               class="btn btn-primary">新增第一筆追蹤紀錄</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
