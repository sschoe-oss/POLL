<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $q1 = $_POST['q1'] ?? '';
    $q1_other = $_POST['q1_other'] ?? '';
    $q2 = isset($_POST['q2']) ? implode(", ", $_POST['q2']) : '';
    $q3 = $_POST['q3'] ?? '';
    $q4 = $_POST['q4'] ?? '';
    $q5 = $_POST['q5'] ?? '';
    $q6 = isset($_POST['q6']) ? implode(", ", $_POST['q6']) : '';
    $q6_other = $_POST['q6_other'] ?? '';
    $q7 = $_POST['q7'] ?? 0;
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $sql = "INSERT INTO responses (q1_source, q1_other, q2_purpose, q3_impression, q4_findability, q5_useful_content, q6_features, q6_other, q7_score, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    try {
        $stmt->execute([$q1, $q1_other, $q2, $q3, $q4, $q5, $q6, $q6_other, $q7, $ip_address]);
    } catch(PDOException $e) {
        die("Error saving data: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료</title>
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.8/dist/web/static/pretendard.css" />
    <style>
        body {
            font-family: 'Pretendard', sans-serif;
            background: linear-gradient(135deg, #f6f8fd 0%, #f1f5f9 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .success-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 60px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 { color: #4F46E5; margin-bottom: 20px; font-size: 32px; }
        p { color: #64748b; font-size: 16px; line-height: 1.6; margin-bottom: 30px; }
        .back-btn {
            display: inline-block;
            background: #4F46E5;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .back-btn:hover { background: #4338CA; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="success-box">
        <h1>🎉 제출 완료</h1>
        <p>소중한 의견 감사합니다!<br>남겨주신 피드백은 사이트 개선에 큰 도움이 됩니다.</p>
        <a href="https://yourvibe.co.kr/" class="back-btn">홈페이지로 돌아가기</a>
    </div>
</body>
</html>
