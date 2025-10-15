<?php
/**
 * 變更密碼頁面
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// 要求登入
Auth::requireLogin();

$admin = Auth::getCurrentAdmin();
$db = new Database();

$error = '';
$success = '';

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $newPassword = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // 驗證輸入
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = '請填寫所有欄位';
    } elseif ($newPassword !== $confirmPassword) {
        $error = '新密碼與確認密碼不一致';
    } elseif (strlen($newPassword) < 6) {
        $error = '新密碼長度至少需要 6 個字元';
    } else {
        // 驗證當前密碼
        if (!$db->verifyAdminPassword($admin['id'], $currentPassword)) {
            $error = '當前密碼錯誤';
        } else {
            // 更新密碼
            try {
                $result = $db->updateAdminPassword($admin['id'], $newPassword);
                if ($result) {
                    $success = '密碼已成功更新!';
                    // 清空表單
                    $_POST = [];
                } else {
                    $error = '密碼更新失敗,請稍後再試';
                }
            } catch (Exception $e) {
                $error = '系統錯誤: ' . $e->getMessage();
                error_log('Password change error: ' . $e->getMessage());
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>變更密碼 - STOP-Bang 問卷系統</title>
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
                <a href="change_password.php" class="nav-link active">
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
                <h1>變更密碼</h1>
            </div>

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

            <div class="form-container" style="max-width: 600px;">
                <div class="info-banner" style="margin-bottom: 25px;">
                    <strong>安全提醒:</strong>
                    <ul style="margin: 10px 0 0 20px; line-height: 1.8;">
                        <li>密碼長度至少需要 6 個字元</li>
                        <li>建議使用英文、數字和符號的組合</li>
                        <li>請勿使用過於簡單的密碼</li>
                        <li>定期更換密碼以保護帳號安全</li>
                    </ul>
                </div>

                <form method="POST" action="" class="admin-form">
                    <div class="form-group">
                        <label for="current_password">當前密碼 <span class="required">*</span></label>
                        <input type="password" id="current_password" name="current_password"
                               required autofocus autocomplete="current-password">
                    </div>

                    <div class="form-group">
                        <label for="new_password">新密碼 <span class="required">*</span></label>
                        <input type="password" id="new_password" name="new_password"
                               minlength="6" required autocomplete="new-password">
                        <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                            至少 6 個字元
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">確認新密碼 <span class="required">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password"
                               minlength="6" required autocomplete="new-password">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">更新密碼</button>
                        <a href="dashboard.php" class="btn btn-secondary">取消</a>
                    </div>
                </form>
            </div>

            <div class="warning" style="max-width: 600px; margin-top: 30px;">
                <strong>注意事項:</strong><br>
                變更密碼後,您將繼續保持登入狀態。如果忘記新密碼,請聯繫系統管理員重設。
            </div>
        </main>
    </div>

    <script>
        // 密碼強度檢查
        document.getElementById('new_password').addEventListener('input', function(e) {
            const password = e.target.value;
            let strength = 0;

            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            const strengthText = ['很弱', '弱', '中等', '強', '很強'];
            const strengthColor = ['#e74c3c', '#e67e22', '#f39c12', '#2ecc71', '#27ae60'];

            // 可選: 顯示密碼強度指示器
            // 這裡暫時只在 console 顯示
            if (password.length > 0) {
                console.log('密碼強度: ' + strengthText[strength] || '很弱');
            }
        });

        // 確認密碼驗證
        document.getElementById('confirm_password').addEventListener('input', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = e.target.value;

            if (confirmPassword && newPassword !== confirmPassword) {
                e.target.setCustomValidity('密碼不一致');
            } else {
                e.target.setCustomValidity('');
            }
        });
    </script>
</body>
</html>
