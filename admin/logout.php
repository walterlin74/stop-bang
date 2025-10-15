<?php
/**
 * 後台登出
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

Auth::logout();

header('Location: login.php');
exit;
