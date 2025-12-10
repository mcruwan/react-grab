@echo off
echo Starting Laravel and Vite servers...
echo.

start "Laravel Server" cmd /k "cd /d %~dp0 && php artisan serve"
timeout /t 2 /nobreak >nul
start "Vite Server" cmd /k "cd /d %~dp0 && npm run dev"

echo.
echo Both servers are starting in separate windows.
echo Laravel: http://127.0.0.1:8000
echo Vite: Check the Vite window for the port number
echo.
pause














