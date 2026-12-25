@echo off
chcp 65001 >nul
title PawHome - Nhap Co So Du Lieu

set PHP_BIN=php
where php >nul 2>nul
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" (
        set PHP_BIN="C:\xampp\php\php.exe"
    ) else if exist "D:\xampp\php\php.exe" (
        set PHP_BIN="D:\xampp\php\php.exe"
    ) else (
        echo [LOI] Khong tim thay PHP. Hay bat XAMPP hoac them php.exe vao PATH.
        pause
        exit /b 1
    )
)

echo Chon che do chay:
echo   [1] Nhap binh thuong (giu du lieu cu, chay database.sql + seed.sql)
echo   [2] Lam sach va tao lai tu dau (--fresh, XOA toan bo bang cu)
echo   [3] Chi tao bang, khong nap seed (--no-seed)
echo.
set /p CHOICE="Nhap lua chon (mac dinh 1): "

if "%CHOICE%"=="2" (
    %PHP_BIN% "%~dp0import.php" --fresh
) else if "%CHOICE%"=="3" (
    %PHP_BIN% "%~dp0import.php" --no-seed
) else (
    %PHP_BIN% "%~dp0import.php"
)

echo.
pause
