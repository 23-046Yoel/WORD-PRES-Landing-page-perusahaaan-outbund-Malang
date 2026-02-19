@echo off
title FIX SETUP GLOWUP - TEMAN
color 0E
cls

echo ======================================================
29: echo           PROSES PERBAIKAN TEMA (FORCE)
8: echo ======================================================
echo.

:: 1. Matikan Laragon (Apache) agar folder tidak terkunci
echo [1] Menutup paksa Apache agar folder tidak terkunci...
taskkill /F /IM httpd.exe /T >nul 2>&1
echo.

:: 2. Hapus folder lama jika ada (paksa)
echo [2] Melepas folder lama yang bermasalah...
if exist "wp-content\themes\glowup-clinic-theme" (
    rd /s /q "wp-content\themes\glowup-clinic-theme"
)
echo.

:: 3. Pindahkan folder hasil ekstrak tadi
echo [3] Memasang tema GlowUp terbaru...
if exist "glowup-clinic-theme" (
    move "glowup-clinic-theme" "wp-content\themes\"
    echo Berhasil dipasang!
) else (
    echo [!] ERROR: Folder 'glowup-clinic-theme' tidak ditemukan di sini.
    echo Pastikan folder hasil ekstrak ada di folder yang sama dengan script ini.
)
echo.

:: 4. Aktifkan Tema
echo [4] Mengunci tema agar otomatis aktif...
php fix-theme.php
echo.

echo ======================================================
echo           SELESAI! SILAKAN START LARAGON LAGI
echo ======================================================
echo.
pause
exit
