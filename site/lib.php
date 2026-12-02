<?php
declare(strict_types=1);
ini_set('display_errors','0');ini_set('log_errors','1');error_reporting(E_ALL);
set_exception_handler(function(Throwable $e){error_log('[caverna] '.get_class($e).': '.$e->getMessage().' @'.$e->getFile().':'.$e->getLine());if(!headers_sent()){http_response_code(500);header('Content-Type: application/json; charset=utf-8');}echo '{"erro":"Erro interno. Tente de novo."}';});
define('HASH',defined('PASSWORD_ARGON2ID')?PASSWORD_ARGON2ID:PASSWORD_DEFAULT);

const PADRAO=[
 'whatsapp'=>'5541992017347',
 'instagram'=>'https://www.instagram.com/caverna.escalada/',
 'endereco'=>'R. Tibagi, 674',
 'bairro'=>'Centro · Curitiba, PR',
 'mapa'=>'https://maps.google.com/?q=Rua+Tibagi+674+Curitiba',
 'horarios'=>[['d'=>'Segunda','h'=>'9h30 às 17h'],['d'=>'Terça a quinta','h'=>'9h30 às 20h']],
 'planos'=>[
  ['id'=>'diaria','nome'=>'Diária','desc'=>'Um dia de acesso pra conhecer a parede.','preco'=>'55','obs'=>'sem equipamento','precoEq'=>'68','destaque'=>false],
  ['id'=>'5diarias','nome'=>'5 Diárias','desc'=>'Pra quem escala de vez em quando.','preco'=>'265','obs'=>'sem equipamento','precoEq'=>'320','destaque'=>false],
  ['id'=>'mensal','nome'=>'Mensal','desc'=>'Treino livre o mês todo.','preco'=>'255','obs'=>'por mês, sem equipamento','precoEq'=>'285','destaque'=>true],
  ['id'=>'trimestral','nome'=>'Trimestral','desc'=>'Três meses pra evoluir de verdade.','preco'=>'736','obs'=>'sem equipamento','precoEq'=>'812','destaque'=>false],
  ['id'=>'minicurso','nome'=>'Mini Curso','desc'=>'O básico com orientação da equipe.','preco'=>'120','obs'=>'sem equipamento','precoEq'=>'','destaque'=>false]],
 'capa'=>'',
];

