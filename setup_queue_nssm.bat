@echo off
REM ============================================================
REM  Laravel Queues on Windows (Database driver) via NSSM
REM  Save as: setup_queue_nssm.bat   (Run as Administrator)
REM ============================================================

SETLOCAL ENABLEDELAYEDEXPANSION

REM ====== عدّل المسارات هنا إن لزم ======
set "PROJECT=C:\xampp\htdocs\madadsoft"
set "PHP=C:\xampp\php\php.exe"
set "SERVICE=laravel-queue"
set "QUEUES=default,inbound"
set "NSSM_EXE=C:\nssm\nssm.exe"
REM ======================================

echo.
echo ==^> Checking prerequisites...
if not exist "%PROJECT%\artisan" (
  echo [ERROR] artisan not found in "%PROJECT%". Edit PROJECT path.
  exit /b 1
)
if not exist "%PHP%" (
  echo [ERROR] PHP not found at "%PHP%". Edit PHP path.
  exit /b 1
)
if not exist "%NSSM_EXE%" (
  echo [ERROR] NSSM not found at "%NSSM_EXE%". Put nssm.exe there or edit NSSM_EXE.
  exit /b 1
)

REM --- Ensure .env exists ---
if not exist "%PROJECT%\.env" (
  echo .env not found. Copying from .env.example...
  copy /Y "%PROJECT%\.env.example" "%PROJECT%\.env" >nul 2>&1
)

REM --- Set QUEUE_CONNECTION=database in .env (idempotent) ---
echo Updating .env to use QUEUE_CONNECTION=database ...
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$p='%PROJECT%\.env'; $c=Get-Content -Raw $p; if($c -match '(?m)^QUEUE_CONNECTION='){ $c=$c -replace '(?m)^QUEUE_CONNECTION=.*','QUEUE_CONNECTION=database' } else { $c += \"`r`nQUEUE_CONNECTION=database`r`n\" }; Set-Content -Path $p -Value $c -Encoding UTF8"

REM --- Create queue tables & cache configs ---
pushd "%PROJECT%"
echo.
echo ==^> Creating/Updating queue tables (jobs, failed_jobs) ...
"%PHP%" artisan queue:table
"%PHP%" artisan queue:failed-table
"%PHP%" artisan migrate --no-interaction
echo.
echo ==^> Clearing/priming Laravel caches ...
"%PHP%" artisan optimize:clear
"%PHP%" artisan config:cache
popd

REM --- Recreate Windows Service via NSSM (idempotent) ---
echo.
echo ==^> Creating/Updating Windows service "%SERVICE%" ...
"%NSSM_EXE%" stop  "%SERVICE%"  >nul 2>&1
"%NSSM_EXE%" remove "%SERVICE%" confirm >nul 2>&1
"%NSSM_EXE%" install "%SERVICE%" "%PHP%" "artisan queue:work --queue=%QUEUES% --sleep=3 --tries=3 --timeout=120 --no-interaction"
"%NSSM_EXE%" set "%SERVICE%" AppDirectory "%PROJECT%"
"%NSSM_EXE%" set "%SERVICE%" Start SERVICE_AUTO_START
"%NSSM_EXE%" set "%SERVICE%" AppStdout "%PROJECT%\storage\logs\queue.log"
"%NSSM_EXE%" set "%SERVICE%" AppStderr "%PROJECT%\storage\logs\queue-error.log"
"%NSSM_EXE%" set "%SERVICE%" AppStdoutCreationDisposition 4
"%NSSM_EXE%" set "%SERVICE%" AppStderrCreationDisposition 4
"%NSSM_EXE%" set "%SERVICE%" AppStopMethodConsole 15000
"%NSSM_EXE%" set "%SERVICE%" RestartDelay 5000

echo.
echo ==^> Starting service ...
"%NSSM_EXE%" start "%SERVICE%"

echo.
echo ------------------------------------------------------------
echo  DONE! Queue worker installed as a Windows service.
echo  Service : %SERVICE%
echo  Logs    : %PROJECT%\storage\logs\queue.log
echo  Manage  : "%NSSM_EXE%" ^<status^|start^|stop^|restart^> %SERVICE%
echo ------------------------------------------------------------
EXIT /B 0
