<?php
/* TokoBangDen — MPOK NINI Jakarta. Semua permintaan diproses dari folder aplikasi di luar public_html. */
define('TB_APP', dirname(__DIR__, 2) . '/oleholehjakarta-app');
require TB_APP . '/front.php';
tb_handle();
