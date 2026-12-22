<?php
declare(strict_types=1);
require __DIR__.'/lib.php';
cabecalhos(CSP);
header('Cache-Control: no-cache'); header('Vary: Accept');
if (preg_match('#text/(markdown|x-markdown)#i',$_SERVER['HTTP_ACCEPT']??'')) { header('Content-Type: text/markdown; charset=utf-8'); echo md_site(); exit; }
$wa=ajuste('whatsapp'); $ig=ajuste('instagram'); $planos=ajuste('planos'); $hor=ajuste('horarios'); $capa=ajuste('capa'); $prods=produtos();
$fone=preg_replace('/^55(\d{2})(\d{4,5})(\d{4})$/','($1) $2-$3',$wa);
$seta='<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17L17 7"/><path d="M8 7h9v9"/></svg>';
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Caverna Ginásio de Escalada | Boulder no Centro de Curitiba</title>
<meta name="description" content="Ginásio de escalada e boulder no Centro de Curitiba há mais de 20 anos. Nunca escalou? A gente empresta o equipamento e ensina o básico. Diária a partir de R$ 55.">
<link rel="canonical" href="<?=SITE?>/">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="theme-color" content="#0a090b">
<meta name="geo.region" content="BR-PR"><meta name="geo.placename" content="Curitiba">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="Caverna Ginásio de Escalada">
<meta property="og:url" content="<?=SITE?>/">
<meta property="og:title" content="Caverna Ginásio de Escalada | Boulder em Curitiba">
<meta property="og:description" content="Mais de 20 anos impulsionando a escalada. Venha experimentar, mesmo sem nunca ter escalado.">
<meta property="og:image" content="<?=SITE?>/assets/og.jpg">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Caverna Ginásio de Escalada, Curitiba">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="assets/logo.svg" type="image/svg+xml">
<link rel="icon" href="assets/logo.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="assets/logo.png">
<script type="application/ld+json"><?=schema()?></script>
<script type="application/json" id="dados-agente"><?=json_encode(dados_agente(),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP)?></script>
<link rel="alternate" type="text/markdown" href="/llms.txt" title="Resumo em Markdown">
<link rel="preload" href="assets/fontes/montserrat.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fontes/fraunces.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/site.css?v=5">
<script src="assets/site.js?v=6" defer></script>
</head>
<body data-whats="<?=e($wa)?>">
<a class="pular" href="#conteudo">Pular para o conteúdo</a>

<header class="topo">
 <div class="wrap topo-in">
  <a href="#home" class="marca"><img class="logo" src="assets/logo.svg" alt="Caverna Ginásio de Escalada" width="52" height="52"><span class="marca-t">Caverna</span></a>
  <button class="menu-bt" aria-expanded="false" aria-controls="menu" aria-label="Abrir menu"><span></span><span></span><span></span></button>
  <nav id="menu" aria-label="Principal">
   <a href="#primeira-vez">Primeira vez</a><a href="sobre/">A Caverna</a><a href="#planos">Planos</a><?php if ($prods): ?><a href="#produtos">Loja</a><?php endif ?><a href="#duvidas">Dúvidas</a><a href="#local">Contato</a><a href="admin/" class="adm">Administrador</a>
   <button class="pill-bt laranja" data-wa="geral" data-botao="Topo · Fale com a gente">Fale com a gente</button>
  </nav>
 </div>
</header>

