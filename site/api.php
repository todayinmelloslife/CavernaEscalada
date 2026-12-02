<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
cabecalhos("default-src 'none'; frame-ancestors 'none'");
if (!cfg_arq()) erro('site não instalado',503);
$a=$_GET['a']??'';
$post=$_SERVER['REQUEST_METHOD']==='POST';

function aparelho(): array {
  $ua=$_SERVER['HTTP_USER_AGENT']??'';
  $ap=preg_match('/iPad|Tablet/i',$ua)?'Tablet':(preg_match('/Mobi|Android|iPhone/i',$ua)?'Celular':'Computador');
  $nv=match(true){(bool)preg_match('/Instagram/i',$ua)=>'Instagram',(bool)preg_match('/FBAN|FBAV/i',$ua)=>'Facebook',(bool)preg_match('/Edg\//',$ua)=>'Edge',(bool)preg_match('/SamsungBrowser/',$ua)=>'Samsung',(bool)preg_match('/Chrome|CriOS/',$ua)=>'Chrome',(bool)preg_match('/Firefox|FxiOS/',$ua)=>'Firefox',(bool)preg_match('/Safari/',$ua)=>'Safari',default=>'Outro'};
  return [$ap,$nv];
}
function aviso_email(string $tipo,string $nome,string $botao,string $item,string $orig,string $ap,string $email): void {
  $para=(string)ajuste('avisoEmail'); if ($para===''||!filter_var($para,FILTER_VALIDATE_EMAIL)||!function_exists('mail')) return;
  $host=preg_replace('/^www\./','',explode(':',$_SERVER['HTTP_HOST']??'cavernaescalada.com.br')[0]);
  if (!preg_match('/^[a-z0-9.-]+$/i',$host)) $host='cavernaescalada.com.br';
  $limpa=fn($s)=>str_replace(["\r","\n"],' ',$s);
  $assunto=($tipo==='plano'?'Novo pedido de plano: ':($tipo==='produto'?'Interesse em produto: ':'Novo contato pelo site: ')).$limpa($nome?:'sem nome').($item?' · '.$limpa($item):'');
  $corpo="Alguém apertou um botão no site da Caverna.\n\nNome: $nome\nBotão: $botao\n".($item?"Plano/produto: $item\n":'').($email?"E-mail: $email\n":'')."Veio de: $orig\nAparelho: $ap\nQuando: ".gmdate('d/m/Y H:i',time()-3*3600)."\n\nA mensagem completa e os outros dados estão no painel:\nhttps://$host/admin/\n";
  @mail($para,'=?UTF-8?B?'.base64_encode($assunto).'?=',$corpo,"From: Site da Caverna <site@$host>\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit");
}
function origem_txt($v): string { $v=strtolower(txt($v,80)); return preg_match('/^[a-z0-9 ._\-\/]{1,80}$/',$v)?$v:'direto'; }
function foto_salva(): string {
  $max=8*1024*1024;
  if ((int)($_SERVER['CONTENT_LENGTH']??0)>$max) erro('Foto grande demais (máximo 8 MB).');
  $raw=file_get_contents('php://input',false,null,0,$max+1);
  if ($raw===false||strlen($raw)>$max||strlen($raw)<20) erro('Foto inválida.');
  $info=@getimagesizefromstring($raw);
  if (!$info||!in_array($info[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP,IMAGETYPE_GIF],true)||$info[0]*$info[1]>40e6) erro('Use uma foto JPG, PNG ou WEBP.');
  $im=@imagecreatefromstring($raw); if (!$im) erro('Não consegui abrir a foto.');
  $w=imagesx($im); $h=imagesy($im); $k=min(1,1600/max($w,$h));
  if ($k<1) { $n=imagescale($im,(int)round($w*$k),(int)round($h*$k),IMG_BICUBIC); imagedestroy($im); $im=$n; }
  imagepalettetotruecolor($im); imagealphablending($im,true); imagesavealpha($im,true);
  $id=rid().'.webp'; $ok=function_exists('imagewebp')&&imagewebp($im,up_dir().'/'.$id,82);
  if (!$ok) { $id=substr($id,0,-5).'.jpg'; $bg=imagecreatetruecolor(imagesx($im),imagesy($im)); imagefill($bg,0,0,imagecolorallocate($bg,10,9,11)); imagecopy($bg,$im,0,0,0,0,imagesx($im),imagesy($im)); imagejpeg($bg,up_dir().'/'.$id,85); }
  imagedestroy($im);
  return $id;
}

