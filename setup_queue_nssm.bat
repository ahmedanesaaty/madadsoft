@echo on
REM ============================================================
REM Unified Laravel Queue Services via NSSM (DEBUG + SIMPLE)
REM Save as: setup_queue_nssm.bat   (Run CMD as Administrator)
REM Usage  : setup_queue_nssm.bat [install|start|stop|restart|remove|status] [wa|sms|all]
REM ============================================================

SETLOCAL EnableExtensions EnableDelayedExpansion

set "PROJECT=C:\xampp\htdocs\madadsoft"
set "PHP=C:\xampp\php\php.exe"
set "NSSM_EXE=C:\nssm\nssm.exe"

set "WA_SERVICE=laravel-queue"
set "WA_QUEUES=default,inbound"
set "WA_TRIES=3"
set "WA_TIMEOUT=120"
set "WA_LOG=%PROJECT%\storage\logs\queue.log"
set "WA_ERR=%PROJECT%\storage\logs\queue-error.log"

set "SMS_SERVICE=laravel-queue-sms"
set "SMS_QUEUES=sms"
set "SMS_TRIES=3"
set "SMS_TIMEOUT=20"
set "SMS_LOG=%PROJECT%\storage\logs\queue-sms.log"
set "SMS_ERR=%PROJECT%\storage\logs\queue-sms-error.log"

set "ACTION=%~1"
set "TARGET=%~2"
if "%ACTION%"=="" set "ACTION=install"
if "%TARGET%"=="" set "TARGET=all"

echo ACTION=%ACTION%   TARGET=%TARGET%
echo PROJECT=%PROJECT%
echo PHP=%PHP%
echo NSSM=%NSSM_EXE%

if not exist "%PROJECT%\artisan"  (echo [ERROR] artisan not found in %PROJECT% & goto :fail)
if not exist "%PHP%"              (echo [ERROR] PHP not found at %PHP% & goto :fail)
if not exist "%NSSM_EXE%"         (echo [ERROR] NSSM not found at %NSSM_EXE% & goto :fail)

if /i "%ACTION%"=="install" goto :do_install
if /i "%ACTION%"=="start"   goto :do_start
if /i "%ACTION%"=="stop"    goto :do_stop
if /i "%ACTION%"=="restart" goto :do_restart
if /i "%ACTION%"=="remove"  goto :do_remove
if /i "%ACTION%"=="status"  goto :do_status

echo [ERROR] Unknown ACTION. Expected: install|start|stop|restart|remove|status
goto :fail

:do_install
echo ==^> Ensuring .env and database queue tables...
if not exist "%PROJECT%\.env" copy /Y "%PROJECT%\.env.example" "%PROJECT%\.env"
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
 "$p='%PROJECT%\.env'; $c=Get-Content -Raw $p; if($c -match '(?m)^QUEUE_CONNECTION='){ $c=$c -replace '(?m)^QUEUE_CONNECTION=.*','QUEUE_CONNECTION=database' } else { $c += \"`r`nQUEUE_CONNECTION=database`r`n\" }; Set-Content -Path $p -Value $c -Encoding UTF8" || goto :fail

pushd "%PROJECT%"
"%PHP%" artisan queue:table || goto :fail
"%PHP%" artisan queue:failed-table || goto :fail
"%PHP%" artisan migrate --no-interaction || goto :fail
"%PHP%" artisan optimize:clear
"%PHP%" artisan config:cache
popd

if /i "%TARGET%"=="wa"  ( call :install_service "%WA_SERVICE%"  "%WA_QUEUES%"  "%WA_TRIES%"  "%WA_TIMEOUT%"  "%WA_LOG%"  "%WA_ERR%" & goto :end )
if /i "%TARGET%"=="sms" ( call :install_service "%SMS_SERVICE%" "%SMS_QUEUES%" "%SMS_TRIES%" "%SMS_TIMEOUT%" "%SMS_LOG%" "%SMS_ERR%" & goto :end )

call :install_service "%WA_SERVICE%"  "%WA_QUEUES%"  "%WA_TRIES%"  "%WA_TIMEOUT%"  "%WA_LOG%"  "%WA_ERR%"
call :install_service "%SMS_SERVICE%" "%SMS_QUEUES%" "%SMS_TRIES%" "%SMS_TIMEOUT%" "%SMS_LOG%" "%SMS_ERR%"
goto :end

