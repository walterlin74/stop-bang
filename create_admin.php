<?php
/**
 * 建立管理員帳號工具
 * 執行此檔案來建立新的管理員帳號
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/supabase_client.php';

echo "=== STOP-Bang 管理員帳號建立工具 ===" . PHP_EOL . PHP_EOL;

// 預設帳號資料
$username = 'admin';
$password = 'admin123';
$name = '系統管理員';

// 產生密碼 hash
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

echo "準備建立管理員帳號..." . PHP_EOL;
echo "帳號: $username" . PHP_EOL;
echo "密碼: $password" . PHP_EOL;
echo "名稱: $name" . PHP_EOL;
echo "密碼 Hash: $passwordHash" . PHP_EOL . PHP_EOL;

// 連接 Supabase
$client = new SupabaseClient();

// 建立管理員帳號
$data = [
    'username' => $username,
    'password' => $passwordHash,
    'name' => $name,
    'created_at' => date('Y-m-d H:i:s')
];

$result = $client->insert('admins', $data);

if ($result) {
    echo "✓ 管理員帳號建立成功!" . PHP_EOL . PHP_EOL;
    echo "您現在可以使用以下資訊登入後台:" . PHP_EOL;
    echo "登入網址: " . ADMIN_URL . "/login.php" . PHP_EOL;
    echo "帳號: $username" . PHP_EOL;
    echo "密碼: $password" . PHP_EOL . PHP_EOL;
    echo "⚠️  重要: 請登入後立即修改密碼!" . PHP_EOL;
} else {
    echo "✗ 建立失敗!" . PHP_EOL;
    echo "可能原因:" . PHP_EOL;
    echo "1. Supabase 連線問題" . PHP_EOL;
    echo "2. admins 資料表不存在" . PHP_EOL;
    echo "3. 帳號已存在" . PHP_EOL;
    echo "請檢查 config.php 中的 Supabase 設定" . PHP_EOL;
}
?>