if ($a==='foto'&&!$post) {
  $id=(string)($_GET['id']??'');
  if (!preg_match('/^[a-z0-9]{24}\.(webp|jpg)$/',$id)||!is_file($f=up_dir().'/'.$id)) { http_response_code(404); exit; }
  header('Content-Type: '.(str_ends_with($id,'.webp')?'image/webp':'image/jpeg'));
  header('Cache-Control: public, max-age=31536000, immutable');
  header('Content-Length: '.filesize($f)); readfile($f); exit;
}

if ($a==='clique'&&$post) {
  if (!origem_ok()) erro('origem não permitida',403);
  $d=corpo();
  if (!limite('c:'.iph(),40,3600)) out(['ok'=>true]);
  $tipo=in_array($d['tipo']??'',['geral','plano','produto'],true)?$d['tipo']:'geral';
  [$ap,$nv]=aparelho();
  $vis=preg_match('/^[a-z0-9]{24}$/',(string)($d['visitante']??''))?$d['visitante']:'';
  $pes=['mensagem'=>txt(str_replace("\n",' | ',(string)($d['mensagem']??'')),1500),'email'=>txt($d['email']??'',120),'nascimento'=>txt($d['nascimento']??'',10),'cpf'=>preg_replace('/[^\d.\-]/','',txt($d['cpf']??'',14)),'genero'=>txt($d['genero']??'',30)];
  $pes['mensagem']=str_replace(' | ',"\n",$pes['mensagem']);
  if ($pes['email']!==''&&!filter_var($pes['email'],FILTER_VALIDATE_EMAIL)) $pes['email']='';
  $nome=txt($d['nome']??'',80); $botao=txt($d['botao']??'',60)?:'?'; $item=txt($d['item']??'',120); $orig=origem_txt($d['origem']??'');
  q('INSERT INTO cliques (em,tipo,botao,item,nome,origem,aparelho,navegador,visitante,retorno,dados) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
    [agora(),$tipo,$botao,$item,$nome,$orig,$ap,$nv,$vis,!empty($d['retorno'])?1:0,cifra(array_filter($pes,fn($x)=>$x!==''))]);
  aviso_email($tipo,$nome,$botao,$item,$orig,$ap,$pes['email']);
  out(['ok'=>true]);
}

if ($a==='visita'&&$post) {
  if (!origem_ok()) erro('origem não permitida',403);
  $d=corpo();
  if (!limite('v:'.iph(),30,3600)) out(['ok'=>true]);
  $o=origem_txt($d['origem']??''); $dia=gmdate('Y-m-d',time()-3*3600);
  if (q('UPDATE visitas SET n=n+1 WHERE dia=? AND origem=?',[$dia,$o])->rowCount()===0) { try { q('INSERT INTO visitas (dia,origem,n) VALUES (?,?,1)',[$dia,$o]); } catch (PDOException $e) { q('UPDATE visitas SET n=n+1 WHERE dia=? AND origem=?',[$dia,$o]); } }
  out(['ok'=>true]);
}

if ($a==='eu') { sessao(); $l=!empty($_SESSION['uid']); if ($l) admin(); out(['logado'=>$l,'nome'=>$l?($_SESSION['nome']??''):'','csrf'=>$_SESSION['csrf']]); }

if ($a==='login'&&$post) {
  sessao(); if (!origem_ok()) erro('origem não permitida',403);
  if (!https()&&!local()) erro('Entre pelo endereço com https://',403);
  $d=corpo(); $u=strtolower(txt($d['usuario']??'',40)); $s=(string)($d['senha']??'');
  if (!limite('l:'.iph(),8,900)||!limite('u:'.$u,10,900)) erro('Muitas tentativas. Espere 15 minutos.',429);
  $r=q('SELECT id,nome,senha,sess_ver,pendente FROM admins WHERE usuario=?',[$u])->fetch();
  if (!$r||!password_verify($s,$r['senha'])) { if (!$r) password_hash($s,HASH); erro('Usuário ou senha incorretos.',401); }
  if ($r['pendente']) erro('Seu pedido de acesso ainda não foi aprovado. Avise a administradora.',403);
  if (password_needs_rehash($r['senha'],HASH)) q('UPDATE admins SET senha=? WHERE id=?',[password_hash($s,HASH),$r['id']]);
  session_regenerate_id(true);
  $_SESSION=['uid'=>$r['id'],'nome'=>$r['nome'],'sv'=>(int)$r['sess_ver'],'ini'=>time(),'vis'=>time(),'csrf'=>bin2hex(random_bytes(24))];
  out(['ok'=>true,'nome'=>$r['nome'],'csrf'=>$_SESSION['csrf']]);
}