function cfg_arq(): ?string { foreach ([dirname(__DIR__).'/caverna-config.php',__DIR__.'/config.php'] as $f) if (@is_file($f)) return $f; return null; }
function cfg(): array { static $c; return $c ??= require cfg_arq(); }
function up_dir(): string { $d=dirname(__DIR__).'/caverna-uploads'; return (@is_dir($d)||@mkdir($d,0750,true))?$d:__DIR__.'/uploads'; }
function db(): PDO {
  static $p;
  if (!$p) { $c=cfg(); $dsn=$c['dsn']??"mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4"; $p=new PDO($dsn,$c['user']??null,$c['pass']??null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
  return $p;
}
function q(string $sql,array $a=[]): PDOStatement { $s=db()->prepare($sql); $s->execute($a); return $s; }
function out($d,int $code=200): never { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); echo json_encode($d,JSON_UNESCAPED_UNICODE); exit; }
function erro(string $m,int $code=400): never { out(['erro'=>$m],$code); }
function rid(int $n=24): string { $a='abcdefghijklmnopqrstuvwxyz0123456789'; $s=''; for($i=0;$i<$n;$i++) $s.=$a[random_int(0,35)]; return $s; }
function agora(): string { return gmdate('Y-m-d H:i:s'); }
function e($s): string { return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function https(): bool { return (!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')||($_SERVER['HTTP_X_FORWARDED_PROTO']??'')==='https'||($_SERVER['SERVER_PORT']??'')==='443'; }
function local(): bool { return in_array(explode(':',$_SERVER['HTTP_HOST']??'')[0],['localhost','127.0.0.1'],true); }
function ip(): string { return substr($_SERVER['REMOTE_ADDR']??'?',0,45); }
function iph(): string { return substr(hash('sha256',ip().'|'.(cfg()['sal']??'')),0,32); }
function cabecalhos(string $csp): void {
  header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY'); header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
  header('Cross-Origin-Opener-Policy: same-origin'); header_remove('X-Powered-By');
  header('Content-Security-Policy: '.$csp);
  if (https()) header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
const CSP="default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'";

function ajuste(string $k) { try { $r=q('SELECT v FROM ajustes WHERE k=?',[$k])->fetch(); } catch (Throwable $e) { $r=null; } return $r?json_decode($r['v'],true):(PADRAO[$k]??null); }
function grava_ajuste(string $k,$v): void { $j=json_encode($v,JSON_UNESCAPED_UNICODE); if (q('UPDATE ajustes SET v=? WHERE k=?',[$j,$k])->rowCount()===0&&!q('SELECT 1 FROM ajustes WHERE k=?',[$k])->fetch()) q('INSERT INTO ajustes (k,v) VALUES (?,?)',[$k,$j]); }

function sessao(): void {
  if (session_status()===PHP_SESSION_ACTIVE) return;
  session_name(https()?'__Host-cav':'cavsid');
  session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>https(),'httponly'=>true,'samesite'=>'Strict']);
  ini_set('session.use_strict_mode','1');
  session_start();
  if (isset($_SESSION['uid'])&&((time()-($_SESSION['vis']??0))>12*3600||(time()-($_SESSION['ini']??0))>7*86400)) { $_SESSION=[]; session_destroy(); session_start(); }
  $_SESSION['vis']=time();
  $_SESSION['csrf']??=bin2hex(random_bytes(24));
}
function admin(): array {
  sessao();
  if (empty($_SESSION['uid'])) erro('não autenticado',401);
  $r=q('SELECT id,usuario,nome,sess_ver FROM admins WHERE id=?',[$_SESSION['uid']])->fetch();
  if (!$r||(int)$r['sess_ver']!==(int)($_SESSION['sv']??-1)) { $_SESSION=[]; erro('sessão encerrada, entre de novo',401); }
  return $r;
}
function origem_ok(): bool {
  $o=$_SERVER['HTTP_ORIGIN']??($_SERVER['HTTP_REFERER']??'');
  if ($o==='') return false;
  return strcasecmp((string)parse_url($o,PHP_URL_HOST),explode(':',$_SERVER['HTTP_HOST']??'')[0])===0;
}
function csrf(): void {
  if (!origem_ok()) erro('origem não permitida',403);
  $t=$_SERVER['HTTP_X_CSRF']??'';
  if (!$t||empty($_SESSION['csrf'])||!hash_equals($_SESSION['csrf'],$t)) erro('sessão expirada, recarregue a página',403);
}
function corpo(): array {
  if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE']??''),'application/json')) erro('formato inválido',415);
  $raw=file_get_contents('php://input',false,null,0,65536);
  $d=json_decode((string)$raw,true);
  if (!is_array($d)) erro('dados inválidos');
  return $d;
}
function txt($v,int $max=200): string { if (!is_string($v)&&!is_int($v)&&!is_float($v)) return ''; $v=trim(preg_replace('/[\x00-\x1F\x7F]/u','',(string)$v)??''); return mb_substr($v,0,$max); }
function limite(string $chave,int $max,int $seg): bool {
  $desde=gmdate('Y-m-d H:i:s',time()-$seg);
  q('DELETE FROM limites WHERE em<?',[gmdate('Y-m-d H:i:s',time()-86400)]);
  $n=(int)q('SELECT COUNT(*) c FROM limites WHERE chave=? AND em>=?',[$chave,$desde])->fetch()['c'];
  if ($n>=$max) return false;
  q('INSERT INTO limites (chave,em) VALUES (?,?)',[$chave,agora()]);
  return true;
}
function senha_ok(string $p): ?string {
  if (strlen($p)<10) return 'A senha precisa ter pelo menos 10 caracteres.';
  if (strlen($p)>200) return 'Senha longa demais.';
  if (!preg_match('/\d/',$p)||!preg_match('/[A-Za-z]/',$p)) return 'Use letras e números na senha.';
  return null;
}
function produtos(bool $todos=false): array {
  try { return q('SELECT id,nome,preco,descricao,foto,ativo,ordem FROM produtos'.($todos?'':' WHERE ativo=1').' ORDER BY ordem,nome')->fetchAll(); } catch (Throwable $e) { return []; }
}
