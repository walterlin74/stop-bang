<?php
/**
 * Supabase 配置檔案
 * 請填入您的 Supabase 專案資訊
 */

// Supabase 專案設定
define('SUPABASE_URL', 'https://eyjrtwqqhgdoudkgloux.supabase.co');
define('SUPABASE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImV5anJ0d3FxaGdkb3Vka2dsb3V4Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjAxMTk2MDcsImV4cCI6MjA3NTY5NTYwN30.2RHfQKHi1BIb1lam6qxQPUfm6auMBjptq6ID92vkJCw');

// Session 設定
define('SESSION_NAME', 'stopbang_admin');
define('SESSION_LIFETIME', 7200); // 2 小時

// 網站設定
define('SITE_URL', 'http://localhost:8000');
define('ADMIN_URL', SITE_URL . '/admin');

// 時區設定
date_default_timezone_set('Asia/Taipei');

// 錯誤回報設定 (生產環境請設為 0)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session 啟動
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