if ($a==='cadastro'&&$post) {
  sessao(); if (!origem_ok()) erro('origem não permitida',403);
  if (!https()&&!local()) erro('Entre pelo endereço com https://',403);
  $d=corpo(); $un=strtolower(txt($d['usuario']??'',30)); $nm=txt($d['nome']??'',80); $pw=(string)($d['senha']??'');
  if (!limite('s:'.iph(),5,3600)) erro('Muitos pedidos. Tente mais tarde.',429);
  if ($nm==='') erro('Informe seu nome.');
  if (!preg_match('/^[a-z0-9._-]{3,30}$/',$un)) erro('Usuário: 3 a 30 letras minúsculas, números, ponto ou traço.');
  if ($m=senha_ok($pw)) erro($m);
  if ((int)q('SELECT COUNT(*) c FROM admins WHERE pendente=1')->fetch()['c']>=20) erro('Muitos pedidos aguardando. Fale com a administradora.',429);
  if (q('SELECT 1 FROM admins WHERE usuario=?',[$un])->fetch()) erro('Esse usuário já existe. Escolha outro.');
  q('INSERT INTO admins (id,usuario,nome,senha,dono,pendente,criado_em) VALUES (?,?,?,?,0,1,?)',[rid(),$un,$nm,password_hash($pw,HASH),agora()]);
  out(['ok'=>true]);
}

$eu=admin();
if ($post) csrf();

