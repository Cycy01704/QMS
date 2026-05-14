@echo off
TITLE QMS Local Server Starter
COLOR 0A

:: Set the project path
set PROJECT_PATH=C:\laragon\www\QMS
:: Set the PHP path found in your Laragon installation
set PHP_BIN=C:\laragon\bin\php\php-8.3.25-nts-Win32-vs16-x64\php.exe

cd /d "%PROJECT_PATH%"

echo ======================================================
echo    Starting Queue Management System Services...
echo ======================================================
echo.

:: 1. Start the Web Server
echo Starting Web Server on port 8000...
start "QMS - Web Server" /min "%PHP_BIN%" artisan serve --host=0.0.0.0 --port=8000

:: 2. Start Reverb (Real-time WebSockets)
echo Starting Reverb WebSocket Server...
start "QMS - Reverb" /min "%PHP_BIN%" artisan reverb:start --host=0.0.0.0

echo.
echo ======================================================
echo    SERVICES RUNNING!
echo    - Web Panel: http://localhost:8000
echo    - Exit this window to keep services in background.
echo    - To stop services, close the minimized windows.
echo ======================================================
pause
