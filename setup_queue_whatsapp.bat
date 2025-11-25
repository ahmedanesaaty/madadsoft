@echo on
REM ============================================================
REM  setup_queue_wa.bat  (WhatsApp queues)
REM  Usage: setup_queue_wa.bat [install|start|stop|restart|remove|status]
REM ============================================================

SETLOCAL EnableExtensions EnableDelayedExpansion

:: === عدّل المسارات لو لزم ===
set "PROJECT=C:\xampp\htdocs\madadsoft"
set "PHP=C:\xampp\php\php.exe"
set "NSSM=C:\nssm\nssm.exe"

:: تعريف الخدمة
set "SVC=laravel-queue"
set "QUEUES=default,inbound"
set "TRIES=3"
set "TIMEOUT=120"
set "OUTLOG=%PROJECT%\storage\logs\queue.log"
set "ERRLOG=%PROJECT%\storage\logs\queue-error.log"

set "ACTION=%~1"
if "%ACTION%"=="" set "ACTION=install"

echo ACTION=%ACTION%

:: فحوصات
if not exist "%PROJECT%\artisan"  (echo [ERROR] artisan not found & goto :fail)
if not exist "%PHP%"              (echo [ERROR] PHP not found & goto :fail)
if not exist "%NSSM%"             (echo [ERROR] NSSM not found & goto :fail)
if not exist "%PROJECT%\storage\logs" mkdir "%PROJECT%\storage\logs" >nul 2>&1

if /i "%ACTION%"=="install" goto :do_install
if /i "%ACTION%"=="start"   goto :do_start
if /i "%ACTION%"=="stop"    goto :do_stop
if /i "%ACTION%"=="restart" goto :do_restart
if /i "%ACTION%"=="remove"  goto :do_remove
if /i "%ACTION%"=="status"  goto :do_status

echo [ERROR] Unknown action
goto :fail

:do_install
echo ==^> Prepare .env and queue tables (idempotent)...
if not exist "%PROJECT%\.env" copy /Y "%PROJECT%\.env.example" "%PROJECT%\.env" >nul
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
 "$p='%PROJECT%\.env'; $c=Get-Content -Raw $p; if($c -match '(?m)^QUEUE_CONNECTION='){ $c=$c -replace '(?m)^QUEUE_CONNECTION=.*','QUEUE_CONNECTION=database' } else { $c += \"`r`nQUEUE_CONNECTION=database`r`n\" }; Set-Content -Path $p -Value $c -Encoding UTF8"

pushd "%PROJECT%"
"%PHP%" "%PROJECT%\artisan" queue:table        >nul 2>&1
"%PHP%" "%PROJECT%\artisan" queue:failed-table >nul 2>&1
"%PHP%" "%PROJECT%\artisan" migrate --no-interaction >nul 2>&1
"%PHP%" "%PROJECT%\artisan" optimize:clear     >nul 2>&1
"%PHP%" "%PROJECT%\artisan" config:cache       >nul 2>&1
popd

echo ==^> (Re)install service %SVC% ...
"%NSSM%" stop  "%SVC%"  >nul 2>&1
"%NSSM%" remove "%SVC%" confirm >nul 2>&1

:: ثبت التطبيق = php.exe ثم عرّف الوسيطات لوحدها (يتفادى مشاكل الاقتباس)
"%NSSM%" install "%SVC%" "%PHP%"
"%NSSM%" set "%SVC%" AppDirectory  "%PROJECT%"
"%NSSM%" set "%SVC%" AppParameters "artisan queue:work --queue=%QUEUES% --sleep=3 --tries=%TRIES% --timeout=%TIMEOUT% --no-interaction"
"%NSSM%" set "%SVC%" Start SERVICE_AUTO_START

:: لوج + تدوير + سياسات الإيقاف/الإعادة
"%NSSM%" set "%SVC%" AppStdout "%OUTLOG%"
"%NSSM%" set "%SVC%" AppStderr "%ERRLOG%"
"%NSSM%" set "%SVC%" AppStdoutCreationDisposition 4
"%NSSM%" set "%SVC%" AppStderrCreationDisposition 4
"%NSSM%" set "%SVC%" AppRotateFiles 1
"%NSSM%" set "%SVC%" AppRotateBytes 10485760
"%NSSM%" set "%SVC%" AppStopMethodConsole 15000
"%NSSM%" set "%SVC%" AppRestartDelay 5000
"%NSSM%" set "%SVC%" AppThrottle 15000

"%NSSM%" start "%SVC%"

echo ==^> Schedule 12h auto-restart for %SVC% ...
schtasks /create ^
  /tn "LaravelQueueWA_Restart" ^
  /sc hourly ^
  /mo 12 ^
  /ru "SYSTEM" ^
  /f ^
  /tr "\"%NSSM%\" restart \"%SVC%\""

goto :end


:do_start
"%NSSM%" start "%SVC%" & goto :end

:do_stop
"%NSSM%" stop "%SVC%" & goto :end

:do_restart
pushd "%PROJECT%" & "%PHP%" "%PROJECT%\artisan" queue:restart & popd
"%NSSM%" restart "%SVC%"
goto :end

:do_remove
"%NSSM%" stop "%SVC%" >nul 2>&1
"%NSSM%" remove "%SVC%" confirm
goto :end

:do_status
"%NSSM%" status "%SVC%"
goto :end

:fail
echo FAILED & exit /b 1

:end
echo DONE & exit /b 0
