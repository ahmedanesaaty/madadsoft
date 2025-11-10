<?php
header('Content-Type: text/plain; charset=utf-8');
echo function_exists('opcache_reset') && opcache_reset() ? "OPCACHE_RESET_OK" : "OPCACHE_RESET_NA";
