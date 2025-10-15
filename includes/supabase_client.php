<?php
/**
 * Supabase REST API 客戶端
 * 用於與 Supabase 資料庫進行互動
 */

class SupabaseClient {
    private $url;
    private $key;

    public function __construct() {
        $this->url = SUPABASE_URL;
        $this->key = SUPABASE_KEY;
    }

    /**
     * 執行 API 請求
     */
    private function request($method, $endpoint, $data = null) {
        $url = $this->url . '/rest/v1/' . $endpoint;

        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        switch ($method) {
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                break;
            case 'PATCH':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                break;
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
                break;
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300) {
            return json_decode($response, true);
        } else {
            error_log("Supabase API Error: " . $response);
            return false;
        }
    }

    /**
     * 插入資料
     */
    public function insert($table, $data) {
        return $this->request('POST', $table, $data);
    }

    /**
     * 查詢資料
     */
    public function select($table, $filters = [], $order = null, $limit = null, $offset = null) {
        $url = $table . '?select=*';

        foreach ($filters as $key => $value) {
            if (is_array($value)) {
                // 支援運算符 (例如: ['operator' => 'gte', 'value' => 5])
                $url .= '&' . $key . '=' . $value['operator'] . '.' . urlencode($value['value']);
            } else {
                $url .= '&' . $key . '=eq.' . urlencode($value);
            }
        }

        if ($order) {
            $url .= '&order=' . $order;
        }

        if ($limit) {
            $url .= '&limit=' . $limit;
        }

        if ($offset) {
            $url .= '&offset=' . $offset;
        }

        return $this->request('GET', $url);
    }

    /**
     * 更新資料
     */
    public function update($table, $filters, $data) {
        $url = $table . '?';

        foreach ($filters as $key => $value) {
            $url .= $key . '=eq.' . urlencode($value) . '&';
        }

        $url = rtrim($url, '&');

        return $this->request('PATCH', $url, $data);
    }

    /**
     * 刪除資料
     */
    public function delete($table, $filters) {
        $url = $table . '?';

        foreach ($filters as $key => $value) {
            $url .= $key . '=eq.' . urlencode($value) . '&';
        }

        $url = rtrim($url, '&');

        return $this->request('DELETE', $url);
    }

    /**
     * 搜尋資料 (支援模糊搜尋)
     */
    public function search($table, $column, $keyword, $order = null, $limit = null) {
        $url = $table . '?select=*&' . $column . '=ilike.*' . urlencode($keyword) . '*';

        if ($order) {
            $url .= '&order=' . $order;
        }

        if ($limit) {
            $url .= '&limit=' . $limit;
        }

        return $this->request('GET', $url);
    }

    /**
     * 搜尋資料 (支援多欄位 OR 搜尋)
     */
    public function searchMultipleColumns($table, $columns, $keyword, $order = null, $limit = null) {
        // 使用 or 查詢來搜尋多個欄位
        $conditions = [];
        foreach ($columns as $column) {
            $conditions[] = $column . '.ilike.*' . urlencode($keyword) . '*';
        }

        $url = $table . '?select=*&or=(' . implode(',', $conditions) . ')';

        if ($order) {
            $url .= '&order=' . $order;
        }

        if ($limit) {
            $url .= '&limit=' . $limit;
        }

        return $this->request('GET', $url);
    }
}
