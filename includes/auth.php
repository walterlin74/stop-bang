<?php
/**
 * 認證系統
 * 處理管理員登入、登出及權限驗證
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

class Auth {
    /**
     * 檢查是否已登入
     */
    public static function isLoggedIn() {
        return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
    }

    /**
     * 要求必須登入,否則重導向到登入頁
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: ' . ADMIN_URL . '/login.php');
            exit;
        }

        // 檢查 Session 是否過期
        if (isset($_SESSION['last_activity']) &&
            (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            self::logout();
            header('Location: ' . ADMIN_URL . '/login.php?error=session_expired');
            exit;
        }

        // 更新最後活動時間
        $_SESSION['last_activity'] = time();
    }

    /**
     * 登入
     */
    public static function login($username, $password) {
        $username = trim($username);

        if (empty($username) || empty($password)) {
            return [
                'success' => false,
                'message' => '請輸入帳號和密碼'
            ];
        }

        try {
            $db = new Database();
            $admin = $db->verifyAdmin($username, $password);

            if ($admin) {
                // 設定 Session
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['last_activity'] = time();

                // 重新生成 Session ID 防止 Session Fixation 攻擊
                session_regenerate_id(true);

                return [
                    'success' => true,
                    'message' => '登入成功'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => '帳號或密碼錯誤'
                ];
            }
        } catch (Exception $e) {
            error_log('Login error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => '系統錯誤,請稍後再試'
            ];
        }
    }

    /**
     * 登出
     */
    public static function logout() {
        // 清除所有 Session 資料
        $_SESSION = [];

        // 刪除 Session Cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // 銷毀 Session
        session_destroy();
    }

    /**
     * 獲取當前登入的管理員資訊
     */
    public static function getCurrentAdmin() {
        if (!self::isLoggedIn()) {
            return null;
        }

        return [
            'id' => $_SESSION['admin_id'],
            'username' => $_SESSION['admin_username'],
            'name' => $_SESSION['admin_name']
        ];
    }

    /**
     * 生成 CSRF Token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * 驗證 CSRF Token
     */
    public static function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
