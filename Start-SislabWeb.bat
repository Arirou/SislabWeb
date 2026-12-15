@echo off
setlocal EnableExtensions
chcp 65001 >nul
title SislabWeb Server
cd /d "%~dp0"

if not defined SISLAB_HOST set "SISLAB_HOST=127.0.0.1"
if not defined SISLAB_PORT set "SISLAB_PORT=8000"
if not defined SISLAB_DB_HOST set "SISLAB_DB_HOST=127.0.0.1"
if not defined SISLAB_DB_PORT set "SISLAB_DB_PORT=5432"
if not defined SISLAB_DB_NAME set "SISLAB_DB_NAME=sislab_iot"
if not defined SISLAB_DB_USER set "SISLAB_DB_USER=sislab"
if not defined SISLAB_DB_PASS set "SISLAB_DB_PASS=Sislab@2025"
if not defined SISLAB_TB_MOCK set "SISLAB_TB_MOCK=1"

set "RUNTIME_DIR=%~dp0.runtime"
set "PHP_ZIP_URL=https://downloads.php.net/~windows/releases/archives/php-8.3.37-Win32-vs16-x64.zip"
set "PG_ZIP_URL=https://get.enterprisedb.com/postgresql/postgresql-17.4-1-windows-x64-binaries.zip"
set "APP_URL=http://%SISLAB_HOST%:%SISLAB_PORT%/View/index.php"
set "LOGIN_URL=http://%SISLAB_HOST%:%SISLAB_PORT%/View/PageConnexion.php"
set "STARTED_LOCAL_PG=0"

call :ensure_php
if errorlevel 1 exit /b 1

call :ensure_postgres
if errorlevel 1 exit /b 1

rem --- Check if web server port is already listening ---
powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; try { $ar = $c.BeginConnect('%SISLAB_HOST%', %SISLAB_PORT%, $null, $null); if ($ar.AsyncWaitHandle.WaitOne(500, $false) -and $c.Connected) { $c.Close(); exit 0 } else { $c.Close(); exit 1 } } catch { exit 1 }"
if %errorlevel%==0 (
    echo SislabWeb da dang chay san tai %APP_URL%
    if not "%SISLAB_NO_BROWSER%"=="1" (
        start "" "%APP_URL%"
    )
    ping -n 3 127.0.0.1 >nul
    exit /b 0
)

echo ==================================================
echo   SislabWeb Server dang khoi chay...
echo ==================================================
echo   PHP      : %PHP_EXE%
echo   Database : %SISLAB_DB_HOST%:%SISLAB_DB_PORT%/%SISLAB_DB_NAME%
echo   Mock TB  : %SISLAB_TB_MOCK%
echo   Trang chu: %APP_URL%
echo   Dang nhap: %LOGIN_URL%
echo   Tai khoan: admin / password
echo.
echo   Dong cua so nay hoac nhan Ctrl+C de dung server.
echo ==================================================

if not "%SISLAB_NO_BROWSER%"=="1" (
    start "" /b powershell -NoProfile -WindowStyle Hidden -Command "for ($i=0; $i -lt 50; $i++) { $c = New-Object System.Net.Sockets.TcpClient; try { $ar = $c.BeginConnect('%SISLAB_HOST%', %SISLAB_PORT%, $null, $null); if ($ar.AsyncWaitHandle.WaitOne(200, $false) -and $c.Connected) { $c.Close(); Start-Process '%APP_URL%'; break } } catch {} finally { $c.Dispose() }; Start-Sleep -Milliseconds 200 }"
)

"%PHP_EXE%" -S %SISLAB_HOST%:%SISLAB_PORT% -t "%CD%"

if "%STARTED_LOCAL_PG%"=="1" if defined PG_BIN if defined PG_DATA (
    "%PG_BIN%\pg_ctl.exe" -D "%PG_DATA%" -m fast stop >nul 2>&1
)
endlocal
exit /b 0

rem ==================================================
:ensure_php
set "PHP_EXE="
if "%SISLAB_FORCE_PORTABLE_PHP%"=="1" goto :download_php

if exist "%RUNTIME_DIR%\php\php.exe" set "PHP_EXE=%RUNTIME_DIR%\php\php.exe"
if not defined PHP_EXE (
    where php >nul 2>&1
    if not errorlevel 1 (
        for /f "delims=" %%I in ('where php 2^>nul') do (
            if not defined PHP_EXE set "PHP_EXE=%%I"
        )
    )
)
if not defined PHP_EXE (
    for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.8.*") do (
        if exist "%%~fD\php.exe" if not defined PHP_EXE set "PHP_EXE=%%~fD\php.exe"
    )
)
if not defined PHP_EXE if exist "C:\php\php.exe" set "PHP_EXE=C:\php\php.exe"
if not defined PHP_EXE if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"

