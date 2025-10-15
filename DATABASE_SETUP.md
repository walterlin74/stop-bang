# Supabase 資料庫設置說明

本文件說明如何在 Supabase 建立所需的資料表。

## 前置準備

1. 註冊 Supabase 帳號: https://supabase.com
2. 建立新專案
3. 取得專案的 URL 和 API Key

## 更新配置檔

編輯 `workspace/includes/config.php`,填入您的 Supabase 資訊:

```php
define('SUPABASE_URL', 'https://your-project.supabase.co');
define('SUPABASE_KEY', 'your-anon-key-here');
```

## 資料表結構

在 Supabase 的 SQL Editor 中執行以下 SQL 語句來建立資料表。

### 1. 問卷回應表 (questionnaire_responses)

```sql
CREATE TABLE questionnaire_responses (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    height DECIMAL(5,1) NOT NULL,
    weight DECIMAL(5,1) NOT NULL,
    bmi DECIMAL(4,1) NOT NULL,
    consent BOOLEAN DEFAULT FALSE,
    q1 INTEGER NOT NULL CHECK (q1 IN (0, 1)),
    q2 INTEGER NOT NULL CHECK (q2 IN (0, 1)),
    q3 INTEGER NOT NULL CHECK (q3 IN (0, 1)),
    q4 INTEGER NOT NULL CHECK (q4 IN (0, 1)),
    q5 INTEGER NOT NULL CHECK (q5 IN (0, 1)),
    q6 INTEGER NOT NULL CHECK (q6 IN (0, 1)),
    q7 INTEGER NOT NULL CHECK (q7 IN (0, 1)),
    q8 INTEGER NOT NULL CHECK (q8 IN (0, 1)),
    total_score INTEGER NOT NULL CHECK (total_score >= 0 AND total_score <= 8),
    risk_level VARCHAR(20) NOT NULL CHECK (risk_level IN ('低度風險', '中度風險', '高度風險')),
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- 建立索引以提升查詢效能
CREATE INDEX idx_questionnaire_created_at ON questionnaire_responses(created_at DESC);
CREATE INDEX idx_questionnaire_risk_level ON questionnaire_responses(risk_level);
CREATE INDEX idx_questionnaire_name ON questionnaire_responses(name);
CREATE INDEX idx_questionnaire_phone ON questionnaire_responses(phone);
```

### 2. 追蹤紀錄表 (follow_up_records)

```sql
CREATE TABLE follow_up_records (
    id BIGSERIAL PRIMARY KEY,
    questionnaire_id BIGINT NOT NULL REFERENCES questionnaire_responses(id) ON DELETE CASCADE,
    follow_up_date DATE NOT NULL,
    contact_method VARCHAR(50) NOT NULL,
    notes TEXT NOT NULL,
    status VARCHAR(20) NOT NULL CHECK (status IN ('待聯絡', '已聯絡', '已完成', '無法聯絡', '無需追蹤')),
    staff_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
    updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- 建立索引
CREATE INDEX idx_follow_up_questionnaire_id ON follow_up_records(questionnaire_id);
CREATE INDEX idx_follow_up_date ON follow_up_records(follow_up_date DESC);
CREATE INDEX idx_follow_up_status ON follow_up_records(status);
```

### 3. 管理員表 (admins)

```sql
CREATE TABLE admins (
    id BIGSERIAL PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- 建立索引
CREATE INDEX idx_admins_username ON admins(username);
```

### 4. 插入預設管理員帳號

```sql
-- 預設帳號: admin
-- 預設密碼: admin123
-- 注意: 請在正式使用前修改密碼!

INSERT INTO admins (username, password, name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '系統管理員');

-- 上述密碼是 "admin123" 的 bcrypt hash
-- 登入後請立即修改密碼
```

## 修改管理員密碼

如需建立新的管理員帳號或修改密碼,可使用 PHP 產生密碼 hash:

```php
<?php
// 執行此程式碼來產生新密碼的 hash
$password = 'your_new_password';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
```

然後在 Supabase SQL Editor 中執行:

```sql
INSERT INTO admins (username, password, name) VALUES
('new_username', 'hash_value_here', '管理員名稱');

-- 或更新現有管理員密碼
UPDATE admins
SET password = 'hash_value_here'
WHERE username = 'admin';
```

## 權限設置

在 Supabase 中,建議使用 Row Level Security (RLS) 來保護資料:

```sql
-- 啟用 RLS
ALTER TABLE questionnaire_responses ENABLE ROW LEVEL SECURITY;
ALTER TABLE follow_up_records ENABLE ROW LEVEL SECURITY;
ALTER TABLE admins ENABLE ROW LEVEL SECURITY;

-- 允許 service_role key 完全存取 (後端使用)
-- 使用 anon key 時需要透過 API 驗證
```

**注意**: 由於本系統使用 PHP 後端處理所有資料庫操作,且使用 `anon` key,
實際的權限控制是在 PHP 層面進行 (透過 Auth 類別),因此可以選擇不啟用 RLS,
或設置允許 authenticated 角色存取的政策。

## 測試資料

建立一些測試資料以便測試系統:

```sql
-- 插入測試問卷
INSERT INTO questionnaire_responses (
    name, phone, height, weight, bmi, consent,
    q1, q2, q3, q4, q5, q6, q7, q8,
    total_score, risk_level
) VALUES
('王小明', '0912345678', 170.0, 80.0, 27.7, true, 1, 1, 0, 1, 0, 1, 1, 1, 6, '高度風險'),
('李小華', '0923456789', 165.0, 55.0, 20.2, false, 0, 0, 0, 0, 0, 0, 0, 0, 0, '低度風險'),
('張大明', '0934567890', 175.0, 70.0, 22.9, true, 1, 1, 0, 1, 0, 0, 0, 1, 4, '中度風險');

-- 插入測試追蹤紀錄
INSERT INTO follow_up_records (
    questionnaire_id, follow_up_date, contact_method,
    notes, status, staff_name
) VALUES
(1, CURRENT_DATE, '電話', '已聯絡受訪者,建議儘快就診', '已聯絡', '護理師小陳');
```

## 檢查資料表

建立完成後,可執行以下 SQL 確認資料表已正確建立:

```sql
SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'public'
AND table_name IN ('questionnaire_responses', 'follow_up_records', 'admins');

-- 檢查各表的欄位
SELECT column_name, data_type
FROM information_schema.columns
WHERE table_name = 'questionnaire_responses';
```

## 常見問題

### Q: 無法連線到 Supabase
A: 檢查 `config.php` 中的 URL 和 API Key 是否正確,確保使用的是 `anon` public key。

### Q: 插入資料時出現權限錯誤
A: 確認 RLS 政策設置,或暫時關閉 RLS 進行測試。

### Q: 密碼驗證失敗
A: 確認使用 PHP 7.1+ 的 `password_hash()` 和 `password_verify()` 函數。

## 備份與還原

定期備份資料:

```sql
-- 匯出問卷資料
COPY questionnaire_responses TO '/path/to/backup.csv' CSV HEADER;

-- 匯出追蹤紀錄
COPY follow_up_records TO '/path/to/follow_up_backup.csv' CSV HEADER;
```

## 完成

完成以上步驟後,您的 STOP-Bang 問卷系統就可以開始使用了!

預設登入資訊:
- 帳號: `admin`
- 密碼: `admin123`

**重要提醒: 請立即修改預設密碼!**
