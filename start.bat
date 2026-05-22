@echo off
title Laravel Dev Server
echo Starting Laravel development server...

:: ─────────────────────────────────────────
:: Change this to your actual project path
set PROJECT_PATH=C:\laravelprojects (to be organized)\current progress backup 2\Corinthians Web

:: Change these to your device ip adress and port (default:8000)
set HOST=192.168.18.60
set PORT=8000
:: ─────────────────────────────────────────

cd /d "%PROJECT_PATH%"

:: Launch a background process that waits 3 seconds then opens the browser
start "" cmd /c "timeout /t 3 /nobreak >nul && start http://192.168.18.60:8000/admin/login"

:: Start the Laravel server with custom host and port
php artisan serve --host=192.168.18.60 --port=8000

pause