if defined PHP_EXE goto :php_found

:download_php
echo [SETUP] Khong tim thay php.exe. Dang tu dong tai PHP 8.3 portable...
if not exist "%RUNTIME_DIR%\php" mkdir "%RUNTIME_DIR%\php"
call :download_zip "%PHP_ZIP_URL%" "%RUNTIME_DIR%\php.zip" "%RUNTIME_DIR%\php"
if errorlevel 1 (
    echo [ERROR] Tai hoac giai nen PHP that bai. Vui long kiem tra mang.
    pause
    exit /b 1
)
set "PHP_EXE=%RUNTIME_DIR%\php\php.exe"
if not exist "%PHP_EXE%" (
    echo [ERROR] Khong tim thay php.exe sau khi giai nen.
    pause
    exit /b 1
)

:php_found
for %%F in ("%PHP_EXE%") do set "PHP_DIR=%%~dpF"
set "PHP_DIR=%PHP_DIR:~0,-1%"
set "PATH=%PHP_DIR%;%PATH%"
call :configure_php_ini
exit /b 0

rem ==================================================
:configure_php_ini
set "NEED_INI=0"
"%PHP_EXE%" -m 2>nul | findstr /i "pdo_pgsql" >nul || set "NEED_INI=1"
"%PHP_EXE%" -m 2>nul | findstr /i "curl" >nul || set "NEED_INI=1"
if "%NEED_INI%"=="0" exit /b 0

echo [SETUP] Dang cau hinh php.ini (pdo_pgsql, pgsql, curl, mbstring, openssl)...
if not exist "%PHP_DIR%\php.ini" (
    if exist "%PHP_DIR%\php.ini-development" copy /y "%PHP_DIR%\php.ini-development" "%PHP_DIR%\php.ini" >nul
)
if exist "%PHP_DIR%\php.ini" (
    powershell -NoProfile -Command "$p='%PHP_DIR%\php.ini'; $c=[System.IO.File]::ReadAllText($p); $c=$c -replace '(?m)^;?\s*extension_dir\s*=\s*\"ext\"','extension_dir = \"ext\"'; foreach($e in @('pdo_pgsql','pgsql','curl','mbstring','openssl')){ $c=$c -replace ('(?m)^;\s*extension='+$e+'\b'), ('extension='+$e) }; [System.IO.File]::WriteAllText($p, $c, (New-Object System.Text.UTF8Encoding($false)))"
)
exit /b 0

rem ==================================================
:ensure_postgres
powershell -NoProfile -Command "$c = New-Object System.Net.Sockets.TcpClient; try { $ar = $c.BeginConnect('%SISLAB_DB_HOST%', %SISLAB_DB_PORT%, $null, $null); if ($ar.AsyncWaitHandle.WaitOne(1000, $false) -and $c.Connected) { $c.Close(); exit 0 } else { $c.Close(); exit 1 } } catch { exit 1 }"
if %errorlevel%==0 (
    "%PHP_EXE%" "%~dp0Model\database\init_local_db.php" >nul 2>&1
    if errorlevel 1 (
        echo [CANH BAO] PostgreSQL dang chay tai %SISLAB_DB_HOST%:%SISLAB_DB_PORT% nhung chua khoi tao duoc DB %SISLAB_DB_NAME%.
        echo Hay kiem tra lai user "%SISLAB_DB_USER%" va database "%SISLAB_DB_NAME%".
    )
    exit /b 0
)

set "PG_BIN="
if "%SISLAB_FORCE_PORTABLE_PG%"=="1" goto :download_pg
if exist "%RUNTIME_DIR%\pgsql\pgsql\bin\postgres.exe" set "PG_BIN=%RUNTIME_DIR%\pgsql\pgsql\bin"
if not defined PG_BIN if exist "%USERPROFILE%\tools\pgsql\pgsql\bin\postgres.exe" set "PG_BIN=%USERPROFILE%\tools\pgsql\pgsql\bin"
if defined PG_BIN goto :pg_bin_ready

:download_pg
echo [SETUP] Khong tim thay PostgreSQL dang chay. Dang tu dong tai PostgreSQL 17.4 portable (~300MB)...
if not exist "%RUNTIME_DIR%\pgsql" mkdir "%RUNTIME_DIR%\pgsql"
call :download_zip "%PG_ZIP_URL%" "%RUNTIME_DIR%\pgsql.zip" "%RUNTIME_DIR%\pgsql"
if errorlevel 1 (
    echo [ERROR] Tai hoac giai nen PostgreSQL that bai. Vui long kiem tra mang.
    pause
    exit /b 1
)
set "PG_BIN=%RUNTIME_DIR%\pgsql\pgsql\bin"
if not exist "%PG_BIN%\postgres.exe" (
    echo [ERROR] Khong tim thay postgres.exe sau khi giai nen.
    pause
    exit /b 1
)

