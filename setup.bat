@echo off
setlocal

set "PHP_DIR=C:\php"
set "RUNTIME_DIR=%~dp0"
set "COMPOSER_PHAR=C:\Users\duydu\.copilot\session-state\f829a3b6-96a7-498f-8be0-a4c082ea9fa2\files\runtime\composer.phar"
set "NODE_DIR=C:\Users\duydu\.copilot\session-state\f829a3b6-96a7-498f-8be0-a4c082ea9fa2\files\runtime\node-v22.14.0-win-x64"

if not exist "%PHP_DIR%\php.exe" (
  echo PHP runtime was not found at %PHP_DIR%.
  exit /b 1
)

set "PATH=%PHP_DIR%;%NODE_DIR%;%PATH%"
cd /d "%RUNTIME_DIR%"

if not exist .env (
  copy .env.example .env >nul
)
if not exist database\database.sqlite (
  type nul > database\database.sqlite
)

"%PHP_DIR%\php.exe" "%COMPOSER_PHAR%" install --no-interaction
"%PHP_DIR%\php.exe" artisan key:generate --force
"%PHP_DIR%\php.exe" artisan migrate --force
call npm install
call npm run build
"%PHP_DIR%\php.exe" artisan storage:link

echo Setup completed.
