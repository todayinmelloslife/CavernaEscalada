<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
function pagina(string $slug,string $titulo,array $h1,string $desc,string $corpo): void {
  cabecalhos(CSP); header('Cache-Control: no-cache');
  $url=SITE.'/'.$slug.'/'; $ig=ajuste('instagram');
  $ld=json_encode(['@context'=>'https://schema.org','@graph'=>[
    ['@type'=>$slug==='sobre'?'AboutPage':($slug==='contato'?'ContactPage':'WebPage'),'@id'=>$url.'#pagina','url'=>$url,'name'=>$titulo,'description'=>$desc,'inLanguage'=>'pt-BR','isPartOf'=>['@id'=>SITE.'/#site'],'about'=>['@id'=>SITE.'/#caverna']],
    ['@type'=>'BreadcrumbList','itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Início','item'=>SITE.'/'],['@type'=>'ListItem','position'=>2,'name'=>$h1[0].' '.$h1[1],'item'=>$url]]],
    ['@type'=>['LocalBusiness','ExerciseGym'],'@id'=>SITE.'/#caverna','name'=>'Caverna Ginásio de Escalada','url'=>SITE.'/','telephone'=>tel_e164(),'sameAs'=>mesmo_que(),
     'address'=>['@type'=>'PostalAddress','streetAddress'=>ajuste('endereco'),'addressLocality'=>'Curitiba','addressRegion'=>'PR','postalCode'=>'80060-110','addressCountry'=>'BR']]]],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP);
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($titulo)?> · Caverna Ginásio de Escalada</title>
<meta name="description" content="<?=e($desc)?>">
<link rel="canonical" href="<?=e($url)?>">
<meta name="theme-color" content="#0a090b">
<meta property="og:type" content="website"><meta property="og:locale" content="pt_BR"><meta property="og:url" content="<?=e($url)?>">
<meta property="og:title" content="<?=e($titulo)?> · Caverna Ginásio de Escalada"><meta property="og:description" content="<?=e($desc)?>"><meta property="og:image" content="<?=SITE?>/assets/og.jpg">
<link rel="icon" href="/assets/logo.svg" type="image/svg+xml">
<link rel="preload" href="/assets/fontes/montserrat.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/site.css?v=5">
<script type="application/ld+json"><?=$ld?></script>
</head>
<body>
<header class="topo"><div class="wrap topo-in">
 <a href="/" class="marca"><img class="logo" src="/assets/logo.svg" alt="Caverna Ginásio de Escalada" width="52" height="52"><span class="marca-t">Caverna</span></a>
 <nav aria-label="Principal" class="nav-int"><a href="/">Início</a><a href="/sobre/">Sobre</a><a href="/#planos">Planos</a><a href="/contato/">Contato</a></nav>
</div></header>
<main class="pg-int"><div class="wrap">
 <h1><span class="faixa vermelho"><?=e($h1[0])?></span><span class="faixa laranja"><?=e($h1[1])?></span></h1>
 <div class="conteudo"><?=$corpo?></div>
</div></main>
<footer class="rodape"><div class="wrap rodape-in">
 <span class="marca"><img class="logo" src="/assets/logo.svg" alt="" width="40" height="40"><span class="marca-t">Caverna</span></span>
 <nav aria-label="Rodapé"><a href="/">Início</a><a href="/sobre/">Sobre</a><a href="/contato/">Contato</a><a href="/termos/">Termos e privacidade</a><a href="<?=e($ig)?>" target="_blank" rel="noopener me">Instagram</a><a href="tel:<?=e(tel_e164())?>"><?=e(tel_br())?></a></nav>
 <span class="npw">Powered by NPW</span>
</div></footer>
</body>
</html>
<?php }
