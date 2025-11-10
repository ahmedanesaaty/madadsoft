param()
$AppDir = "C:\xampp\htdocs\madadsoft"
$PhpExe = "C:\xampp\php\php.exe"
$max = 120; $ok = $false
for($i=0; $i -lt $max; $i++){
  $tcp = Test-NetConnection 127.0.0.1 -Port 6379 -WarningAction SilentlyContinue
  if($tcp.TcpTestSucceeded){ $ok = $true; break }
  Start-Sleep -Seconds 1
}
$exists = Get-CimInstance Win32_Process -Filter "Name='php.exe'" |
  Where-Object { $_.CommandLine -match 'artisan\s+queue:work' }
if(-not $exists){
  Start-Process -FilePath $PhpExe -WorkingDirectory $AppDir `
    -ArgumentList 'artisan queue:work database --queue=default,inbound --sleep=1 --tries=1 --max-time=0' `
    -WindowStyle Hidden `
    -RedirectStandardOutput "$AppDir\storage\logs\queue.out.log" `
    -RedirectStandardError  "$AppDir\storage\logs\queue.err.log"
}
