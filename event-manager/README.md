# Event Manager

Event Manager는 이벤트 생성/관리(관리자 페이지)와 이벤트 플레이 페이지를 Docker 환경에서 실행하는 웹 애플리케이션입니다.

## 디렉토리 구조
```
event_manager/
├─ adm/           # 관리자 페이지
├─ play/          # 이벤트 플레이 페이지
├─ mysql-data/    # MySQL 데이터 (Git 무시)
├─ docker-compose.yml
└─ README.md
```

- adm/: 이벤트 관리 페이지  
- play/: 이벤트 플레이 페이지  
- mysql-data/: MySQL 데이터 저장, Git에서 제외 필요  

## Docker 사용법
1. 프로젝트 루트에서 컨테이너 실행:
```bash
cd /event_manager
docker compose up -d --build
```
2. 브라우저 접속:
- 관리자 페이지: http://localhost:8081  
- 플레이 페이지: http://localhost:8082  

## 컨테이너 관리
- 전체 중지: `docker compose down` (데이터는 유지)  
- 개별 중지: `docker stop event_play` / `docker stop event_adm`  
- 재시작: `docker compose up -d`  
- 로그 확인: `docker logs -f event_play` / `docker logs -f event_adm`  

## Git 관리
- MySQL 데이터 무시:
```
mysql-data/
```
- IDE 설정 무시:
```
.idea/
```

## 개발 환경 참고
- PHP 7.4 + Apache  
- 파일 변경이 바로 반영되지 않으면 OPCache 비활성화 필요  
- macOS에서는 프로젝트를 `/Users/...` 경로 아래 두는 것이 안정적
