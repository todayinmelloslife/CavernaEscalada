<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
header('Content-Type: text/plain; charset=utf-8'); header('Cache-Control: public, max-age=3600'); header('X-Content-Type-Options: nosniff');
echo md_site();
