@echo off
title Stop Laravel Dev Server
echo Stopping Laravel development server...

:: Kill all php.exe processes (artisan serve runs on php.exe)
taskkill /F /IM php.exe /T >nul 2>&1

if %errorlevel% == 0 (
    echo [SUCCESS] Laravel server has been stopped.
) else (
    echo [INFO] No running PHP / Laravel server found.
)

timeout /t 2 /nobreak >nul
