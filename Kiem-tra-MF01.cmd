@echo off
setlocal
cd /d "%~dp0"
set "TEST_PROJECT=mf01-check-%RANDOM%-%RANDOM%"
docker info >nul 2>nul
if errorlevel 1 goto failed
docker image inspect erp-app:latest >nul 2>nul
if errorlevel 1 (
  docker build -t erp-app:latest .
  if errorlevel 1 goto failed
)
docker compose -f compose.mf01.yaml build app
if errorlevel 1 goto failed
docker compose -p "%TEST_PROJECT%" -f compose.check.yaml run --rm verify
set "RESULT=%ERRORLEVEL%"
docker compose -p "%TEST_PROJECT%" -f compose.check.yaml down
if not "%RESULT%"=="0" goto failed
echo PASS MF-01 MySQL
if /I not "%~1"=="--no-pause" pause
exit /b 0
:failed
echo Kiem tra that bai. Xem dong FAIL va kiem tra Docker Desktop.
if /I not "%~1"=="--no-pause" pause
exit /b 1
