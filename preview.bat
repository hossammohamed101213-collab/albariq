@echo off
cd /d "%~dp0"
set PORT=8766
where node >nul 2>nul
if errorlevel 1 (
  echo Node.js was not found. Install Node.js, then run this file again.
  pause
  exit /b 1
)
echo Starting the demo server in a separate window...
start "Al Bariq Preview Server" /D "%~dp0" node preview-server.js
timeout /t 2 /nobreak >nul
echo Opening the storefront and admin preview in your default browser.
start "" "http://127.0.0.1:8766/"
start "" "http://127.0.0.1:8766/admin"
echo Leave the Al Bariq Preview Server window open.
pause
