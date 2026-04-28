<?php
session_start();
require 'config.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
    if ($_POST['password'] === $ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "비밀번호가 틀렸습니다.";
    }
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>관리자 로그인</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.8/dist/web/static/pretendard.css" />
    <style>
        body { font-family:'Pretendard', sans-serif; background:#f1f5f9; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .login-box { background:white; padding:40px; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.05); text-align:center; }
        input { padding:12px; width:100%; box-sizing:border-box; margin-bottom:20px; border:1px solid #cbd5e1; border-radius:8px; font-size:16px; }
        button { background:#4F46E5; color:white; border:none; padding:12px; width:100%; border-radius:8px; cursor:pointer; font-weight:bold; font-size:16px; transition:0.3s; }
        button:hover { background:#4338CA; }
        p.error { color:red; font-size:14px; }
        h2 { margin-top:0; color:#1e293b; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>관리자 도구</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="비밀번호를 입력하세요" required autofocus>
            <button type="submit">로그인</button>
        </form>
    </div>
</body>
</html>
<?php
    exit();
}

// 데이터 조회
$stmt = $pdo->query("SELECT * FROM responses ORDER BY created_at DESC");
$responses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($responses);
$totalScore = 0;

// 차트 데이터 집계 변수
$q1_counts = [];
$q3_counts = [];
$q4_counts = [];
$q7_counts = [];

foreach($responses as $r) {
    $totalScore += $r['q7_score'];
    
    // Q1
    $q1 = $r['q1_source'];
    $q1_counts[$q1] = ($q1_counts[$q1] ?? 0) + 1;
    
    // Q3
    $q3 = $r['q3_impression'];
    $q3_counts[$q3] = ($q3_counts[$q3] ?? 0) + 1;

    // Q4
    $q4 = $r['q4_findability'];
    $q4_counts[$q4] = ($q4_counts[$q4] ?? 0) + 1;

    // Q7
    $q7 = $r['q7_score'];
    $q7_counts[$q7] = ($q7_counts[$q7] ?? 0) + 1;
}

$avgScore = $total > 0 ? round($totalScore / $total, 1) : 0;

// Q7은 0~10까지 순서대로 정렬하기 위해 처리
ksort($q7_counts);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>피드백 관리자 대시보드</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.8/dist/web/static/pretendard.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family:'Pretendard', sans-serif; background:#f8fafc; margin:0; padding:40px; color:#334155; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .logout-btn { background:#ef4444; color:white; padding:8px 16px; text-decoration:none; border-radius:6px; font-size:14px; transition:0.3s; }
        .logout-btn:hover { background:#dc2626; }
        .summary-cards { display:flex; gap:20px; margin-bottom:30px; }
        .card { background:white; padding:24px; border-radius:12px; box-shadow:0 4px 6px rgba(0,0,0,0.05); flex:1; border:1px solid #e2e8f0; }
        .card h3 { margin:0 0 10px 0; color:#64748b; font-size:16px; font-weight:500; }
        .card .value { font-size:32px; font-weight:700; color:#4F46E5; }
        
        /* 차트 그리드 영역 */
        .charts-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:30px; }
        .chart-box { background:white; padding:24px; border-radius:12px; box-shadow:0 4px 6px rgba(0,0,0,0.05); border:1px solid #e2e8f0; }
        .chart-box h3 { margin-top:0; margin-bottom:20px; color:#1e293b; font-size:16px; }
        .chart-container { position:relative; height:250px; width:100%; }
        
        .table-container { overflow-x:auto; background:white; border-radius:12px; box-shadow:0 4px 6px rgba(0,0,0,0.05); border:1px solid #e2e8f0; }
        table { width:100%; border-collapse:collapse; min-width:1000px; }
        th, td { padding:16px; text-align:left; border-bottom:1px solid #e2e8f0; font-size:14px; }
        th { background:#f1f5f9; font-weight:600; color:#475569; white-space:nowrap; }
        tr:last-child td { border-bottom:none; }
        tr:hover { background:#f8fafc; }
        .badge { background:#e0e7ff; color:#4338ca; padding:6px 10px; border-radius:6px; font-size:13px; font-weight:500; display:inline-block; }
        
        @media(max-width: 900px) {
            .charts-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; color:#0f172a;">피드백 관리자 대시보드</h1>
        <a href="?logout=1" class="logout-btn">로그아웃</a>
    </div>

    <div class="summary-cards">
        <div class="card">
            <h3>총 응답 수</h3>
            <div class="value"><?= $total ?> 명</div>
        </div>
        <div class="card">
            <h3>평균 추천 점수 (0-10)</h3>
            <div class="value"><?= $avgScore ?> 점</div>
        </div>
    </div>

    <!-- 차트 영역 -->
    <div class="charts-grid">
        <div class="chart-box">
            <h3>Q1. 방문 경로</h3>
            <div class="chart-container"><canvas id="chartQ1"></canvas></div>
        </div>
        <div class="chart-box">
            <h3>Q3. 사이트 첫인상</h3>
            <div class="chart-container"><canvas id="chartQ3"></canvas></div>
        </div>
        <div class="chart-box">
            <h3>Q4. 정보 찾기 난이도</h3>
            <div class="chart-container"><canvas id="chartQ4"></canvas></div>
        </div>
        <div class="chart-box">
            <h3>Q7. 추천 점수 분포</h3>
            <div class="chart-container"><canvas id="chartQ7"></canvas></div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>방문 경로</th>
                    <th>방문 목적</th>
                    <th>첫인상</th>
                    <th>정보 찾기</th>
                    <th>인상 깊은 콘텐츠</th>
                    <th>추가 희망 기능</th>
                    <th>추천 점수</th>
                    <th>작성일시</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($responses as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['q1_source']) ?> <?= $row['q1_other'] ? '<br><small style="color:#64748b;">('.htmlspecialchars($row['q1_other']).')</small>' : '' ?></td>
                    <td><?= htmlspecialchars($row['q2_purpose']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($row['q3_impression']) ?></span></td>
                    <td><?= htmlspecialchars($row['q4_findability']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['q5_useful_content'])) ?></td>
                    <td><?= htmlspecialchars($row['q6_features']) ?> <?= $row['q6_other'] ? '<br><small style="color:#64748b;">('.htmlspecialchars($row['q6_other']).')</small>' : '' ?></td>
                    <td style="font-size:18px; font-weight:bold; color:#4F46E5; text-align:center;"><?= $row['q7_score'] ?></td>
                    <td style="color:#64748b;"><?= date('Y-m-d H:i', strtotime($row['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(count($responses)==0): ?>
                <tr><td colspan="9" style="text-align:center; padding:40px; color:#94a3b8; font-size:16px;">수집된 응답이 없습니다.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        const colors = ['#4F46E5', '#3B82F6', '#06B6D4', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'];
        
        // Q1 Chart (Doughnut)
        const q1Data = <?= json_encode($q1_counts) ?>;
        new Chart(document.getElementById('chartQ1'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(q1Data),
                datasets: [{
                    data: Object.values(q1Data),
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
        });

        // Q3 Chart (Bar)
        const q3Data = <?= json_encode($q3_counts) ?>;
        new Chart(document.getElementById('chartQ3'), {
            type: 'bar',
            data: {
                labels: Object.keys(q3Data),
                datasets: [{
                    label: '응답 수',
                    data: Object.values(q3Data),
                    backgroundColor: '#818cf8',
                    borderRadius: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        // Q4 Chart (Bar)
        const q4Data = <?= json_encode($q4_counts) ?>;
        new Chart(document.getElementById('chartQ4'), {
            type: 'bar',
            data: {
                labels: Object.keys(q4Data),
                datasets: [{
                    label: '응답 수',
                    data: Object.values(q4Data),
                    backgroundColor: '#34d399',
                    borderRadius: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        // Q7 Chart (Bar)
        const q7Data = <?= json_encode($q7_counts) ?>;
        new Chart(document.getElementById('chartQ7'), {
            type: 'bar',
            data: {
                labels: Object.keys(q7Data).map(k => k + '점'),
                datasets: [{
                    label: '응답 수',
                    data: Object.values(q7Data),
                    backgroundColor: '#f472b6',
                    borderRadius: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
    </script>
</body>
</html>
