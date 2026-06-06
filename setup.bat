@echo off
TITLE Setup SIMPEG BPN - Laravel 13

echo ============================================
echo  SIMPEG BPN - Kanwil ATR/BPN Kalsel
echo  Script Setup Otomatis
echo ============================================
echo.

:: Cek PHP
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP tidak ditemukan! Pastikan Laragon aktif dan PHP 8.3 dipilih.
    pause
    exit /b 1
)
echo [OK] PHP ditemukan.

:: Cek Composer
composer -V >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Composer tidak ditemukan!
    pause
    exit /b 1
)
echo [OK] Composer ditemukan.

:: Copy .env
if not exist .env (
    copy .env.example .env
    echo [OK] File .env dibuat dari .env.example.
) else (
    echo [SKIP] File .env sudah ada.
)

:: Generate app key
echo.
echo [1/5] Generate application key...
php artisan key:generate

:: Install composer dependencies
echo.
echo [2/5] Install PHP dependencies (composer install)...
composer install --no-dev --optimize-autoloader

:: Install npm dependencies
echo.
echo [3/5] Install Node dependencies (npm install)...
npm install

:: Run migrations (sessions + cache)
echo.
echo [4/5] Jalankan migrasi database Laravel...
php artisan migrate --force

:: Storage link
echo.
echo [5/5] Buat storage link...
php artisan storage:link

:: Clear cache
php artisan optimize:clear

echo.
echo ============================================
echo  SETUP SELESAI!
echo ============================================
echo.
echo Langkah berikutnya:
echo  1. Import db_simpeg_bpn.sql di phpMyAdmin
echo  2. Import views_laporan_simpeg_bpn.sql di phpMyAdmin
echo  3. Edit file .env sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD
echo  4. Buka 2 terminal:
echo       Terminal 1: php artisan serve
echo       Terminal 2: npm run dev
echo  5. Buka http://localhost:8000
echo.
echo Login Admin Kanwil:
echo   NIP      : 199001012015011001
echo   Password : Password123!
echo.
pause
