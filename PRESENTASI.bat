@echo off
title WEBSITE PRESENTASI - WORDPRESS MAGANGG
color 0B
cls

echo ======================================================
echo           SIAP UNTUK PRESENTASI BESOK!
echo ======================================================
echo.

:: 1. Cek Folder
echo [1] Mengecek folder proyek...
if not exist "index.php" (
    echo [!] ERROR: Kamu tidak berada di folder yang benar!
    echo Harap jalankan script ini dari C:\laragon\www\WORDPRESS MAGANGG
    pause
    exit
)
echo.

:: 2. Jalankan Perbaikan Tema Otomatis
echo [2] Memastikan tema aktif dengan benar...
php fix-theme.php
echo.

:: 3. Buka Website
echo [3] Membuka website di browser...
echo.
echo Website akan terbuka dalam 3 detik...
timeout /t 3 >nul
start http://localhost/WORDPRESS%%20MAGANGG/

echo.
echo ======================================================
echo           SUKSES! SEMANGAT PRESENTASINYA!
echo ======================================================
echo.
pause
exit
