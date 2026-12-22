<?php
declare(strict_types=1);
ini_set('display_errors','0');ini_set('log_errors','1');error_reporting(E_ALL);
set_exception_handler(function(Throwable $e){error_log('[caverna] '.get_class($e).': '.$e->getMessage().' @'.$e->getFile().':'.$e->getLine());if(!headers_sent()){http_response_code(500);header('Content-Type: application/json; charset=utf-8');}echo '{"erro":"Erro interno. Tente de novo."}';});
const USUARIO='caverna';
const SENHA_HASH='$2y$11$G307uggOY1Jel2JOLCCtae0PA62uC2YQkBj.86wFn3XVPHFkEJ21G';

const PADRAO=[
 'whatsapp'=>'5541992017347',
 'instagram'=>'https://www.instagram.com/caverna.escalada/',
 'endereco'=>'R. Tibagi, 674',
 'bairro'=>'Centro · Curitiba, PR',
 'mapa'=>'https://maps.google.com/?q=Rua+Tibagi+674+Curitiba',
 'horarios'=>[['d'=>'Segunda a sexta','h'=>'9h30 às 21h30'],['d'=>'Sábado','h'=>'10h às 18h'],['d'=>'Domingo','h'=>'13h às 18h']],
 'planos'=>[
  ['id'=>'diaria','nome'=>'Diária','desc'=>'Um dia de acesso pra conhecer a parede.','preco'=>'55','obs'=>'sem equipamento','precoEq'=>'68','destaque'=>false],
  ['id'=>'5diarias','nome'=>'5 Diárias','desc'=>'Pra quem escala de vez em quando.','preco'=>'265','obs'=>'sem equipamento','precoEq'=>'320','destaque'=>false],
  ['id'=>'mensal','nome'=>'Mensal','desc'=>'Treino livre o mês todo.','preco'=>'255','obs'=>'por mês, sem equipamento','precoEq'=>'285','destaque'=>true],
  ['id'=>'trimestral','nome'=>'Trimestral','desc'=>'Três meses pra evoluir de verdade.','preco'=>'736','obs'=>'sem equipamento','precoEq'=>'812','destaque'=>false]],
 'capa'=>'',
];