<main id="conteudo">
<section id="home" class="hero">
 <?php if ($capa): ?><img class="hero-foto" src="api.php?a=foto&amp;id=<?=e($capa)?>" alt=""><?php else: ?><div class="hero-foto hero-falsa" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><?php endif ?>
 <div class="hero-sombra" aria-hidden="true"></div>
 <div class="wrap hero-in">
  <?php if (fimano_ativo()): ?>
  <aside class="fimano" aria-label="Horários de fim de ano">
   <div class="fa-cab">
    <span class="fa-relogio" aria-hidden="true"><span>⏰</span><i>🎅</i></span>
    <p class="fa-tit"><span class="faixa vermelho">Horários</span><span class="faixa laranja">fim de ano<span class="fa-de">de</span></span></p>
   </div>
   <div class="fa-dias">
    <?php foreach (FIMANO as $col): ?><ul><?php foreach ($col as $d): ?><li<?=$d[1]==='Fechado'?' class="fechado"':''?>><b><?=e($d[0])?><?=$d[1]==='Fechado'?':':''?></b> <?=e($d[1])?></li><?php endforeach ?></ul><?php endforeach ?>
   </div>
  </aside>
  <?php endif ?>
  <div class="hero-txt">
   <h1 class="h1-visual"><span class="h-num">Mais de 20 anos</span>
    <span class="faixa vermelho">impulsionando</span>
    <span class="faixa laranja">a escalada</span></h1>
   <p class="lead">100% nacional, feita por quem vive o esporte. O lugar pra evoluir, treinar e fazer parte da comunidade que mais cresce.</p>
   <p class="lead forte">Nunca escalou? Ótimo, a maioria começa assim. A gente empresta o equipamento e te ensina o básico.</p>
   <div class="bts">
    <button class="pill-bt laranja grande" data-wa="geral" data-botao="Início · Quero experimentar">Quero experimentar</button>
    <a class="pill-bt contorno grande" href="#primeira-vez">Como funciona a 1ª vez</a>
   </div>
  </div>
  <div class="hero-lado">
   <img class="selo" src="assets/logo.svg" alt="Selo da Caverna Ginásio de Escalada" width="150" height="150">
   <ul class="pilulas hero-pil" aria-label="A Caverna em números">
    <li><span class="bola vermelho" aria-hidden="true">⛰️</span><b>+20</b> anos de história</li>
    <li><span class="bola amarelo" aria-hidden="true">🧗</span><b>+90</b> alunos mensalistas</li>
    <li><span class="bola laranja" aria-hidden="true">🪨</span><b>+100</b> boulders indoor</li>
    <li><span class="bola verde" aria-hidden="true">🏆</span><b>+7</b> atletas apoiados</li>
   </ul>
  </div>
 </div>
</section>

<section id="primeira-vez" class="secao">
 <div class="wrap">
  <div class="cab centro">
   <h2 class="titulo"><span class="faixa vermelho">Primeira vez</span> <span class="faixa laranja">na escalada?</span></h2>
   <p class="sub">Você não precisa saber nada, nem ter equipamento, nem estar em forma. É assim que funciona:</p>
  </div>
  <ol class="passos">
   <li><span class="num vermelho" aria-hidden="true">1</span><h3>É só chegar</h3><p>Não precisa agendar: venha a qualquer hora dentro do nosso horário de funcionamento.</p></li>
   <li><span class="num amarelo" aria-hidden="true">2</span><h3>Vem confortável</h3><p>Use roupa que deixe você se mexer, tipo roupa de academia, e traga uma garrafinha de água.</p></li>
   <li><span class="num laranja" aria-hidden="true">3</span><h3>A gente te ensina</h3><p>A equipe explica o básico, empresta o equipamento e mostra os boulders mais fáceis pra começar.</p></li>
   <li><span class="num verde" aria-hidden="true">4</span><h3>Escala no seu ritmo</h3><p>Cada boulder tem um nível, do bem fácil ao de atleta. Você sobe até onde se sentir bem.</p></li>
  </ol>
  <div class="boulder">
   <div>
    <h3 class="titulo menor"><span class="faixa vermelho">O que é</span> <span class="faixa laranja">boulder?</span></h3>
   </div>
   <div class="texto">
    <p>Boulder é a escalada em paredes mais baixas, <strong>sem corda e sem cadeirinha</strong>. Embaixo tem colchões grossos que amortecem a queda, então dá pra cair, rir e tentar de novo. Cada caminho na parede, chamado de “boulder” ou “via”, é marcado com agarras de uma cor e tem um nível de dificuldade.</p>
    <p>É um esporte que trabalha força, equilíbrio e cabeça ao mesmo tempo, e é ótimo pra fazer em grupo: um ajuda o outro a descobrir o caminho.</p>
    <button class="pill-bt laranja" data-wa="geral" data-botao="Primeira vez · Quero experimentar">Quero experimentar</button>
   </div>
  </div>
 </div>
</section>