:do_start
if /i "%TARGET%"=="wa"  ( "%NSSM_EXE%" start "%WA_SERVICE%"  & goto :end )
if /i "%TARGET%"=="sms" ( "%NSSM_EXE%" start "%SMS_SERVICE%" & goto :end )
"%NSSM_EXE%" start "%WA_SERVICE%"
"%NSSM_EXE%" start "%SMS_SERVICE%"
goto :end

:do_stop
if /i "%TARGET%"=="wa"  ( "%NSSM_EXE%" stop "%WA_SERVICE%"  & goto :end )
if /i "%TARGET%"=="sms" ( "%NSSM_EXE%" stop "%SMS_SERVICE%" & goto :end )
"%NSSM_EXE%" stop "%WA_SERVICE%"
"%NSSM_EXE%" stop "%SMS_SERVICE%"
goto :end

:do_restart
pushd "%PROJECT%" & "%PHP%" artisan queue:restart & popd
if /i "%TARGET%"=="wa"  ( "%NSSM_EXE%" restart "%WA_SERVICE%"  & goto :end )
if /i "%TARGET%"=="sms" ( "%NSSM_EXE%" restart "%SMS_SERVICE%" & goto :end )
"%NSSM_EXE%" restart "%WA_SERVICE%"
"%NSSM_EXE%" restart "%SMS_SERVICE%"
goto :end

:do_remove
if /i "%TARGET%"=="wa"  ( call :remove_service "%WA_SERVICE%"  & goto :end )
if /i "%TARGET%"=="sms" ( call :remove_service "%SMS_SERVICE%" & goto :end )
call :remove_service "%WA_SERVICE%"
call :remove_service "%SMS_SERVICE%"
goto :end

:do_status
if /i "%TARGET%"=="wa"  ( "%NSSM_EXE%" status "%WA_SERVICE%"  & goto :end )
if /i "%TARGET%"=="sms" ( "%NSSM_EXE%" status "%SMS_SERVICE%" & goto :end )
echo WhatsApp :
"%NSSM_EXE%" status "%WA_SERVICE%"
echo SMS :
"%NSSM_EXE%" status "%SMS_SERVICE%"
goto :end

:install_service
set "SVC=%~1"
set "QUEUES=%~2"
set "TRIES=%~3"
set "TIMEOUT=%~4"
set "OUTLOG=%~5"
set "ERRLOG=%~6"

echo ==^> (Re)installing "%SVC%"  queues=%QUEUES%  tries=%TRIES%  timeout=%TIMEOUT%
"%NSSM_EXE%" stop  "%SVC%"  >nul 2>&1
"%NSSM_EXE%" remove "%SVC%" confirm >nul 2>&1

"%NSSM_EXE%" install "%SVC%" "%PHP%" "artisan queue:work --queue=%QUEUES% --sleep=3 --tries=%TRIES% --timeout=%TIMEOUT% --no-interaction" || goto :fail
"%NSSM_EXE%" set "%SVC%" AppDirectory "%PROJECT%"
"%NSSM_EXE%" set "%SVC%" Start SERVICE_AUTO_START
"%NSSM_EXE%" set "%SVC%" AppStdout "%OUTLOG%"
"%NSSM_EXE%" set "%SVC%" AppStderr "%ERRLOG%"
"%NSSM_EXE%" set "%SVC%" AppStdoutCreationDisposition 4
"%NSSM_EXE%" set "%SVC%" AppStderrCreationDisposition 4
"%NSSM_EXE%" set "%SVC%" AppStopMethodConsole 15000
"%NSSM_EXE%" set "%SVC%" RestartDelay 5000
"%NSSM_EXE%" start "%SVC%"
goto :eof

:remove_service
set "SVC=%~1"
"%NSSM_EXE%" stop "%SVC%" >nul 2>&1
"%NSSM_EXE%" remove "%SVC%" confirm
goto :eof

:fail
echo.
echo ===== FAILED =====  ErrorLevel=!ERRORLEVEL!
pause
exit /b 1

:end
echo.
echo ===== DONE =====
pause
exit /b 0