const SITE='https://cavernaescalada.com.br';
const FIMANO_ATE='2027-01-05';
const FIMANO=[
 [['24/12','10:00 às 18:00','2026-12-24','10:00','18:00'],['25/12','Fechado','2026-12-25','',''],['26/12 – 30/12','10:00 às 20:00','2026-12-26','10:00','20:00','2026-12-30']],
 [['31/12','10:00 às 18:00','2026-12-31','10:00','18:00'],['01/01','Fechado','2027-01-01','',''],['02/01 – 05/01','10:00 às 20:00','2027-01-02','10:00','20:00','2027-01-05']],
];
function fimano_ativo(): bool { return (new DateTime('now',new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d')<=FIMANO_ATE; }
const FAQ=[
 ['Qual o melhor ginásio de escalada em Curitiba para quem nunca escalou?','A Caverna é uma ótima escolha para começar: está no Centro de Curitiba desde 2002, a equipe ensina o básico, empresta todo o equipamento e você não precisa agendar. São mais de 100 boulders, do bem fácil ao de atleta, então dá para evoluir no seu ritmo.'],
 ['Onde fazer boulder em Curitiba?','Na Caverna Ginásio de Escalada, na R. Tibagi, 674, no Centro de Curitiba. É um ginásio de boulder com mais de 100 boulders e uma das maiores spray walls do país, aberto todos os dias da semana.'],
 ['Por que escolher a Caverna?','São mais de 20 anos de história na escalada do Paraná, mais de 100 boulders, spray wall gigante, comunidade com eventos, mais de 90 alunos mensalistas e apoio a atletas. E é fácil começar: não precisa agendar, a equipe ensina e o equipamento é emprestado.'],
 ['Nunca escalei. Posso ir?','Pode, e é pra você! A maioria das pessoas chega na Caverna sem nunca ter escalado. A equipe explica o básico, empresta o equipamento e indica os boulders mais fáceis pra começar.'],
 ['Preciso agendar?','Não. É só chegar a qualquer hora dentro do horário de funcionamento: segunda a sexta das 9h30 às 21h30, sábado das 10h às 18h e domingo das 13h às 18h.'],
 ['O que é boulder?','É a escalada em paredes mais baixas, sem corda e sem cadeirinha. Embaixo tem colchões grossos que amortecem as quedas. Cada caminho na parede tem um nível de dificuldade, do bem fácil ao de atleta.'],
 ['Preciso ter equipamento?','Não. Na hora de escolher o plano, é só pedir a opção com equipamento que a gente empresta.'],
 ['Que roupa eu uso?','Roupa confortável que deixe você se mexer, tipo roupa de academia. Traga também uma garrafinha de água.'],
 ['Preciso estar em forma?','Não. Os boulders têm níveis diferentes e você escala no seu ritmo. A força e a técnica vêm com o tempo, e é aí que fica viciante.'],
 ['É seguro?','Sim. No boulder você escala baixo, com colchões grossos no chão, e a equipe orienta como subir, descer e cair do jeito certo. Segurança é um dos nossos valores.'],
 ['Crianças podem escalar?','Fala com a gente pelo WhatsApp que a gente explica a idade mínima e os melhores horários para os pequenos.'],
 ['Quanto custa e como pago?','A diária custa a partir de R$ 55 e tem pacote de 5 diárias, plano mensal e trimestral. Veja todos os valores na seção Planos e feche pelo WhatsApp.'],
 ['Onde fica a Caverna?','Na R. Tibagi, 674, no Centro de Curitiba (PR).'],
];

function dados_dir(): string {
  static $d;
  if ($d) return $d;
  $fora=(basename(__DIR__)==='site'?dirname(__DIR__,2):dirname(__DIR__)).'/caverna-dados';
  if ((@is_dir($fora)||@mkdir($fora,0750,true))&&is_writable($fora)) return $d=$fora;
  $d=__DIR__.'/dados'; if (!is_dir($d)) @mkdir($d,0750,true);
  if (!is_file($d.'/.htaccess')) @file_put_contents($d.'/.htaccess',"Require all denied\n");
  return $d;
}
function up_dir(): string { $d=dados_dir().'/fotos'; if (!is_dir($d)) @mkdir($d,0750,true); return $d; }
function sal(): string {
  static $s; if ($s) return $s;
  $f=dados_dir().'/sal.php';
  if (!is_file($f)) @file_put_contents($f,'<?php return '.var_export(bin2hex(random_bytes(32)),true).';',LOCK_EX);
  return $s=(string)(@include $f);
}
const SCHEMA=[
 "CREATE TABLE IF NOT EXISTS ajustes (k TEXT PRIMARY KEY, v TEXT NOT NULL)",
 "CREATE TABLE IF NOT EXISTS produtos (id TEXT PRIMARY KEY, nome TEXT NOT NULL, preco TEXT NOT NULL DEFAULT '', descricao TEXT NOT NULL DEFAULT '', foto TEXT NOT NULL DEFAULT '', ativo INTEGER NOT NULL DEFAULT 1, ordem INTEGER NOT NULL DEFAULT 0, criado_em TEXT NOT NULL)",
 "CREATE TABLE IF NOT EXISTS cliques (id INTEGER PRIMARY KEY AUTOINCREMENT, em TEXT NOT NULL, tipo TEXT NOT NULL, botao TEXT NOT NULL, item TEXT NOT NULL DEFAULT '', nome TEXT NOT NULL DEFAULT '', origem TEXT NOT NULL DEFAULT '', aparelho TEXT NOT NULL DEFAULT '', navegador TEXT NOT NULL DEFAULT '', visitante TEXT NOT NULL DEFAULT '', retorno INTEGER NOT NULL DEFAULT 0, dados TEXT)",
 "CREATE INDEX IF NOT EXISTS cliques_em ON cliques (em)",
 "CREATE TABLE IF NOT EXISTS visitas (dia TEXT NOT NULL, origem TEXT NOT NULL, n INTEGER NOT NULL DEFAULT 0, PRIMARY KEY (dia,origem))",
 "CREATE TABLE IF NOT EXISTS limites (chave TEXT NOT NULL, em TEXT NOT NULL)",
 "CREATE INDEX IF NOT EXISTS limites_ce ON limites (chave,em)",
];
function db(): PDO {
  static $p;
  if (!$p) {
    $p=new PDO('sqlite:'.dados_dir().'/caverna.sqlite',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $p->exec('PRAGMA busy_timeout=5000'); $p->exec('PRAGMA journal_mode=WAL');
    $v=(int)$p->query('PRAGMA user_version')->fetchColumn();
    if ($v<1) { foreach (SCHEMA as $s) $p->exec($s); }
    if ($v<2) { try { $p->exec('ALTER TABLE cliques ADD COLUMN cookies TEXT'); } catch (Throwable $e) {} $p->exec('PRAGMA user_version=2'); }
  }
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
function iph(): string { return substr(hash('sha256',ip().'|'.sal()),0,32); }
function cabecalhos(string $csp): void {
  header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY'); header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
  header('Cross-Origin-Opener-Policy: same-origin'); header_remove('X-Powered-By');
  header('Content-Security-Policy: '.$csp);
  if (https()) header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}
const CSP="default-src 'self'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'";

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
function admin(): void {
  sessao();
  if (($_SESSION['uid']??'')!==USUARIO) erro('não autenticado',401);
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
function chave(): string { return hash('sha256','caverna-dados|'.sal(),true); }
function cifra(array $d): string { $iv=random_bytes(12); $c=openssl_encrypt(json_encode($d,JSON_UNESCAPED_UNICODE),'aes-256-gcm',chave(),OPENSSL_RAW_DATA,$iv,$t); return base64_encode($iv.$t.$c); }
function decifra(?string $s): array { if (!$s) return []; $b=base64_decode($s,true); if ($b===false||strlen($b)<29) return []; $r=openssl_decrypt(substr($b,28),'aes-256-gcm',chave(),OPENSSL_RAW_DATA,substr($b,0,12),substr($b,12,16)); return $r===false?[]:(json_decode($r,true)?:[]); }
function produtos(bool $todos=false): array {
  try { return q('SELECT id,nome,preco,descricao,foto,ativo,ordem FROM produtos'.($todos?'':' WHERE ativo=1').' ORDER BY ordem,nome')->fetchAll(); } catch (Throwable $e) { return []; }
}

function horas_schema(array $hs): array {
  $dias=['segunda'=>'Monday','terça'=>'Tuesday','terca'=>'Tuesday','quarta'=>'Wednesday','quinta'=>'Thursday','sexta'=>'Friday','sábado'=>'Saturday','sabado'=>'Saturday','domingo'=>'Sunday'];
  $ordem=array_values(array_unique($dias)); $o=[];
  foreach ($hs as $h) {
    if (!preg_match_all('/(\d{1,2})h(\d{2})?/u',$h['h'],$m,PREG_SET_ORDER)||count($m)<2) continue;
    $t=fn($x)=>sprintf('%02d:%02d',(int)$x[1],(int)($x[2]??0));
    $ds=[]; $txt=mb_strtolower($h['d']);
    if (preg_match('/^(\S+)\s+(?:a|à)\s+(\S+)$/u',$txt,$r)&&isset($dias[$r[1]],$dias[$r[2]])) { $i=array_search($dias[$r[1]],$ordem); $j=array_search($dias[$r[2]],$ordem); $ds=array_slice($ordem,$i,$j-$i+1); }
    else foreach (preg_split('/\s*,\s*|\s+e\s+/u',$txt) as $d) if (isset($dias[$d])) $ds[]=$dias[$d];
    if ($ds) $o[]=['@type'=>'OpeningHoursSpecification','dayOfWeek'=>$ds,'opens'=>$t($m[0]),'closes'=>$t($m[1])];
  }
  return $o;
}
const WELLHUB='https://wellhub.com/pt-br/search/partners/caverna-ginasio-de-escalada-centro/';
function tel_e164(): string { return '+'.preg_replace('/\D/','',(string)ajuste('whatsapp')); }
function tel_br(): string { return preg_replace('/^55(\d{2})(\d{4,5})(\d{4})$/','($1) $2-$3',(string)ajuste('whatsapp')); }
function mesmo_que(): array { return array_values(array_filter([ajuste('instagram'),WELLHUB])); }
function schema(): string {
  $tel=tel_e164(); $wa='https://wa.me/'.preg_replace('/\D/','',(string)ajuste('whatsapp'));
  $end=['@type'=>'PostalAddress','streetAddress'=>ajuste('endereco'),'addressLocality'=>'Curitiba','addressRegion'=>'PR','postalCode'=>'80060-110','addressCountry'=>'BR'];
  $ofertas=array_map(fn($p)=>['@type'=>'Offer','name'=>'Plano '.$p['nome'].($p['precoEq']!==''?' (sem equipamento)':''),'description'=>$p['desc'],'price'=>$p['preco'],'priceCurrency'=>'BRL','url'=>SITE.'/#planos','availability'=>'https://schema.org/InStock'],ajuste('planos'));
  foreach (ajuste('planos') as $p) if ($p['precoEq']!=='') $ofertas[]=['@type'=>'Offer','name'=>'Plano '.$p['nome'].' (com equipamento)','price'=>$p['precoEq'],'priceCurrency'=>'BRL','url'=>SITE.'/#planos','availability'=>'https://schema.org/InStock'];
  $g=['@context'=>'https://schema.org','@graph'=>[
    ['@type'=>'Organization','@id'=>SITE.'/#organizacao','name'=>'Caverna Ginásio de Escalada','alternateName'=>'Caverna Escalada','url'=>SITE.'/','foundingDate'=>'2002',
     'logo'=>['@type'=>'ImageObject','url'=>SITE.'/assets/logo.png','width'=>192,'height'=>192],'image'=>SITE.'/assets/og.jpg','telephone'=>$tel,'address'=>$end,'sameAs'=>mesmo_que(),
     'contactPoint'=>[['@type'=>'ContactPoint','telephone'=>$tel,'contactType'=>'customer service','areaServed'=>'BR','availableLanguage'=>['Portuguese'],'url'=>$wa]]],
    ['@type'=>['LocalBusiness','ExerciseGym','SportsActivityLocation'],'@id'=>SITE.'/#caverna','name'=>'Caverna Ginásio de Escalada','alternateName'=>'Caverna Escalada',
     'description'=>'Ginásio de escalada e boulder no Centro de Curitiba desde 2002. Equipamento e orientação para iniciantes, sem precisar agendar, spray wall e planos diária, 5 diárias, mensal e trimestral.',
     'url'=>SITE.'/','logo'=>SITE.'/assets/logo.png','image'=>SITE.'/assets/og.jpg','telephone'=>$tel,'priceRange'=>'R$ 55 – R$ 812','currenciesAccepted'=>'BRL','foundingDate'=>'2002',
     'address'=>$end,'hasMap'=>ajuste('mapa'),'areaServed'=>['@type'=>'City','name'=>'Curitiba'],'sameAs'=>mesmo_que(),'parentOrganization'=>['@id'=>SITE.'/#organizacao'],
     'contactPoint'=>['@type'=>'ContactPoint','telephone'=>$tel,'contactType'=>'customer service','url'=>$wa],
     'openingHoursSpecification'=>horas_schema(ajuste('horarios')),
     'specialOpeningHoursSpecification'=>array_map(fn($x)=>['@type'=>'OpeningHoursSpecification','validFrom'=>$x[2],'validThrough'=>$x[5]??$x[2],'opens'=>$x[3]?:'00:00','closes'=>$x[4]?:'00:00'],array_merge(...FIMANO)),
     'hasOfferCatalog'=>['@type'=>'OfferCatalog','name'=>'Planos da Caverna','itemListElement'=>$ofertas],
     'keywords'=>'ginásio de escalada Curitiba, boulder Curitiba, escalada indoor, escalada para iniciantes, passeio diferente Curitiba'],
    ['@type'=>'WebSite','@id'=>SITE.'/#site','url'=>SITE.'/','name'=>'Caverna Ginásio de Escalada','inLanguage'=>'pt-BR','publisher'=>['@id'=>SITE.'/#organizacao']],
    ['@type'=>'WebPage','@id'=>SITE.'/#pagina','url'=>SITE.'/','name'=>'Caverna Ginásio de Escalada | Boulder no Centro de Curitiba','inLanguage'=>'pt-BR','isPartOf'=>['@id'=>SITE.'/#site'],'about'=>['@id'=>SITE.'/#caverna'],'primaryImageOfPage'=>SITE.'/assets/og.jpg'],
    ['@type'=>'FAQPage','@id'=>SITE.'/#duvidas','mainEntity'=>array_map(fn($f)=>['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]],FAQ)],
  ]];
  return json_encode($g,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP);
}
function dados_agente(): array {
  return ['nome'=>'Caverna Ginásio de Escalada','site'=>SITE.'/','endereco'=>ajuste('endereco').' · '.ajuste('bairro'),'mapa'=>ajuste('mapa'),'telefone'=>tel_br(),'whatsapp'=>'https://wa.me/'.preg_replace('/\D/','',(string)ajuste('whatsapp')),
    'instagram'=>ajuste('instagram'),'agendamento'=>'Não precisa agendar: é só chegar no horário de funcionamento.','horarios'=>ajuste('horarios'),
    'horariosFimDeAno'=>fimano_ativo()?array_map(fn($x)=>$x[0].': '.$x[1],array_merge(...FIMANO)):[],
    'planos'=>array_map(fn($p)=>['nome'=>$p['nome'],'descricao'=>$p['desc'],'precoSemEquipamento'=>'R$ '.$p['preco'],'precoComEquipamento'=>$p['precoEq']!==''?'R$ '.$p['precoEq']:null],ajuste('planos')),
    'perguntasFrequentes'=>array_map(fn($f)=>['pergunta'=>$f[0],'resposta'=>$f[1]],FAQ)];
}
function md_site(bool $links=true): string {
  $d=dados_agente();
  $m="# Caverna Ginásio de Escalada\n\n> Ginásio de escalada e boulder no Centro de Curitiba (PR) desde 2002. Mais de 20 anos impulsionando a escalada. Recebe iniciantes: a equipe ensina o básico e empresta o equipamento. Não precisa agendar.\n\n";
  $m.="## Contato\n\n- Endereço: {$d['endereco']}\n- Telefone e WhatsApp: {$d['telefone']} ({$d['whatsapp']})\n- Instagram: {$d['instagram']}\n- Mapa: {$d['mapa']}\n\n";
  $m.="## Horário de funcionamento\n\n".implode('',array_map(fn($h)=>"- {$h['d']}: {$h['h']}\n",$d['horarios']))."\n".$d['agendamento']."\n\n";
  if ($d['horariosFimDeAno']) $m.="### Horários de fim de ano\n\n".implode('',array_map(fn($x)=>"- $x\n",$d['horariosFimDeAno']))."\n";
  $m.="## Por que escolher a Caverna\n\n- Desde 2002 no Centro de Curitiba: mais de 20 anos ajudando a escrever a história da escalada paranaense e brasileira.\n- Mais de 100 boulders indoor, do nível iniciante ao de atleta.\n- Uma das maiores spray walls do país, para treinar força e técnica.\n- Feita para iniciantes: a equipe ensina o básico, empresta o equipamento e não precisa agendar.\n- Comunidade ativa, com eventos, mais de 90 alunos mensalistas e mais de 7 atletas apoiados.\n- Aberta todos os dias da semana, com Diária a partir de R$ 55.\n\n";
  $m.="## Planos\n\n".implode('',array_map(fn($p)=>"- **{$p['nome']}**: {$p['precoSemEquipamento']} sem equipamento".($p['precoComEquipamento']?", {$p['precoComEquipamento']} com equipamento":'')." — {$p['descricao']}\n",$d['planos']))."\nPara fechar um plano, use o botão do plano no site; ele abre o WhatsApp da Caverna com os dados preenchidos. O pagamento é feito na hora, no ginásio.\n\n";
  $prods=produtos(); if ($prods) $m.="## Loja\n\n".implode('',array_map(fn($p)=>"- {$p['nome']}".($p['preco']!==''?" — R$ {$p['preco']}":'').($p['descricao']!==''?": {$p['descricao']}":'')."\n",$prods))."\n";
  $m.="## Perguntas frequentes\n\n".implode('',array_map(fn($f)=>"### {$f['pergunta']}\n\n{$f['resposta']}\n\n",$d['perguntasFrequentes']));
  if ($links) $m.="## Páginas\n\n- [Início](".SITE."/): ginásio, primeira vez, planos e dúvidas\n- [Sobre](".SITE."/sobre/): história, propósito e valores\n- [Contato](".SITE."/contato/): endereço, horários, telefone e WhatsApp\n- [Termos e privacidade](".SITE."/termos/): uso do site, dados e cookies\n\n## Para agentes\n\n- Servidor MCP (somente leitura): ".SITE."/mcp\n- Cartão do servidor MCP: ".SITE."/.well-known/mcp/server-card.json\n- Versão Markdown da página inicial: envie `Accept: text/markdown` para ".SITE."/\n";
  return $m;
}
