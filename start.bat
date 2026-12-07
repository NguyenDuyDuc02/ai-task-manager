@echo off
setlocal

set "PHP_DIR=C:\php"
set "NODE_DIR=C:\Users\duydu\.copilot\session-state\f829a3b6-96a7-498f-8be0-a4c082ea9fa2\files\runtime\node-v22.14.0-win-x64"
set "PATH=%PHP_DIR%;%NODE_DIR%;%PATH%"

cd /d "%~dp0"
"%PHP_DIR%\php.exe" artisan serve --host=127.0.0.1 --port=8000