:pg_bin_ready
if defined SISLAB_PG_DATA (
    set "PG_DATA=%SISLAB_PG_DATA%"
) else (
    set "PG_DATA=%RUNTIME_DIR%\pgdata"
)

if not exist "%PG_DATA%\PG_VERSION" (
    echo [SETUP] Dang khoi tao du lieu PostgreSQL tai "%PG_DATA%"...
    "%PG_BIN%\initdb.exe" -D "%PG_DATA%" -U postgres -E UTF8 --auth=trust >nul
    if errorlevel 1 (
        echo [ERROR] initdb.exe that bai.
        pause
        exit /b 1
    )
)

powershell -NoProfile -Command "$p='%PG_DATA%\postgresql.conf'; $c=[System.IO.File]::ReadAllText($p); $c=$c -replace '(?m)^#?\s*listen_addresses\s*=.*$', \"listen_addresses = '%SISLAB_DB_HOST%'\"; $c=$c -replace '(?m)^#?\s*port\s*=.*$', 'port = %SISLAB_DB_PORT%'; [System.IO.File]::WriteAllText($p, $c, (New-Object System.Text.UTF8Encoding($false)))"

echo [SETUP] Dang khoi dong PostgreSQL portable tren cong %SISLAB_DB_PORT%...
powershell -NoProfile -Command "Start-Process -FilePath '%PG_BIN%\postgres.exe' -ArgumentList '-D','%PG_DATA%' -WindowStyle Hidden"
set "STARTED_LOCAL_PG=1"

set "PG_READY=0"
for /l %%I in (1,1,15) do (
    "%PG_BIN%\pg_isready.exe" -h %SISLAB_DB_HOST% -p %SISLAB_DB_PORT% >nul 2>&1
    if not errorlevel 1 (
        set "PG_READY=1"
        goto :pg_started
    )
    ping -n 2 127.0.0.1 >nul
)

:pg_started
if not "%PG_READY%"=="1" (
    echo [ERROR] PostgreSQL khong phan hoi tren cong %SISLAB_DB_PORT%.
    pause
    exit /b 1
)

"%PG_BIN%\psql.exe" -w -h %SISLAB_DB_HOST% -p %SISLAB_DB_PORT% -U postgres -c "DO $$ BEGIN IF NOT EXISTS (SELECT FROM pg_catalog.pg_roles WHERE rolname = '%SISLAB_DB_USER%') THEN CREATE ROLE %SISLAB_DB_USER% WITH LOGIN PASSWORD '%SISLAB_DB_PASS%'; END IF; END $$;" >nul 2>&1
for /f "delims=" %%R in ('""%PG_BIN%\psql.exe" -w -h %SISLAB_DB_HOST% -p %SISLAB_DB_PORT% -U postgres -tAc "SELECT 1 FROM pg_database WHERE datname='%SISLAB_DB_NAME%'""') do set "DB_EXISTS=%%R"
if not "%DB_EXISTS%"=="1" (
    "%PG_BIN%\psql.exe" -w -h %SISLAB_DB_HOST% -p %SISLAB_DB_PORT% -U postgres -c "CREATE DATABASE %SISLAB_DB_NAME% OWNER %SISLAB_DB_USER%;" >nul
)

"%PHP_EXE%" "%~dp0Model\database\init_local_db.php"
if errorlevel 1 (
    echo [ERROR] Khoi tao schema database that bai.
    pause
    exit /b 1
)
exit /b 0

rem ==================================================
:download_zip
set "DL_URL=%~1"
set "DL_ZIP=%~2"
set "DL_DEST=%~3"

where curl.exe >nul 2>&1
if not errorlevel 1 (
    curl.exe -fL --progress-bar -o "%DL_ZIP%" "%DL_URL%"
) else (
    powershell -NoProfile -Command "Invoke-WebRequest -Uri '%DL_URL%' -OutFile '%DL_ZIP%' -UseBasicParsing"
)
if errorlevel 1 exit /b 1

where tar.exe >nul 2>&1
if not errorlevel 1 (
    tar.exe -xf "%DL_ZIP%" -C "%DL_DEST%"
) else (
    powershell -NoProfile -Command "Expand-Archive -Path '%DL_ZIP%' -DestinationPath '%DL_DEST%' -Force"
)
set "EXT_ERR=%errorlevel%"
if exist "%DL_ZIP%" del /q "%DL_ZIP%" >nul 2>&1
exit /b %EXT_ERR%
