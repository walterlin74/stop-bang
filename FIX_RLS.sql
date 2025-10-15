-- 解決 Row Level Security 問題
-- 請在 Supabase SQL Editor 中執行此檔案

-- 選項 1: 關閉 RLS (適合開發測試,不建議用於生產環境)
ALTER TABLE admins DISABLE ROW LEVEL SECURITY;
ALTER TABLE questionnaire_responses DISABLE ROW LEVEL SECURITY;
ALTER TABLE follow_up_records DISABLE ROW LEVEL SECURITY;

-- 選項 2: 設定 RLS 政策允許匿名存取 (較安全,但仍需謹慎)
-- 如果您選擇此選項,請註解掉上面的 DISABLE 語句,改用以下政策:

/*
-- 允許匿名讀取和寫入所有資料表
CREATE POLICY "Allow anonymous access" ON admins
    FOR ALL
    USING (true)
    WITH CHECK (true);

CREATE POLICY "Allow anonymous access" ON questionnaire_responses
    FOR ALL
    USING (true)
    WITH CHECK (true);

CREATE POLICY "Allow anonymous access" ON follow_up_records
    FOR ALL
    USING (true)
    WITH CHECK (true);
*/

-- 執行後,請重新嘗試登入
