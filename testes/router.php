<?php
$u=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (preg_match('#(^|/)\.|(^|/)(config\.php|lib\.php|schema\.sql)$|\.(md|sql|log|zip|bak)$|^/(uploads|dados)/|\.sqlite#',$u)) { http_response_code(403); exit('403'); }
if (str_ends_with($u,'/')&&is_file($_SERVER['DOCUMENT_ROOT'].$u.'index.php')) { chdir($_SERVER['DOCUMENT_ROOT'].$u); require $_SERVER['DOCUMENT_ROOT'].$u.'index.php'; return true; }
return false;