<section id="porque" class="secao">
 <div class="wrap">
  <div class="cab centro">
   <h2 class="titulo"><span class="faixa vermelho">Por que a</span> <span class="faixa laranja">Caverna</span></h2>
   <p class="sub">Estrutura, horário e gente boa pra você escalar do primeiro boulder ao treino de atleta.</p>
  </div>
  <div class="grade cards">
   <?php foreach ([['01','Horário estendido','Treine quando der. Horários ampliados pra caber na sua rotina, de manhã, à tarde ou à noite.','vermelho'],['02','Comunidade e eventos','Mais que um ginásio: um ponto de encontro de quem escala, com eventos e gente que te puxa pra cima.','amarelo'],['03','Pra quem nunca escalou','Equipamento, orientação profissional e um ambiente acolhedor pra começar com segurança.','laranja'],['04','Spray wall gigante','Uma das maiores spray walls do país, pra treinar força e técnica de verdade.','verde']] as [$n,$t,$p,$c]): ?>
   <article class="card">
    <span class="num <?=$c?>"><?=$n?></span>
    <h3><?=e($t)?></h3>
    <p><?=e($p)?></p>
    <button class="seta" data-wa="geral" data-botao="A Caverna · <?=e($t)?>" aria-label="Falar com a Caverna sobre <?=e(mb_strtolower($t))?>"><?=$seta?></button>
   </article>
   <?php endforeach ?>
  </div>
 </div>
</section>

<section id="nossahistoria" class="secao">
 <div class="wrap duas">
  <div class="ano-card">
   <span class="ano">2002</span>
   <p class="faixa-txt"><span class="faixa vermelho">Tudo começou</span> <span class="faixa laranja">nos fundos</span> <span class="faixa vermelho">de uma loja.</span></p>
  </div>
  <div class="texto">
   <h2 class="titulo"><span class="faixa vermelho">Nossa</span> <span class="faixa laranja">história</span></h2>
   <p>Fundada em 2002 nos fundos da Pró Mountain, em Curitiba, a Caverna cresceu com a demanda, mudou de endereço e expandiu estruturas. Virou referência nacional, com uma enorme spray wall, ambiente acolhedor e apoio a atletas, e ajudou a escrever a história da escalada paranaense e brasileira.</p>
   <button class="pill-bt laranja" data-wa="geral" data-botao="História · Quero conhecer">Quero conhecer</button>
  </div>
 </div>
</section>

<section class="secao" aria-label="Propósito e valores">
 <div class="wrap duas">
  <div class="texto">
   <h2 class="titulo"><span class="faixa vermelho">Nosso</span> <span class="faixa laranja">propósito</span></h2>
   <p>Impulsionar a escalada no Brasil, oferecendo um ginásio completo com técnica, segurança e comunidade. Queremos que cada pessoa descubra seu potencial e faça parte de algo maior.</p>
  </div>
  <div>
   <p class="olho">Nossos valores</p>
   <ul class="pilulas valores">
    <li><span class="bola roxo" aria-hidden="true">🤝</span>Comunidade e apoio mútuo</li>
    <li><span class="bola laranja" aria-hidden="true">📈</span>Evolução constante e superação</li>
    <li><span class="bola verde" aria-hidden="true">🦺</span>Segurança em primeiro lugar</li>
    <li><span class="bola rosa" aria-hidden="true">🔥</span>Paixão pela escalada</li>
   </ul>
  </div>
 </div>
</section>

<section id="planos" class="secao">
 <div class="wrap">
  <div class="cab duas fim">
   <h2 class="titulo"><span class="h-num pequeno">Comece sua jornada.</span><span class="faixa vermelho">Escolha</span> <span class="faixa laranja">seu plano.</span></h2>
   <p class="sub">Todos os planos incluem acesso completo à estrutura e suporte da nossa equipe. Não tem equipamento? A gente empresta, é só escolher a opção com equipamento.</p>
  </div>
  <div class="grade planos">
   <?php foreach ($planos as $p): ?>
   <article class="plano<?=$p['destaque']?' destaque':''?>">
    <?php if ($p['destaque']): ?><p class="etiqueta">Mais escolhido</p><?php endif ?>
    <h3><?=e($p['nome'])?></h3>
    <p class="pdesc"><?=e($p['desc'])?></p>
    <div class="preco"><span class="rs">R$</span><span class="valor"><?=e($p['preco'])?></span><p><?=e($p['obs'])?></p></div>
    <p class="eq"><?php if ($p['precoEq']!==''): ?>Com equipamento: <strong>R$ <?=e($p['precoEq'])?></strong><?php endif ?></p>
    <button class="pill-bt laranja" data-wa="plano" data-plano="<?=e($p['nome'])?>" data-preco="<?=e($p['preco'])?>" data-preco-eq="<?=e($p['precoEq'])?>">Quero <?=e(mb_strtolower($p['nome'])==='diária'?'uma diária':(str_contains(mb_strtolower($p['nome']),'diárias')?'o pacote':'o '.mb_strtolower($p['nome'])))?></button>
   </article>
   <?php endforeach ?>
  </div>
 </div>
