# STOP-Bang 問卷系統

完整的 STOP-Bang 阻塞型睡眠呼吸中止症風險評估系統,包含前台問卷填寫和後台管理功能。

## 系統架構

- **前台**: 繁體中文問卷介面,自動計算風險等級
- **後台**: 管理員登入系統,名單管理,追蹤紀錄功能
- **技術棧**: PHP 7.1 + Supabase (PostgreSQL)

## 功能特點

### 前台功能
- ✅ 友善的問卷填寫介面
- ✅ 自動計算 BMI
- ✅ 即時風險評估 (低/中/高度風險)
- ✅ 資料儲存到雲端資料庫
- ✅ 同意追蹤選項
- ✅ RWD 響應式設計

### 後台功能
- ✅ 帳號密碼登入
- ✅ 統計資料儀表板
- ✅ 問卷名單查詢與篩選
- ✅ 詳細資料檢視
- ✅ 追蹤紀錄管理 (新增/編輯/刪除)
- ✅ Session 管理與安全防護

## 安裝步驟

### 1. 環境需求

- PHP 7.1 或更高版本
- cURL 擴充套件
- Supabase 帳號 (免費方案即可)
- Web Server (Apache/Nginx)

### 2. 部署步驟

#### 2.1 下載檔案

將 `workspace/` 目錄中的所有檔案上傳到您的 Web Server。

#### 2.2 設置 Supabase

1. 前往 https://supabase.com 註冊帳號
2. 建立新專案
3. 在 SQL Editor 中執行 `DATABASE_SETUP.md` 中的 SQL 語句
4. 記下專案的 URL 和 anon/public API Key

#### 2.3 配置系統

編輯 `workspace/includes/config.php`:

```php
define('SUPABASE_URL', 'https://your-project.supabase.co');
define('SUPABASE_KEY', 'your-anon-key-here');
```

將 `your-project` 和 `your-anon-key-here` 替換為您的實際資訊。

### 3. 測試系統

1. **前台測試**: 訪問 `http://your-domain/workspace/index.php`
2. **後台測試**: 訪問 `http://your-domain/workspace/admin/login.php`

預設登入資訊:
- 帳號: `admin`
- 密碼: `admin123`

⚠️ **重要**: 登入後請立即修改密碼!

## 目錄結構

```
workspace/
├── index.php                    # 前台問卷頁面
├── submit.php                   # 問卷提交處理
├── includes/                    # 核心功能類別
│   ├── config.php              # 系統配置
│   ├── supabase_client.php     # Supabase API 客戶端
│   ├── db.php                  # 資料庫操作類別
│   └── auth.php                # 認證系統
├── admin/                       # 後台管理
│   ├── login.php               # 登入頁面
│   ├── logout.php              # 登出
│   ├── dashboard.php           # 問卷名單列表
│   ├── detail.php              # 問卷詳情
│   ├── follow_up.php           # 追蹤紀錄管理
│   └── css/
│       └── admin.css           # 後台樣式
├── css/
│   └── styles.css              # 前台樣式
└── img/                         # 圖片資源
    ├── background.jpg
    ├── drsnorehome.png
    └── footer.jpg
```

## 使用說明

### 前台操作

1. 填寫基本資料 (姓名、電話、身高、體重)
2. BMI 會自動計算
3. 回答 8 題 STOP-Bang 問卷
4. 勾選是否同意追蹤
5. 提交後查看風險評估結果

### 後台操作

#### 查看問卷列表
- 首頁顯示所有問卷統計
- 可依姓名、電話搜尋
- 可依風險等級篩選

#### 查看詳情
- 點擊「查看詳情」查看完整問卷資料
- 顯示所有答案和風險評估結果

#### 追蹤管理
1. 在詳情頁面點擊「新增追蹤紀錄」
2. 填寫追蹤日期、聯絡方式、內容
3. 選擇追蹤狀態 (待聯絡/已聯絡/已完成等)
4. 儲存後可隨時編輯或刪除

## 資料庫結構

### questionnaire_responses (問卷回應)
- 基本資料: 姓名、電話、身高、體重、BMI
- 8 題答案 (q1-q8)
- 總分、風險等級
- 同意追蹤、填寫時間

### follow_up_records (追蹤紀錄)
- 關聯問卷 ID
- 追蹤日期、聯絡方式
- 追蹤內容、狀態
- 負責人員、建立/更新時間

### admins (管理員)
- 帳號、加密密碼
- 姓名、建立時間

## 安全功能

- ✅ 密碼 bcrypt 加密
- ✅ Session 管理 (2小時過期)
- ✅ Session Fixation 防護
- ✅ SQL Injection 防護 (Prepared Statements)
- ✅ XSS 防護 (htmlspecialchars)
- ✅ CSRF Token 支援

## 維護與管理

### 新增管理員

使用 PHP 產生密碼 hash:

```php
<?php
$password = 'new_password';
echo password_hash($password, PASSWORD_DEFAULT);
?>
```

然後在 Supabase SQL Editor 執行:

```sql
INSERT INTO admins (username, password, name)
VALUES ('new_admin', 'hash_value', '新管理員');
```

### 備份資料

定期從 Supabase 匯出資料進行備份。

### 監控日誌

檢查 PHP 錯誤日誌以追蹤系統問題。

## 常見問題

**Q: 無法連線到 Supabase?**
A: 檢查 config.php 中的 URL 和 API Key 是否正確。

**Q: 登入失敗?**
A: 確認管理員帳號已在資料庫中建立,密碼使用 bcrypt hash。

**Q: 無法提交問卷?**
A: 檢查 PHP cURL 擴充是否已啟用,確認 Supabase 連線正常。

**Q: 圖片無法顯示?**
A: 確認 `img/` 目錄中的圖片檔案存在且路徑正確。

## 技術支援

詳細的資料庫設置說明請參考 `DATABASE_SETUP.md`。

## 授權

本系統專為 STOP-Bang 問卷評估設計,僅供合法醫療用途使用。

---

**最後更新**: 2025
**版本**: 1.0.0
