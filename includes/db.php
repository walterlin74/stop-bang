<?php
/**
 * 資料庫操作類別
 * 提供業務邏輯層的資料庫操作方法
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/supabase_client.php';

class Database {
    private $client;

    public function __construct() {
        $this->client = new SupabaseClient();
    }

    /**
     * 檢查電話號碼是否已存在
     */
    public function isPhoneExists($phone) {
        // 排除預設值 "-" 和空值
        if (empty($phone) || $phone === '-') {
            return false;
        }

        $result = $this->client->select('questionnaire_responses', ['phone' => $phone], null, 1);
        return $result && count($result) > 0;
    }

    /**
     * 儲存問卷回應
     */
    public function saveQuestionnaireResponse($data) {
        return $this->client->insert('questionnaire_responses', $data);
    }

    /**
     * 獲取問卷回應列表
     */
    public function getQuestionnaireResponses($limit = 50, $offset = 0, $filters = []) {
        return $this->client->select(
            'questionnaire_responses',
            $filters,
            'created_at.desc',
            $limit,
            $offset
        );
    }

    /**
     * 獲取單一問卷回應
     */
    public function getQuestionnaireResponse($id) {
        $result = $this->client->select('questionnaire_responses', ['id' => $id]);
        return $result ? $result[0] : null;
    }

    /**
     * 搜尋問卷回應 (支援姓名和電話搜尋)
     */
    public function searchQuestionnaireResponses($keyword) {
        return $this->client->searchMultipleColumns(
            'questionnaire_responses',
            ['name', 'phone'],
            $keyword,
            'created_at.desc',
            100
        );
    }

    /**
     * 新增追蹤紀錄
     */
    public function addFollowUpRecord($data) {
        return $this->client->insert('follow_up_records', $data);
    }

    /**
     * 獲取追蹤紀錄
     */
    public function getFollowUpRecords($questionnaireId) {
        return $this->client->select(
            'follow_up_records',
            ['questionnaire_id' => $questionnaireId],
            'follow_up_date.desc'
        );
    }

    /**
     * 獲取最新追蹤狀態
     */
    public function getLatestFollowUpStatus($questionnaireId) {
        $records = $this->client->select(
            'follow_up_records',
            ['questionnaire_id' => $questionnaireId],
            'follow_up_date.desc',
            1
        );

        if ($records && count($records) > 0) {
            return $records[0]['status'];
        }

        return null;
    }

    /**
     * 更新追蹤紀錄
     */
    public function updateFollowUpRecord($id, $data) {
        return $this->client->update('follow_up_records', ['id' => $id], $data);
    }

    /**
     * 刪除追蹤紀錄
     */
    public function deleteFollowUpRecord($id) {
        return $this->client->delete('follow_up_records', ['id' => $id]);
    }

    /**
     * 驗證管理員登入
     */
    public function verifyAdmin($username, $password) {
        $result = $this->client->select('admins', ['username' => $username]);

        if ($result && count($result) > 0) {
            $admin = $result[0];
            if (password_verify($password, $admin['password'])) {
                return $admin;
            }
        }

        return false;
    }

    /**
     * 獲取管理員資訊
     */
    public function getAdmin($id) {
        $result = $this->client->select('admins', ['id' => $id]);
        return $result ? $result[0] : null;
    }

    /**
     * 統計資料
     */
    public function getStatistics() {
        $all = $this->client->select('questionnaire_responses', [], null, 10000);

        if (!$all) {
            return [
                'total' => 0,
                'high_risk' => 0,
                'medium_risk' => 0,
                'low_risk' => 0,
                'consent_yes' => 0
            ];
        }

        $stats = [
            'total' => count($all),
            'high_risk' => 0,
            'medium_risk' => 0,
            'low_risk' => 0,
            'consent_yes' => 0
        ];

        foreach ($all as $record) {
            if ($record['risk_level'] === '高度風險') {
                $stats['high_risk']++;
            } elseif ($record['risk_level'] === '中度風險') {
                $stats['medium_risk']++;
            } elseif ($record['risk_level'] === '低度風險') {
                $stats['low_risk']++;
            }

            if ($record['consent'] === true || $record['consent'] === 't') {
                $stats['consent_yes']++;
            }
        }

        return $stats;
    }

    /**
     * 更新管理員密碼
     */
    public function updateAdminPassword($adminId, $newPassword) {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->client->update('admins', ['id' => $adminId], ['password' => $passwordHash]);
    }

    /**
     * 驗證管理員當前密碼
     */
    public function verifyAdminPassword($adminId, $password) {
        $admin = $this->getAdmin($adminId);
        if ($admin && password_verify($password, $admin['password'])) {
            return true;
        }
        return false;
    }
}
