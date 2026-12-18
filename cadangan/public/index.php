<?php
/* Web Cadangan MPOK NINI Jakarta — semua permintaan diproses di folder privat (di luar public_html). */
define('CJ_DIR', dirname(__DIR__, 2) . '/cadangan-jkt');
require CJ_DIR . '/web.php';
cj_handle();
