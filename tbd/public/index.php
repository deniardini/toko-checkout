<?php
/* TokoBangDen — semua permintaan diproses dari folder aplikasi di luar public_html. */
define('TB_APP', dirname(__DIR__, 2) . '/dodolbetawijakarta-app');
require TB_APP . '/front.php';
tb_handle();
