<?php
/**
 * 追蹤紀錄管理頁面
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// 要求登入
Auth::requireLogin();

$admin = Auth::getCurrentAdmin();
$db = new Database();

// 取得操作類型
$action = isset($_GET['action']) ? $_GET['action'] : 'add';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$questionnaireId = isset($_GET['questionnaire_id']) ? intval($_GET['questionnaire_id']) : 0;

$error = '';
$success = '';
$record = null;

// 編輯模式:取得現有紀錄
if ($action === 'edit' && $id > 0) {
    $records = $db->getFollowUpRecords($id);
    if ($records && count($records) > 0) {
        foreach ($records as $r) {
            if ($r['id'] == $id) {
                $record = $r;
                $questionnaireId = $record['questionnaire_id'];
                break;
            }
        }
    }

    if (!$record) {
        header('Location: dashboard.php?error=record_not_found');
        exit;
    }
}

// 取得問卷資料
if ($questionnaireId > 0) {
    $questionnaire = $db->getQuestionnaireResponse($questionnaireId);
    if (!$questionnaire) {
        header('Location: dashboard.php?error=questionnaire_not_found');
        exit;
    }
}

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $followUpDate = isset($_POST['follow_up_date']) ? trim($_POST['follow_up_date']) : '';
    $contactMethod = isset($_POST['contact_method']) ? trim($_POST['contact_method']) : '';
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : '待聯絡';
    $staffName = isset($_POST['staff_name']) ? trim($_POST['staff_name']) : $admin['name'];

    // 驗證
    if (empty($followUpDate) || empty($contactMethod) || empty($notes)) {
        $error = '請填寫所有必要欄位';
    } else {
        $data = [
            'questionnaire_id' => $questionnaireId,
            'follow_up_date' => $followUpDate,
            'contact_method' => $contactMethod,
            'notes' => $notes,
            'status' => $status,
            'staff_name' => $staffName
        ];

        try {
            if ($action === 'edit' && $id > 0) {
                // 更新
                $data['updated_at'] = date('Y-m-d H:i:s');
                $result = $db->updateFollowUpRecord($id, $data);
                if ($result) {
                    $success = '追蹤紀錄已更新';
                    header('Location: detail.php?id=' . $questionnaireId . '&success=updated');
                    exit;
                } else {
                    $error = '更新失敗,請稍後再試';
                }
            } else {
                // 新增
                $data['created_at'] = date('Y-m-d H:i:s');
                $result = $db->addFollowUpRecord($data);
                if ($result) {
                    $success = '追蹤紀錄已新增';
                    header('Location: detail.php?id=' . $questionnaireId . '&success=added');
                    exit;
                } else {
                    $error = '新增失敗,請稍後再試';
                }
            }
        } catch (Exception $e) {
            $error = '系統錯誤: ' . $e->getMessage();
            error_log('Follow-up record error: ' . $e->getMessage());
        }
    }
}

// 處理刪除
if ($action === 'delete' && $id > 0) {
    try {
        $result = $db->deleteFollowUpRecord($id);
        if ($result) {
            header('Location: detail.php?id=' . $questionnaireId . '&success=deleted');
            exit;
        } else {
            $error = '刪除失敗';
        }
    } catch (Exception $e) {
        $error = '系統錯誤: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $action === 'edit' ? '編輯' : '新增'; ?>追蹤紀錄 - STOP-Bang 問卷系統</title>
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
                <a href="detail.php?id=<?php echo $questionnaireId; ?>" class="back-link">← 返回問卷詳情</a>
                <h1><?php echo $action === 'edit' ? '編輯' : '新增'; ?>追蹤紀錄</h1>
            </div>

            <?php if ($questionnaire): ?>
                <div class="info-banner">
                    <strong>受訪者:</strong> <?php echo htmlspecialchars($questionnaire['name']); ?>
                    <span style="margin: 0 15px;">|</span>
                    <strong>電話:</strong> <?php echo htmlspecialchars($questionnaire['phone']); ?>
                    <span style="margin: 0 15px;">|</span>
                    <strong>風險等級:</strong>
                    <span class="risk-badge risk-<?php
                        echo $questionnaire['risk_level'] === '高度風險' ? 'high' :
                             ($questionnaire['risk_level'] === '中度風險' ? 'medium' : 'low');
                    ?>">
                        <?php echo htmlspecialchars($questionnaire['risk_level']); ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" action="" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="follow_up_date">追蹤日期 <span class="required">*</span></label>
                            <input type="date" id="follow_up_date" name="follow_up_date"
                                   value="<?php echo $record ? date('Y-m-d', strtotime($record['follow_up_date'])) : date('Y-m-d'); ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="contact_method">聯絡方式 <span class="required">*</span></label>
                            <select id="contact_method" name="contact_method" required>
                                <option value="">請選擇</option>
                                <option value="電話" <?php echo ($record && $record['contact_method'] === '電話') ? 'selected' : ''; ?>>電話</option>
                                <option value="Line" <?php echo ($record && $record['contact_method'] === 'Line') ? 'selected' : ''; ?>>Line</option>
                                <option value="簡訊" <?php echo ($record && $record['contact_method'] === '簡訊') ? 'selected' : ''; ?>>簡訊</option>
                                <option value="Email" <?php echo ($record && $record['contact_method'] === 'Email') ? 'selected' : ''; ?>>Email</option>
                                <option value="現場" <?php echo ($record && $record['contact_method'] === '現場') ? 'selected' : ''; ?>>現場</option>
                                <option value="其他" <?php echo ($record && $record['contact_method'] === '其他') ? 'selected' : ''; ?>>其他</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">追蹤狀態 <span class="required">*</span></label>
                            <select id="status" name="status" required>
                                <option value="待聯絡" <?php echo ($record && $record['status'] === '待聯絡') ? 'selected' : ''; ?>>待聯絡</option>
                                <option value="已聯絡" <?php echo ($record && $record['status'] === '已聯絡') ? 'selected' : ''; ?>>已聯絡</option>
                                <option value="已完成" <?php echo ($record && $record['status'] === '已完成') ? 'selected' : ''; ?>>已完成</option>
                                <option value="無法聯絡" <?php echo ($record && $record['status'] === '無法聯絡') ? 'selected' : ''; ?>>無法聯絡</option>
                                <option value="無需追蹤" <?php echo ($record && $record['status'] === '無需追蹤') ? 'selected' : ''; ?>>無需追蹤</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="staff_name">負責人員 <span class="required">*</span></label>
                            <input type="text" id="staff_name" name="staff_name"
                                   value="<?php echo $record ? htmlspecialchars($record['staff_name']) : htmlspecialchars($admin['name']); ?>"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">追蹤內容 <span class="required">*</span></label>
                        <textarea id="notes" name="notes" rows="8" required
                                  placeholder="請詳細記錄聯絡內容、受訪者回應、後續處理建議等..."><?php echo $record ? htmlspecialchars($record['notes']) : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $action === 'edit' ? '更新紀錄' : '新增紀錄'; ?>
                        </button>
                        <a href="detail.php?id=<?php echo $questionnaireId; ?>" class="btn btn-secondary">取消</a>

                        <?php if ($action === 'edit' && $id > 0): ?>
                            <a href="follow_up.php?action=delete&id=<?php echo $id; ?>&questionnaire_id=<?php echo $questionnaireId; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('確定要刪除這筆追蹤紀錄嗎?');">刪除紀錄</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
