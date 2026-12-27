@echo off
setlocal
cd /d "%~dp0"
docker info >nul 2>nul
if errorlevel 1 (
  docker desktop start --timeout 120
  if errorlevel 1 goto failed
)
docker image inspect erp-app:latest >nul 2>nul
if errorlevel 1 (
  docker build -t erp-app:latest .
  if errorlevel 1 goto failed
)
docker compose -f compose.mf01.yaml up -d --build --wait --wait-timeout 150
if errorlevel 1 goto failed
echo Mo http://127.0.0.1:8182/modules/knowledge
echo Xem tai khoan demo trong KNW-MF-01.md.
if /I not "%~1"=="--no-open" start "" "http://127.0.0.1:8182/modules/knowledge"
exit /b 0

:failed
echo Chua khoi dong duoc. Kiem tra Docker Desktop, cong 8182 va KNW-MF-01.md.
if /I not "%~1"=="--no-open" pause
exit /b 1
