@echo off
title CV Xentra Mesin Laundry - Sistem Informasi Manajemen Stok
color 0B
cls
echo =====================================================================
echo    SISTEM INFORMASI MANAJEMEN STOK CV XENTRA MESIN LAUNDRY PALEMBANG
echo =====================================================================
echo.
echo [1/2] Memeriksa instalasi PHP...
if exist "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" (
    set PHP_CMD=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe
) else if exist "C:\xampp_new\php\php.exe" (
    set PHP_CMD=C:\xampp_new\php\php.exe
) else if exist "C:\xampp\php\php.exe" (
    set PHP_CMD=C:\xampp\php\php.exe
) else (
    set PHP_CMD=php
)

echo [2/2] Membuka browser dan menjalankan server lokal...
start http://127.0.0.1:8000/login
echo.
echo Server berjalan di: http://127.0.0.1:8000
echo.
echo Akun Uji Coba:
echo  1. Admin Operasional: admin@xentra.com  ^| Password: password
echo  2. Owner Eksekutif   : owner@xentra.com  ^| Password: password
echo.
echo Tekan CTRL+C di terminal ini untuk menghentikan server.
echo =====================================================================
echo.
%PHP_CMD% artisan serve --port=8000
pause
