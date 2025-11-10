param()
$AppDir = "C:\xampp\htdocs\madadsoft"
$PhpExe = "C:\xampp\php\php.exe"
$max = 60
for($i=0; $i -lt $max; $i++){
  $tcp = Test-NetConnection 127.0.0.1 -Port 6379 -WarningAction SilentlyContinue
  if($tcp.TcpTestSucceeded){ break }
  Start-Sleep -Seconds 1
}
$exists = Get-CimInstance Win32_Process -Filter "Name='php.exe'" |
  Where-Object { $_.CommandLine -match 'artisan\s+schedule:work' }
if(-not $exists){
  Start-Process -FilePath $PhpExe -WorkingDirectory $AppDir `
    -ArgumentList 'artisan schedule:work' `
    -WindowStyle Hidden `
    -RedirectStandardOutput "$AppDir\storage\logs\scheduler.out.log" `
    -RedirectStandardError  "$AppDir\storage\logs\scheduler.err.log"
}
