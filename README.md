# 웹사이트 방문 피드백 시스템 (Website Feedback System)

방문자의 피드백을 수집하고 분석할 수 있는 PHP/MySQL 기반의 설문조사 웹 애플리케이션입니다. 

## 🚀 주요 기능 (Features)

- **사용자 친화적 설문 폼**: 직관적이고 미려한 UI의 피드백 제출 페이지 (`index.php`)
- **관리자 대시보드**: 응답 데이터를 한눈에 볼 수 있는 통계 및 시각화(Chart.js) 제공 (`admin.php`)
- **안전한 데이터 처리**: PDO Prepared Statements를 통한 SQL Injection 방어 및 XSS 방어 적용 완료

## 🛠️ 기술 스택 (Tech Stack)

- **Frontend**: HTML5, CSS3, Vanilla JavaScript, Chart.js
- **Backend**: PHP 8.x
- **Database**: MySQL / MariaDB

## ⚙️ 설치 및 실행 방법 (Installation & Setup)

1. **저장소 클론 (Clone repository)**
   ```bash
   git clone <repository_url>
   cd POLL
   ```

2. **데이터베이스 설정 (Database Setup)**
   - MySQL에 접속하여 새로운 데이터베이스(예: `POLL`)를 생성합니다.
   - `setup.sql` 파일을 실행하여 테이블(`responses`) 구조를 생성합니다.
   - (선택 사항) 테스트용 데이터가 필요하다면 `sample_data.sql` 파일을 실행하여 더미 데이터를 삽입합니다.

3. **환경 변수 설정 (Configuration)**
   - `config.sample.php` 파일을 복사하여 `config.php`로 이름을 변경합니다.
   - `config.php` 파일을 열어 데이터베이스 접속 정보와 관리자 페이지 비밀번호를 환경에 맞게 수정합니다.
   ```php
   $host = 'localhost';
   $dbname = 'POLL';
   $username = 'YOUR_DB_USERNAME';
   $password = 'YOUR_DB_PASSWORD';
   $ADMIN_PASS = 'YOUR_ADMIN_PASSWORD'; // 관리자 페이지 접속 비밀번호
   ```

4. **로컬 서버 실행 (Run Local Server)**
   - PHP 내장 웹 서버를 사용하여 간단히 테스트할 수 있습니다.
   ```bash
   php -S localhost:8000
   ```
   - 브라우저에서 `http://localhost:8000`으로 접속하여 확인합니다.
   - 관리자 페이지는 `http://localhost:8000/admin.php` 입니다.

## 🔒 보안 지침 (Security Notes)

- **중요 정보 보호**: `config.php` 파일에는 데이터베이스 비밀번호 및 관리자 비밀번호 등 민감한 정보가 포함되어 있습니다. 프로젝트 저장소에 실수로 올라가지 않도록 이미 `.gitignore` 처리가 되어 있습니다. (절대 `config.php`를 커밋하지 마세요.)
- **보안 패치 내역**: 
  - `submit.php`: PDO 방식을 활용한 데이터베이스 쿼리로 SQL 인젝션 공격 차단
  - `admin.php`: 사용자 입력값 출력 시 `htmlspecialchars()` 처리를 통한 XSS 공격 차단

## 📂 파일 구조 (File Structure)

- `index.php`: 방문자 대상 설문조사 메인 폼 페이지
- `submit.php`: 폼 데이터를 데이터베이스에 저장하는 벡엔드 로직
- `admin.php`: 관리자용 로그인 창 및 통계 대시보드
- `config.sample.php`: 환경 설정용 템플릿 파일
- `setup.sql`: 데이터베이스 초기화 및 테이블 생성 스크립트
- `sample_data.sql`: 대시보드 테스트용 샘플 응답 데이터 스크립트
