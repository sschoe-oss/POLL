<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>웹사이트 방문 피드백</title>
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.8/dist/web/static/pretendard.css" />
    <style>
        :root {
            --primary: #4F46E5;
            --primary-hover: #4338CA;
            --bg-gradient: linear-gradient(135deg, #f6f8fd 0%, #f1f5f9 100%);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --card-bg: rgba(255, 255, 255, 0.95);
        }
        * { box-sizing: border-box; font-family: 'Pretendard', sans-serif; }
        body {
            margin: 0; padding: 0;
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            width: 100%;
            background: var(--card-bg);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(10px);
            padding: 50px;
            border: 1px solid rgba(255,255,255,0.5);
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #0f172a;
        }
        .header p {
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1.6;
        }
        .question-group {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.6s ease forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .question-group:nth-child(2) { animation-delay: 0.1s; }
        .question-group:nth-child(3) { animation-delay: 0.2s; }
        .question-group:nth-child(4) { animation-delay: 0.3s; }
        .question-group:nth-child(5) { animation-delay: 0.4s; }
        .question-group:nth-child(6) { animation-delay: 0.5s; }
        .question-group:nth-child(7) { animation-delay: 0.6s; }
        .question-group:nth-child(8) { animation-delay: 0.7s; }
        
        .question-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        h2 span.num {
            background: var(--primary);
            color: white;
            width: 28px;
            height: 28px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 14px;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .option-label {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        .option-label:hover {
            border-color: var(--primary);
            background: #f8fafc;
        }
        .option-label input[type="radio"],
        .option-label input[type="checkbox"] {
            margin-right: 12px;
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
        }
        .option-label.has-input {
            flex-wrap: wrap;
        }
        .option-input {
            margin-top: 10px;
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.2s;
            display: none;
        }
        .option-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        input[type="radio"]:checked ~ .option-input,
        input[type="checkbox"]:checked ~ .option-input {
            display: block;
        }
        textarea.text-input {
            width: 100%;
            padding: 16px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            resize: vertical;
            min-height: 120px;
            transition: border-color 0.2s;
        }
        textarea.text-input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .range-container {
            padding: 20px 0;
        }
        .range-slider {
            width: 100%;
            accent-color: var(--primary);
            height: 6px;
            background: var(--border-color);
            border-radius: 5px;
            outline: none;
            -webkit-appearance: none;
        }
        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--primary);
            cursor: pointer;
            border: 4px solid white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: transform 0.1s;
        }
        .range-slider::-webkit-slider-thumb:hover {
            transform: scale(1.1);
        }
        .range-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
        }
        .range-value {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
        }
        .submit-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px 40px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .submit-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
        }
        .footer a {
            color: var(--primary);
            text-decoration: none;
        }
        @media (max-width: 600px) {
            .container { padding: 30px 20px; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>홈페이지 방문 피드백 부탁드립니다</h1>
        <p>소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
    </div>

    <form action="submit.php" method="POST">
        <!-- Q1 -->
        <div class="question-group">
            <h2><span class="num">1</span>어떤 경로로 이 사이트를 방문하셨나요?</h2>
            <div class="options">
                <label class="option-label"><input type="radio" name="q1" value="검색 엔진 (Google, Naver 등)" required> 검색 엔진 (Google, Naver 등)</label>
                <label class="option-label"><input type="radio" name="q1" value="SNS (Instagram, Facebook, Threads 등)"> SNS (Instagram, Facebook, Threads 등)</label>
                <label class="option-label"><input type="radio" name="q1" value="지인 추천"> 지인 추천</label>
                <label class="option-label"><input type="radio" name="q1" value="포트폴리오/작품 링크"> 포트폴리오/작품 링크</label>
                <label class="option-label"><input type="radio" name="q1" value="우연히 발견"> 우연히 발견</label>
                <label class="option-label has-input">
                    <input type="radio" name="q1" value="기타"> 기타
                    <input type="text" name="q1_other" class="option-input" placeholder="어떤 경로인지 적어주세요">
                </label>
            </div>
        </div>

        <!-- Q2 -->
        <div class="question-group">
            <h2><span class="num">2</span>어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</h2>
            <div class="options">
                <label class="option-label"><input type="checkbox" name="q2[]" value="바이브 코딩 학습 자료"> 바이브 코딩 학습 자료</label>
                <label class="option-label"><input type="checkbox" name="q2[]" value="디자인/일러스트 작품"> 디자인/일러스트 작품</label>
                <label class="option-label"><input type="checkbox" name="q2[]" value="강의/워크샵 정보"> 강의/워크샵 정보</label>
                <label class="option-label"><input type="checkbox" name="q2[]" value="교수/전문가 프로필"> 교수/전문가 프로필</label>
                <label class="option-label"><input type="checkbox" name="q2[]" value="프로젝트 협업 문의"> 프로젝트 협업 문의</label>
                <label class="option-label"><input type="checkbox" name="q2[]" value="그냥 둘러보기"> 그냥 둘러보기</label>
            </div>
        </div>

        <!-- Q3 -->
        <div class="question-group">
            <h2><span class="num">3</span>사이트의 첫인상은 어떠셨나요?</h2>
            <div class="options">
                <label class="option-label"><input type="radio" name="q3" value="매유 인상적이고 독창적" required> 😍 매우 인상적이고 독창적</label>
                <label class="option-label"><input type="radio" name="q3" value="깔끔하고 전문적"> 😊 깔끔하고 전문적</label>
                <label class="option-label"><input type="radio" name="q3" value="평범하지만 무난함"> 😐 평범하지만 무난함</label>
                <label class="option-label"><input type="radio" name="q3" value="약간 혼란스러움"> 😕 약간 혼란스러움</label>
                <label class="option-label"><input type="radio" name="q3" value="개선이 많이 필요함"> 😞 개선이 많이 필요함</label>
            </div>
        </div>

        <!-- Q4 -->
        <div class="question-group">
            <h2><span class="num">4</span>원하는 정보를 찾기 쉬웠나요?</h2>
            <div class="options">
                <label class="option-label"><input type="radio" name="q4" value="매우 쉬웠다" required> 매우 쉬웠다 (직관적)</label>
                <label class="option-label"><input type="radio" name="q4" value="쉬웠다"> 쉬웠다 (조금 탐색 필요)</label>
                <label class="option-label"><input type="radio" name="q4" value="보통이다"> 보통이다</label>
                <label class="option-label"><input type="radio" name="q4" value="어려웠다"> 어려웠다 (구조 파악 힘듦)</label>
                <label class="option-label"><input type="radio" name="q4" value="찾지 못했다"> 찾지 못했다</label>
            </div>
        </div>

        <!-- Q5 -->
        <div class="question-group">
            <h2><span class="num">5</span>가장 인상 깊었거나 유용했던 콘텐츠는?</h2>
            <p style="color:var(--text-muted); font-size:14px; margin-top:-10px; margin-bottom:15px;">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.</p>
            <textarea name="q5" class="text-input" placeholder="답변을 입력해주세요..."></textarea>
        </div>

        <!-- Q6 -->
        <div class="question-group">
            <h2><span class="num">6</span>이 사이트에 추가되었으면 하는 기능이나 콘텐츠는? (중복 선택 가능)</h2>
            <div class="options">
                <label class="option-label"><input type="checkbox" name="q6[]" value="온라인 코딩 에디터/플레이그라운드"> 온라인 코딩 에디터/플레이그라운드</label>
                <label class="option-label"><input type="checkbox" name="q6[]" value="강의 일정/신청 시스템"> 강의 일정/신청 시스템</label>
                <label class="option-label"><input type="checkbox" name="q6[]" value="커뮤니티/댓글 기능"> 커뮤니티/댓글 기능</label>
                <label class="option-label"><input type="checkbox" name="q6[]" value="작품 다운로드/공유 기능"> 작품 다운로드/공유 기능</label>
                <label class="option-label"><input type="checkbox" name="q6[]" value="뉴스레터 구독"> 뉴스레터 구독</label>
                <label class="option-label has-input">
                    <input type="checkbox" name="q6[]" value="기타"> 기타
                    <input type="text" name="q6_other" class="option-input" placeholder="추가되었으면 하는 기능을 적어주세요">
                </label>
            </div>
        </div>

        <!-- Q7 -->
        <div class="question-group">
            <h2><span class="num">7</span>이 사이트를 다른 사람에게 추천하실 의향이 있나요?</h2>
            <div class="range-container">
                <div class="range-value" id="rangeVal">5</div>
                <input type="range" name="q7" min="0" max="10" value="5" class="range-slider" id="q7Slider">
                <div class="range-labels">
                    <span>0 (절대 아니다)</span>
                    <span>5 (보통)</span>
                    <span>10 (적극 추천)</span>
                </div>
            </div>
        </div>

        <button type="submit" class="submit-btn">설문 제출하기</button>
    </form>

    <div class="footer">
        <p>🙏 감사합니다!<br>소중한 피드백은 사이트 개선에 직접 반영됩니다.</p>
        <p style="margin-top:15px;">
            <strong>문의:</strong> <a href="mailto:jvisualschool@gmail.com">jvisualschool@gmail.com</a><br>
            <strong>웹사이트:</strong> <a href="https://yourvibe.co.kr/" target="_blank">https://yourvibe.co.kr/</a>
        </p>
        <p style="font-size:12px; margin-top:15px; color:#94a3b8;">*이 설문조사는 yourvibe.co.kr 방문자 경험 개선을 위해 진행됩니다.</p>
    </div>
</div>

<script>
    // Update range value display
    const slider = document.getElementById('q7Slider');
    const val = document.getElementById('rangeVal');
    slider.addEventListener('input', function() {
        val.textContent = this.value;
    });

    // Style selected labels
    const labels = document.querySelectorAll('.option-label');
    labels.forEach(label => {
        const input = label.querySelector('input');
        input.addEventListener('change', () => {
            if (input.type === 'radio') {
                const siblings = label.parentElement.querySelectorAll('.option-label');
                siblings.forEach(sib => sib.style.borderColor = 'var(--border-color)');
                label.style.borderColor = 'var(--primary)';
            } else if (input.type === 'checkbox') {
                if(input.checked) {
                    label.style.borderColor = 'var(--primary)';
                } else {
                    label.style.borderColor = 'var(--border-color)';
                }
            }
        });
    });
</script>

</body>
</html>
