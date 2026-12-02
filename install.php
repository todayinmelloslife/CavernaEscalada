<?php
declare(strict_types=1);
if (PHP_VERSION_ID<80100) { header('Content-Type: text/plain; charset=utf-8'); exit('O site precisa de PHP 8.2 ou mais novo: hPanel → Avançado → Configuração do PHP → 8.2 → Salvar.'); }
if (!extension_loaded('pdo_mysql')||!extension_loaded('gd')) { header('Content-Type: text/plain; charset=utf-8'); exit('Faltam extensões do PHP: hPanel → Avançado → Configuração do PHP → Extensões → marque pdo_mysql e gd → Salvar.'); }
require __DIR__.'/lib.php';
cabecalhos("default-src 'none'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self'; form-action 'self'; frame-ancestors 'none'");
$feito=(bool)cfg_arq(); $msg=''; $ok=false; $reconecta=false;
if (!$feito&&$_SERVER['REQUEST_METHOD']==='POST') {
  $c=['host'=>trim($_POST['host']??'localhost'),'name'=>trim($_POST['db']??''),'user'=>trim($_POST['dbuser']??''),'pass'=>(string)($_POST['dbpass']??''),'sal'=>bin2hex(random_bytes(16))];
  $un=strtolower(trim($_POST['u']??'')); $nm=trim($_POST['nome']??''); $pw=(string)($_POST['p']??'');
  try {
    if (!https()&&!local()) throw new Exception('Abra esta página com https:// no começo do endereço.');
    if (!preg_match('/^[a-z0-9._-]{3,30}$/',$un)) throw new Exception('Usuário: 3 a 30 letras minúsculas, números, ponto ou traço.');
    $pdo=new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    foreach (array_filter(array_map('trim',explode(';',file_get_contents(__DIR__.'/schema.sql')))) as $sql) $pdo->exec($sql);
    $dono=$pdo->query('SELECT id,usuario,senha FROM admins ORDER BY criado_em LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    if ($dono) {
      $reconecta=true;
      if (!($un===$dono['usuario']&&password_verify($pw,$dono['senha']))) throw new Exception('Esse banco já tem o site instalado. Para reconectar, use o mesmo usuário e senha do painel.');
    } else {
      if ($nm==='') throw new Exception('Informe seu nome.');
      if ($m=senha_ok($pw)) throw new Exception($m);
      if ($pw!==($_POST['p2']??'')) throw new Exception('As senhas não são iguais.');
    }
    $dest=@is_writable(dirname(__DIR__))?dirname(__DIR__).'/caverna-config.php':__DIR__.'/config.php';
    if (!@is_writable(dirname($dest))) throw new Exception('A pasta do site não aceita gravação. No Gerenciador de arquivos, deixe a pasta com permissão 755.');
    if (!$reconecta) $pdo->prepare('INSERT INTO admins (id,usuario,nome,senha,criado_em) VALUES (?,?,?,?,UTC_TIMESTAMP())')->execute([rid(),$un,$nm,password_hash($pw,HASH)]);
    if (file_put_contents($dest,"<?php\nreturn ".var_export($c,true).";\n",LOCK_EX)===false) throw new Exception('Não consegui salvar a configuração (permissão de pasta).');
    @chmod($dest,0600); up_dir(); $ok=true;
  } catch (PDOException $e) { $msg='O banco recusou a conexão. Confira nome do banco, usuário e senha em hPanel → Bancos de dados (na Hostinger eles começam com u123456789_). Servidor: localhost.'; }
  catch (Throwable $e) { $msg=$e->getMessage(); }
}
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalar o site da Caverna</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;900&display=swap"><link rel="stylesheet" href="assets/admin.css?v=1"></head>
<body class="login-pg"><main class="login-caixa largo">
<img class="logo" src="assets/logo.svg" alt="Caverna" width="72" height="72">
<?php if ($ok): ?><h1>Pronto!</h1><p><?=$reconecta?'O site foi reconectado ao banco. Nada foi apagado.':'O banco foi criado e sua conta do painel também.'?></p><p>Por segurança, o instalador se desligou sozinho.</p><a class="bt" href="admin/">Abrir o painel</a>
<?php elseif ($feito): ?><h1>Já instalado</h1><p>Por segurança, o instalador não roda de novo.</p><a class="bt" href="admin/">Abrir o painel</a>
<?php else: ?><h1>Instalar o site</h1><form method="post" autocomplete="off">
<?php if ($msg): ?><p class="erro"><?=e($msg)?></p><?php endif ?>
<h2>1. Banco de dados <small>(crie em hPanel → Bancos de dados MySQL)</small></h2>
<label>Servidor<input name="host" value="<?=e($_POST['host']??'localhost')?>"></label>
<label>Nome do banco<input name="db" required value="<?=e($_POST['db']??'')?>" placeholder="u123456789_caverna"></label>
<label>Usuário do banco<input name="dbuser" required value="<?=e($_POST['dbuser']??'')?>" placeholder="u123456789_caverna"></label>
<label>Senha do banco<input name="dbpass" type="password" required></label>
<h2>2. Sua conta do painel</h2>
<label>Seu nome<input name="nome" value="<?=e($_POST['nome']??'')?>"></label>
<label>Usuário<input name="u" required autocapitalize="none" value="<?=e($_POST['u']??'')?>"></label>
<label>Senha <small>(10+ caracteres, letras e números)</small><input name="p" type="password" required autocomplete="new-password"></label>
<label>Repita a senha<input name="p2" type="password" autocomplete="new-password"></label>
<button class="bt">Instalar</button></form><?php endif ?>
</main></body></html>
