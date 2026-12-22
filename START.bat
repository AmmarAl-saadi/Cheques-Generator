@echo off
setlocal
cd /d "%~dp0"

set "PORT=8000"
set "URL=http://127.0.0.1:%PORT%"

REM Free port 8000 if already occupied
for /f "tokens=5" %%a in ('netstat -aon ^| findstr ":%PORT% " ^| findstr LISTENING 2^>nul') do (
    taskkill /F /PID %%a >nul 2>&1
)

REM Start Cheques Laravel server completely hidden (no terminal window)
powershell -NoProfile -WindowStyle Hidden -Command "Start-Process -FilePath 'php' -ArgumentList 'artisan','serve','--host=127.0.0.1','--port=%PORT%' -WorkingDirectory '%~dp0' -WindowStyle Hidden"

timeout /t 2 /nobreak >nul
start "" "%URL%"
exit /b 0
