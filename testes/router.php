<?php
$u=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (preg_match('#(^|/)\.(?!well-known/)|(^|/)(config\.php|lib\.php|pagina\.php|schema\.sql)$|\.(md|sql|log|zip|bak)$|^/(uploads|dados)/|\.sqlite#',$u)) { http_response_code(403); exit('403'); }
$r=$_SERVER['DOCUMENT_ROOT'];
if ($u==='/llms.txt') { require $r.'/llms.php'; return true; }
if ($u==='/mcp'||$u==='/mcp/') { require $r.'/mcp.php'; return true; }
if (str_ends_with($u,'/')&&is_file($r.$u.'index.php')) { chdir($r.$u); require $r.$u.'index.php'; return true; }
if (str_ends_with($u,'.json')&&is_file($r.$u)) { header('Content-Type: application/json'); readfile($r.$u); return true; }
return false;