switch ($a) {
  case 'sair': $_SESSION=[]; session_destroy(); out(['ok'=>true]);
  case 'senha':
    $d=corpo(); $r=q('SELECT senha FROM admins WHERE id=?',[$eu['id']])->fetch();
    if (!password_verify((string)($d['atual']??''),$r['senha'])) erro('A senha atual está errada.');
    if ($m=senha_ok((string)($d['nova']??''))) erro($m);
    q('UPDATE admins SET senha=?,sess_ver=sess_ver+1 WHERE id=?',[password_hash((string)$d['nova'],HASH),$eu['id']]);
    $_SESSION['sv']=(int)$eu['sess_ver']+1; out(['ok'=>true]);
  case 'equipe':
    out(['dono'=>(bool)$eu['dono'],'eu'=>$eu['id'],'pessoas'=>$eu['dono']?q('SELECT id,usuario,nome,dono,pendente,criado_em FROM admins ORDER BY pendente DESC,criado_em')->fetchAll():[]]);
  case 'aprovar': case 'tirar':
    if (!$eu['dono']) erro('Só a dona pode fazer isso.',403);
    $d=corpo(); $id=(string)($d['id']??''); $t=q('SELECT dono FROM admins WHERE id=?',[$id])->fetch();
    if (!$t||$t['dono']||$id===$eu['id']) erro('Pessoa não encontrada.');
    if ($a==='aprovar') q('UPDATE admins SET pendente=0,sess_ver=sess_ver+1 WHERE id=?',[$id]); else q('DELETE FROM admins WHERE id=? AND dono=0',[$id]);
    out(['ok'=>true]);
  case 'cliques':
    $de=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['de']??'')?$_GET['de']:gmdate('Y-m-d',time()-30*86400);
    $ate=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['ate']??'')?$_GET['ate']:gmdate('Y-m-d',time()+86400);
    $c=q('SELECT id,em,tipo,botao,item,nome,origem,aparelho,navegador,visitante,retorno,dados FROM cliques WHERE em>=? AND em<? ORDER BY em DESC LIMIT 5000',[$de.' 03:00:00',gmdate('Y-m-d',strtotime($ate)+86400).' 03:00:00'])->fetchAll();
    foreach ($c as &$x) { $x+=decifra($x['dados']); unset($x['dados']); } unset($x);
    $v=q('SELECT dia,origem,n FROM visitas WHERE dia>=? AND dia<=? ORDER BY dia',[$de,$ate])->fetchAll();
    out(['cliques'=>$c,'visitas'=>$v,'de'=>$de,'ate'=>$ate]);
  case 'produtos': out(['produtos'=>produtos(true)]);
  case 'produto_salvar':
    $d=corpo(); $nome=txt($d['nome']??'',120); if ($nome==='') erro('Dê um nome ao produto.');
    $foto=(string)($d['foto']??''); if ($foto!==''&&(!preg_match('/^[a-z0-9]{24}\.(webp|jpg)$/',$foto)||!is_file(up_dir().'/'.$foto))) erro('Foto inválida.');
    $v=[$nome,txt($d['preco']??'',40),txt($d['descricao']??'',600),$foto,!empty($d['ativo'])?1:0,max(-999,min(999,(int)($d['ordem']??0)))];
    $id=(string)($d['id']??'');
    if ($id!==''&&preg_match('/^[a-z0-9]{24}$/',$id)&&q('SELECT 1 FROM produtos WHERE id=?',[$id])->fetch()) q('UPDATE produtos SET nome=?,preco=?,descricao=?,foto=?,ativo=?,ordem=? WHERE id=?',[...$v,$id]);
    else { $id=rid(); q('INSERT INTO produtos (nome,preco,descricao,foto,ativo,ordem,id,criado_em) VALUES (?,?,?,?,?,?,?,?)',[...$v,$id,agora()]); }
    out(['ok'=>true,'id'=>$id]);
  case 'produto_excluir':
    $d=corpo(); q('DELETE FROM produtos WHERE id=?',[(string)($d['id']??'')]); out(['ok'=>true]);
  case 'foto': if (!$post) erro('método inválido',405); out(['id'=>foto_salva()]);
  case 'config':
    $o=[]; foreach (array_keys(PADRAO) as $k) $o[$k]=ajuste($k); $o['avisoEmail']=(string)ajuste('avisoEmail'); out($o);
  case 'config_salvar':
    $d=corpo();
    $w=preg_replace('/\D/','',(string)($d['whatsapp']??'')); if (strlen($w)<12||strlen($w)>13) erro('WhatsApp: use DDI + DDD + número, ex.: 5541992017347.');
    foreach (['instagram','mapa'] as $k) if (($d[$k]??'')!==''&&!preg_match('#^https://[^\s"<>]{3,300}$#i',(string)$d[$k])) erro('Os links precisam começar com https://');
    $hs=[]; foreach (array_slice(is_array($d['horarios']??null)?$d['horarios']:[],0,10) as $h) if (is_array($h)&&txt($h['d']??'',40)!=='') $hs[]=['d'=>txt($h['d'],40),'h'=>txt($h['h']??'',60)];
    $ps=[]; foreach (array_slice(is_array($d['planos']??null)?$d['planos']:[],0,12) as $p) { if (!is_array($p)||txt($p['nome']??'',40)==='') continue;
      $ps[]=['id'=>preg_replace('/[^a-z0-9]/','',strtolower(txt($p['nome'],40)))?:rid(6),'nome'=>txt($p['nome'],40),'desc'=>txt($p['desc']??'',140),'preco'=>txt($p['preco']??'',12),'obs'=>txt($p['obs']??'',60),'precoEq'=>txt($p['precoEq']??'',12),'destaque'=>!empty($p['destaque'])]; }
    $capa=(string)($d['capa']??''); if ($capa!==''&&(!preg_match('/^[a-z0-9]{24}\.(webp|jpg)$/',$capa)||!is_file(up_dir().'/'.$capa))) erro('Foto de capa inválida.');
    $av=trim((string)($d['avisoEmail']??'')); if ($av!==''&&!filter_var($av,FILTER_VALIDATE_EMAIL)) erro('O e-mail para avisos não parece certo.');
    grava_ajuste('avisoEmail',$av);
    foreach (['whatsapp'=>$w,'instagram'=>txt($d['instagram']??'',300),'endereco'=>txt($d['endereco']??'',80),'bairro'=>txt($d['bairro']??'',80),'mapa'=>txt($d['mapa']??'',300),'horarios'=>$hs,'planos'=>$ps,'capa'=>$capa] as $k=>$v) grava_ajuste($k,$v);
    out(['ok'=>true]);
  case 'csv':
    $c=q('SELECT em,tipo,botao,item,nome,origem,aparelho,navegador,retorno,dados FROM cliques ORDER BY em DESC LIMIT 50000')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="cliques-caverna.csv"'); header('Cache-Control: no-store');
    $f=fopen('php://output','w'); fwrite($f,"\xEF\xBB\xBF");
    $n=fn($s)=>preg_match('/^[=+\-@\t\r]/',(string)$s)?"'".$s:$s;
    fputcsv($f,['Data e hora (Brasília)','Tipo','Botão','Plano/Produto','Nome','E-mail','Nascimento','CPF','Gênero','Veio de','Aparelho','Navegador','Já tinha vindo','Mensagem'],';');
    foreach ($c as $r) { $p=decifra($r['dados']); fputcsv($f,[gmdate('d/m/Y H:i',strtotime($r['em'].' UTC')-3*3600),$r['tipo'],$n($r['botao']),$n($r['item']),$n($r['nome']),$n($p['email']??''),$p['nascimento']??'',$p['cpf']??'',$n($p['genero']??''),$n($r['origem']),$r['aparelho'],$r['navegador'],$r['retorno']?'sim':'não',$n($p['mensagem']??'')],';'); }
    exit;
}
erro('ação desconhecida',404);
