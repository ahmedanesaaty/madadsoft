<?php
header('Content-Type: text/plain; charset=utf-8');
echo "DOCROOT=".__DIR__.PHP_EOL;

$envPath = realpath(__DIR__.'/../.env');
echo "ENV_PATH=".$envPath.PHP_EOL;
$envKey='(empty)';
if ($envPath && is_file($envPath)) {
  foreach (file($envPath, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $ln) {
    if (preg_match('/^\s*APP_KEY\s*=\s*(.+)$/', $ln, $m)) { $envKey=$m[1]; break; }
  }
}
echo "ENV_APP_KEY_PREFIX=".substr($envKey,0,10).PHP_EOL;

$cfgPath = realpath(__DIR__.'/../bootstrap/cache/config.php');
echo "CONFIG_PATH=".$cfgPath.PHP_EOL;
if ($cfgPath && is_file($cfgPath)) {
  $cfg = @include $cfgPath;
  $has = is_array($cfg ?? null) && isset($cfg['app']['key']) && $cfg['app']['key'] !== '';
  echo "CONFIG_EXISTS=1".PHP_EOL;
  echo "CONFIG_HAS_APP_KEY=".($has?1:0).PHP_EOL;
  echo "CONFIG_APP_KEY_PREFIX=".substr((string)($cfg['app']['key']??''),0,10).PHP_EOL;
} else {
  echo "CONFIG_EXISTS=0".PHP_EOL;
}
echo "GETENV_APP_KEY_PREFIX=".substr((string)getenv('APP_KEY'),0,10).PHP_EOL;
