<?php
// TEMPORARY diagnostic - delete after use. Open: /check-lang.php?k=remind-check-7413
if (($_GET['k'] ?? '') !== 'remind-check-7413') { http_response_code(404); exit; }
header('Content-Type: text/plain; charset=utf-8');
$root = realpath(__DIR__.'/..');
echo "public dir : ".__DIR__."\nlaravel root (assumed ../): $root\n\n";
foreach (['lang','resources/lang','storage/lang','storage/resources','storage/config','storage/public','app','config','vendor','bootstrap/cache'] as $d) {
    $p = "$root/$d"; echo str_pad($d, 20).(is_dir($p) ? 'EXISTS  '.date('Y-m-d H:i', filemtime($p)) : 'missing')."\n";
}
echo "\nlang/en files:\n";
foreach (glob("$root/lang/en/*.php") ?: [] as $f) echo '  '.str_pad(basename($f), 22).str_pad(filesize($f).' B', 10).date('Y-m-d H:i', filemtime($f)).(is_readable($f)?'':'  NOT READABLE')."\n";
echo "\nlang/mk/nav.php: ".(is_file("$root/lang/mk/nav.php") ? filesize("$root/lang/mk/nav.php").' B' : 'missing')."\n";
$f = "$root/lang/en/nav.php";
if (is_file($f)) { try { $a = include $f; echo "nav.php returns ".(is_array($a) ? count($a).' keys, home='.($a['home'] ?? '(none)') : gettype($a))."\n"; } catch (Throwable $e) { echo "nav.php ERROR: ".$e->getMessage()."\n"; } }
echo "\nconfig cache: ".(glob("$root/bootstrap/cache/*.php") ? implode(', ', array_map('basename', glob("$root/bootstrap/cache/*.php"))) : 'none')."\n";
echo "PHP ".PHP_VERSION.", opcache validate_timestamps=".ini_get('opcache.validate_timestamps').", revalidate_freq=".ini_get('opcache.revalidate_freq')."\n";
$log = "$root/storage/logs/laravel.log";
if (is_file($log)) { $t = array_slice(file($log), -400); $e = array_values(array_filter($t, fn($l) => strpos($l, '.ERROR') !== false)); echo "\nlast errors in laravel.log:\n".implode('', array_map(fn($l)=>substr($l,0,400)."\n", array_slice($e,-4))); }