</section>

<section id="passeio" class="secao">
 <div class="wrap">
  <div class="passeio">
   <div>
    <p class="olho">Programa diferente em Curitiba</p>
    <h2 class="titulo"><span class="faixa vermelho">Bora sair</span> <span class="faixa laranja">da rotina?</span></h2>
   </div>
   <div class="texto">
    <p>Procurando um passeio diferente em Curitiba? Escalar é um rolê pra fazer com os amigos, em casal ou em família, no Centro da cidade e sem precisar de experiência nenhuma. Você sai de lá cansado, rindo e querendo voltar.</p>
    <ul class="pilulas compacta">
     <li><span class="bola roxo" aria-hidden="true">👯</span>Com amigos ou em casal</li>
     <li><span class="bola rosa" aria-hidden="true">📍</span>No Centro de Curitiba</li>
     <li><span class="bola verde" aria-hidden="true">🙌</span>Sem experiência</li>
    </ul>
    <button class="pill-bt laranja" data-wa="geral" data-botao="Passeio · Quero ir com a galera">Quero ir com a galera</button>
   </div>
  </div>
 </div>
</section>

<?php if ($prods): ?>
<section id="produtos" class="secao">
 <div class="wrap">
  <div class="cab centro">
   <h2 class="titulo"><span class="faixa vermelho">Loja da</span> <span class="faixa laranja">Caverna</span></h2>
   <p class="sub">Leve a Caverna com você. Pergunte pelo WhatsApp e retire no ginásio.</p>
  </div>
  <div class="grade produtos">
   <?php foreach ($prods as $p): ?>
   <article class="produto">
    <div class="pfoto"><?php if ($p['foto']): ?><img src="api.php?a=foto&amp;id=<?=e($p['foto'])?>" alt="<?=e($p['nome'])?>" loading="lazy"><?php else: ?><img src="assets/logo.svg" alt="" class="sem-foto"><?php endif ?></div>
    <div class="pcorpo">
     <h3><?=e($p['nome'])?></h3>
     <?php if ($p['descricao']!==''): ?><p><?=e($p['descricao'])?></p><?php endif ?>
     <div class="prod-rodape"><?php if ($p['preco']!==''): ?><span class="pvalor"><?=e(preg_match('/^\d/',$p['preco'])?'R$ '.$p['preco']:$p['preco'])?></span><?php endif ?>
     <button class="pill-bt laranja" data-wa="produto" data-item="<?=e($p['nome'])?>">Quero esse</button></div>
    </div>
   </article>
   <?php endforeach ?>
  </div>
 </div>
</section>
<?php endif ?>

<section id="duvidas" class="secao">
 <div class="wrap faq-wrap">
  <div class="cab">
   <h2 class="titulo"><span class="faixa vermelho">Dúvidas</span> <span class="faixa laranja">frequentes</span></h2>
   <p class="sub">Ficou alguma pergunta? Chama no WhatsApp que a gente responde.</p>
  </div>
  <div class="faq">
   <?php foreach (FAQ as [$q,$r]): ?>
   <details><summary><?=e($q)?></summary><p><?=e($r)?></p></details>
   <?php endforeach ?>
  </div>
 </div>
</section>

<section id="local" class="secao">
 <div class="wrap">
  <div class="local">
   <div>
    <p class="olho escuro">Onde estamos</p>
    <h2 class="end"><?=e(ajuste('endereco'))?></h2>
    <p class="bairro"><?=e(ajuste('bairro'))?></p>
    <p class="tel"><a href="tel:<?=e(tel_e164())?>"><?=e(tel_br())?></a></p>
    <?php if ($hor): ?><ul class="horarios" aria-label="Horários"><?php foreach ($hor as $h): ?><li><b><?=e($h['d'])?></b> <?=e($h['h'])?></li><?php endforeach ?></ul><?php endif ?>
   </div>
   <div class="bts">
    <a class="pill-bt contorno-escuro grande" href="<?=e(ajuste('mapa'))?>" target="_blank" rel="noopener">Abrir no mapa</a>
    <button class="pill-bt preto grande" data-wa="geral" data-botao="Contato · Como chegar?">Como chegar?</button>
   </div>
  </div>
 </div>
