<?php
/**
 * 後台首頁 - 問卷名單列表
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// 要求登入
Auth::requireLogin();

$admin = Auth::getCurrentAdmin();
$db = new Database();

// 處理搜尋和分頁
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$riskFilter = isset($_GET['risk']) ? $_GET['risk'] : '';
$followUpStatusFilter = isset($_GET['follow_up_status']) ? $_GET['follow_up_status'] : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 20; // 每頁顯示 20 筆

// 取得所有符合條件的問卷列表（用於追蹤狀態篩選和計算總數）
if (!empty($keyword)) {
    $allResponses = $db->searchQuestionnaireResponses($keyword);
} else {
    $filters = [];
    if (!empty($riskFilter)) {
        $filters['risk_level'] = $riskFilter;
    }
    $allResponses = $db->getQuestionnaireResponses(1000, 0, $filters); // 取得足夠多的資料
}

// 如果有追蹤狀態篩選，需要過濾結果
if (!empty($followUpStatusFilter) && $allResponses) {
    $filteredResponses = [];
    foreach ($allResponses as $response) {
        $status = $db->getLatestFollowUpStatus($response['id']);

        // 處理「未追蹤」的情況
        if ($followUpStatusFilter === '未追蹤' && $status === null) {
            $filteredResponses[] = $response;
        } elseif ($status === $followUpStatusFilter) {
            $filteredResponses[] = $response;
        }
    }
    $allResponses = $filteredResponses;
}

// 計算分頁
$totalRecords = $allResponses ? count($allResponses) : 0;
$totalPages = ceil($totalRecords / $perPage);
$page = min($page, max(1, $totalPages)); // 確保頁碼在有效範圍內
$offset = ($page - 1) * $perPage;

// 取得當前頁的資料
$responses = $allResponses ? array_slice($allResponses, $offset, $perPage) : [];

// 取得統計資料
$stats = $db->getStatistics();
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>後台管理 - STOP-Bang 問卷系統</title>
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
                <a href="dashboard.php" class="nav-link active">
                    <span>📋</span> 問卷名單
                </a>
                <a href="change_password.php" class="nav-link">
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
                <h1>問卷名單</h1>
            </div>

            <!-- 統計卡片 -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">總問卷數</div>
                    <div class="stat-value"><?php echo $stats['total']; ?></div>
                </div>
                <div class="stat-card stat-high">
                    <div class="stat-label">高度風險</div>
                    <div class="stat-value"><?php echo $stats['high_risk']; ?></div>
                </div>
                <div class="stat-card stat-medium">
                    <div class="stat-label">中度風險</div>
                    <div class="stat-value"><?php echo $stats['medium_risk']; ?></div>
                </div>
                <div class="stat-card stat-low">
                    <div class="stat-label">低度風險</div>
                    <div class="stat-value"><?php echo $stats['low_risk']; ?></div>
                </div>
            </div>

            <!-- 搜尋與篩選 -->
            <div class="filter-bar">
                <form method="GET" action="dashboard.php" class="search-form">
                    <input type="text" name="keyword" placeholder="搜尋姓名或電話..."
                           value="<?php echo htmlspecialchars($keyword); ?>">
                    <select name="risk">
                        <option value="">全部風險等級</option>
                        <option value="高度風險" <?php echo $riskFilter === '高度風險' ? 'selected' : ''; ?>>高度風險</option>
                        <option value="中度風險" <?php echo $riskFilter === '中度風險' ? 'selected' : ''; ?>>中度風險</option>
                        <option value="低度風險" <?php echo $riskFilter === '低度風險' ? 'selected' : ''; ?>>低度風險</option>
                    </select>
                    <select name="follow_up_status">
                        <option value="">全部追蹤狀態</option>
                        <option value="未追蹤" <?php echo $followUpStatusFilter === '未追蹤' ? 'selected' : ''; ?>>未追蹤</option>
                        <option value="待聯絡" <?php echo $followUpStatusFilter === '待聯絡' ? 'selected' : ''; ?>>待聯絡</option>
                        <option value="已聯絡" <?php echo $followUpStatusFilter === '已聯絡' ? 'selected' : ''; ?>>已聯絡</option>
                        <option value="已完成" <?php echo $followUpStatusFilter === '已完成' ? 'selected' : ''; ?>>已完成</option>
                        <option value="無法聯絡" <?php echo $followUpStatusFilter === '無法聯絡' ? 'selected' : ''; ?>>無法聯絡</option>
                        <option value="無需追蹤" <?php echo $followUpStatusFilter === '無需追蹤' ? 'selected' : ''; ?>>無需追蹤</option>
                    </select>
                    <button type="submit" class="btn btn-primary">搜尋</button>
                    <?php if (!empty($keyword) || !empty($riskFilter) || !empty($followUpStatusFilter)): ?>
                        <a href="dashboard.php" class="btn btn-secondary">清除篩選</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- 問卷列表 -->
            <div class="table-container">
                <?php if ($responses && count($responses) > 0): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>填寫時間</th>
                                <th>姓名</th>
                                <th>電話</th>
                                <th>總分</th>
                                <th>風險等級</th>
                                <th>追蹤狀態</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($responses as $response):
                                $followUpStatus = $db->getLatestFollowUpStatus($response['id']);
                            ?>
                                <tr>
                                    <td><?php echo date('Y-m-d H:i', strtotime($response['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($response['name']); ?></td>
                                    <td><?php echo htmlspecialchars($response['phone']); ?></td>
                                    <td><strong><?php echo $response['total_score']; ?></strong></td>
                                    <td>
                                        <span class="risk-badge risk-<?php
                                            echo $response['risk_level'] === '高度風險' ? 'high' :
                                                 ($response['risk_level'] === '中度風險' ? 'medium' : 'low');
                                        ?>">
                                            <?php echo htmlspecialchars($response['risk_level']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($followUpStatus): ?>
                                            <span class="badge badge-<?php
                                                echo $followUpStatus === '已完成' ? 'success' :
                                                     ($followUpStatus === '已聯絡' ? 'info' :
                                                     ($followUpStatus === '無法聯絡' ? 'danger' :
                                                     ($followUpStatus === '無需追蹤' ? 'gray' : 'warning')));
                                            ?>">
                                                <?php echo htmlspecialchars($followUpStatus); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-gray">未追蹤</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="detail.php?id=<?php echo $response['id']; ?>"
                                           class="btn btn-small btn-primary">查看詳情</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- 分頁導覽 -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <div class="pagination-info">
                                顯示第 <?php echo $offset + 1; ?> 到 <?php echo min($offset + $perPage, $totalRecords); ?> 筆，共 <?php echo $totalRecords; ?> 筆
                            </div>
                            <div class="pagination-links">
                                <?php
                                // 建立查詢參數
                                $queryParams = [];
                                if (!empty($keyword)) $queryParams['keyword'] = $keyword;
                                if (!empty($riskFilter)) $queryParams['risk'] = $riskFilter;
                                if (!empty($followUpStatusFilter)) $queryParams['follow_up_status'] = $followUpStatusFilter;

                                // 上一頁
                                if ($page > 1):
                                    $queryParams['page'] = $page - 1;
                                    $prevUrl = 'dashboard.php?' . http_build_query($queryParams);
                                ?>
                                    <a href="<?php echo $prevUrl; ?>" class="pagination-btn">« 上一頁</a>
                                <?php else: ?>
                                    <span class="pagination-btn disabled">« 上一頁</span>
                                <?php endif; ?>

                                <?php
                                // 頁碼按鈕（顯示當前頁前後各 2 頁）
                                $startPage = max(1, $page - 2);
                                $endPage = min($totalPages, $page + 2);

                                if ($startPage > 1) {
                                    $queryParams['page'] = 1;
                                    $firstUrl = 'dashboard.php?' . http_build_query($queryParams);
                                    echo '<a href="' . $firstUrl . '" class="pagination-number">1</a>';
                                    if ($startPage > 2) {
                                        echo '<span class="pagination-dots">...</span>';
                                    }
                                }

                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $queryParams['page'] = $i;
                                    $pageUrl = 'dashboard.php?' . http_build_query($queryParams);
                                    if ($i == $page) {
                                        echo '<span class="pagination-number active">' . $i . '</span>';
                                    } else {
                                        echo '<a href="' . $pageUrl . '" class="pagination-number">' . $i . '</a>';
                                    }
                                }

                                if ($endPage < $totalPages) {
                                    if ($endPage < $totalPages - 1) {
                                        echo '<span class="pagination-dots">...</span>';
                                    }
                                    $queryParams['page'] = $totalPages;
                                    $lastUrl = 'dashboard.php?' . http_build_query($queryParams);
                                    echo '<a href="' . $lastUrl . '" class="pagination-number">' . $totalPages . '</a>';
                                }
                                ?>

                                <?php
                                // 下一頁
                                if ($page < $totalPages):
                                    $queryParams['page'] = $page + 1;
                                    $nextUrl = 'dashboard.php?' . http_build_query($queryParams);
                                ?>
                                    <a href="<?php echo $nextUrl; ?>" class="pagination-btn">下一頁 »</a>
                                <?php else: ?>
                                    <span class="pagination-btn disabled">下一頁 »</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>暫無問卷資料</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
