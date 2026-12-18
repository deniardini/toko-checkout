<?php
/* Sinkron salinan web dari Blogger. Dijalankan cron tiap malam: php sync.php */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
define('CJ_DIR', __DIR__);
require __DIR__ . '/lib.php';
$r = run_sync(function ($s) { echo date('Y-m-d H:i:s') . ' ' . $s . "\n"; });
exit($r['status'] === 'berhasil' ? 0 : 1);