</section>
</main>

<footer class="rodape">
 <div class="wrap rodape-in">
  <span class="marca"><img class="logo" src="assets/logo.svg" alt="" width="40" height="40"><span class="marca-t">Caverna</span></span>
  <nav aria-label="Rodapé">
   <a href="sobre/">Sobre</a><a href="contato/">Contato</a><a href="#planos">Planos</a><a href="#duvidas">Dúvidas</a><a href="termos/">Termos e privacidade</a><a href="<?=e($ig)?>" target="_blank" rel="noopener me">Instagram</a>
   <a href="tel:<?=e(tel_e164())?>"><?=e($fone)?></a>
   <button class="link-bt" data-wa="geral" data-botao="Rodapé · WhatsApp">WhatsApp</button>
  </nav>
  <span class="npw">Powered by NPW</span>
 </div>
</footer>

<div class="modal" id="modal" hidden>
 <div class="modal-fundo" data-fechar></div>
 <form class="modal-caixa" id="form-wa" toolname="falar_com_a_caverna" tooldescription="Abre o WhatsApp da Caverna Ginásio de Escalada com uma mensagem pronta. A pessoa informa o nome (e, para fechar um plano, nascimento, e-mail, CPF e gênero) e confirma o envio no WhatsApp." role="dialog" aria-modal="true" aria-labelledby="m-tit" novalidate>
  <button type="button" class="fechar" data-fechar aria-label="Fechar">×</button>
  <img class="modal-logo" src="assets/logo.svg" alt="" width="56" height="56">
  <h2 id="m-tit"><span class="faixa vermelho">Fala com</span> <span class="faixa laranja">a Caverna</span></h2>
  <p class="m-plano" id="m-plano" hidden></p>
  <label>Seu nome<input name="nome" autocomplete="name" maxlength="80" required></label>
  <div id="m-extra" hidden>
   <label>Data de nascimento<input name="nasc" type="date" min="1920-01-01"></label>
   <label>E-mail<input name="email" type="email" autocomplete="email" maxlength="120" placeholder="voce@email.com"></label>
   <label>CPF<input name="cpf" inputmode="numeric" autocomplete="off" maxlength="14" placeholder="000.000.000-00"></label>
   <label>Gênero<select name="genero"><option value="">Escolha</option><option>Feminino</option><option>Masculino</option><option>Não-binário</option><option>Prefiro não dizer</option></select></label>
   <fieldset id="m-eq" hidden><legend>Equipamento</legend>
    <label class="radio"><input type="radio" name="eq" value="sem" checked> Tenho o meu</label>
    <label class="radio"><input type="radio" name="eq" value="com"> Quero emprestado</label>
   </fieldset>
   <p class="aviso-lgpd">Seus dados vão para o WhatsApp da Caverna e ficam guardados com segurança (criptografados) só para o controle interno da Caverna. Nada é vendido nem compartilhado.</p>
  </div>
  <p class="m-erro" id="m-erro" role="alert"></p>
  <button class="pill-bt verde grande cheio" type="submit"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.3-.5 0-1 .3-3.3-.7-2.8-1.1-4.5-4-4.7-4.2-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.3-.3.6-.3.8-.3h.6c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .5l-.3.5-.4.5c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1.1c.2-.3.4-.2.7-.1l2 1c.3.1.5.2.5.3.1.1.1.6-.1 1.2z"/></svg>Abrir o WhatsApp</button>
 </form>
</div>

<div class="cookies" id="cookies" hidden>
 <p>Usamos cookies para saber de onde você chegou no site e quantas pessoas clicam nos botões. Nada é vendido nem compartilhado.</p>
 <div><button class="pill-bt laranja" data-cookie="1">Aceitar</button><button class="pill-bt contorno" data-cookie="0">Só o necessário</button></div>
</div>
</body>
</html>
