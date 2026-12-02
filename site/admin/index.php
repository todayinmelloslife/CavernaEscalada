<?php
declare(strict_types=1);
require dirname(__DIR__).'/lib.php';
if (!cfg_arq()) { header('Location: ../install.php'); exit; }
cabecalhos("default-src 'self'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' blob: data:; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'; object-src 'none'");
header('Cache-Control: no-store'); header('X-Robots-Tag: noindex, nofollow');
?><!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Painel · Caverna</title>
<link rel="icon" href="../assets/logo.svg" type="image/svg+xml">
<link rel="stylesheet" href="../assets/admin.css?v=1">
<script src="../assets/admin.js?v=1" defer></script>
</head>
<body>
<main class="login-pg" id="tela-login" hidden>
 <form class="login-caixa" id="f-login">
  <img class="logo" src="../assets/logo.svg" alt="Caverna" width="72" height="72">
  <h1>Painel da Caverna</h1>
  <label>Usuário<input name="usuario" autocomplete="username" autocapitalize="none" required></label>
  <label>Senha<input name="senha" type="password" autocomplete="current-password" required></label>
  <p class="erro" id="login-erro" role="alert" hidden></p>
  <button class="bt">Entrar</button>
  <button type="button" class="link" data-troca="cad">Não tem conta? Criar conta</button>
 </form>
 <form class="login-caixa" id="f-cad" hidden>
  <img class="logo" src="../assets/logo.svg" alt="Caverna" width="72" height="72">
  <h1>Criar conta</h1>
  <p class="nota">Depois de criar, a administradora precisa aprovar seu acesso.</p>
  <label>Seu nome<input name="nome" autocomplete="name" required maxlength="80"></label>
  <label>Usuário <small>(para entrar)</small><input name="usuario" autocomplete="username" autocapitalize="none" required maxlength="30"></label>
  <label>Senha <small>(10+ caracteres, letras e números)</small><input name="senha" type="password" autocomplete="new-password" required></label>
  <label>Repita a senha<input name="senha2" type="password" autocomplete="new-password" required></label>
  <p class="erro" id="cad-erro" role="alert" hidden></p>
  <p class="ok" id="cad-ok" hidden>Pedido enviado! Assim que a administradora aprovar, é só entrar com esse usuário e senha.</p>
  <button class="bt">Pedir acesso</button>
  <button type="button" class="link" data-troca="login">Já tenho conta. Entrar</button>
 </form>
</main>

<div id="app" hidden>
 <header class="barra">
  <div class="barra-in">
   <span class="marca"><img class="logo" src="../assets/logo.svg" alt="" width="40" height="40"><b>Painel</b></span>
   <nav class="abas" role="tablist">
    <button role="tab" data-aba="cliques" aria-selected="true">Cliques</button>
    <button role="tab" data-aba="produtos">Produtos</button>
    <button role="tab" data-aba="site">Planos e site</button>
    <button role="tab" data-aba="conta">Conta</button>
   </nav>
   <a class="ver" href="../" target="_blank" rel="noopener">Ver site ↗</a>
  </div>
 </header>

 <section class="aba" id="aba-cliques">
  <div class="topo-aba">
   <h1>Quem clicou</h1>
   <div class="filtros">
    <select id="periodo" aria-label="Período"><option value="0">Hoje</option><option value="7" selected>Últimos 7 dias</option><option value="30">Últimos 30 dias</option><option value="90">Últimos 90 dias</option><option value="365">Último ano</option></select>
    <a class="bt contorno" href="../api.php?a=csv" id="csv">Baixar planilha</a>
   </div>
  </div>
  <div class="kpis" id="kpis"></div>
  <div class="caixa"><h2>Cliques por dia</h2><div id="g-dias" class="dias"></div></div>
  <div class="paineis">
   <div class="caixa"><h2>Botões mais clicados</h2><div id="g-botao" class="barras"></div></div>
   <div class="caixa"><h2>Planos pedidos</h2><div id="g-plano" class="barras"></div></div>
   <div class="caixa"><h2>De onde vieram</h2><div id="g-origem" class="barras"></div></div>
   <div class="caixa"><h2>Aparelho</h2><div id="g-aparelho" class="barras"></div></div>
  </div>
  <div class="caixa">
   <div class="lista-topo"><h2>Lista de cliques</h2><input type="search" id="busca" placeholder="Procurar nome, plano, origem…" aria-label="Procurar"></div>
   <div class="tabela-rola"><table><thead><tr><th>Quando</th><th>Nome</th><th>E-mail</th><th>Botão</th><th>Plano / produto</th><th>Veio de</th><th>Aparelho</th><th>Já tinha vindo?</th></tr></thead><tbody id="t-cliques"></tbody></table></div>
   <p class="vazio" id="sem-cliques" hidden>Nenhum clique nesse período ainda.</p>
  </div>
  <p class="nota">Clique numa linha para ver a mensagem completa e todos os dados da pessoa. E-mail, nascimento, CPF, gênero e mensagem ficam criptografados no banco e só aparecem aqui dentro do painel.</p>
 </section>

 <section class="aba" id="aba-produtos" hidden>
  <div class="topo-aba"><h1>Produtos da loja</h1><button class="bt" id="novo-prod">+ Novo produto</button></div>
  <div class="grade-prod" id="lista-prod"></div>
  <p class="vazio" id="sem-prod" hidden>Nenhum produto ainda. A seção “Loja” só aparece no site quando tiver pelo menos um produto visível.</p>
 </section>

 <section class="aba" id="aba-site" hidden>
  <div class="topo-aba"><h1>Planos e informações do site</h1></div>
  <form id="f-site" class="form-site">
   <div class="caixa">
    <h2>Planos</h2>
    <p class="nota">O botão de cada plano abre o formulário (nome, nascimento, CPF, gênero) e manda a mensagem “quero fechar o plano …”. Deixe “com equipamento” vazio se o plano não tiver essa opção.</p>
    <div id="planos-ed"></div>
    <button type="button" class="bt contorno" id="add-plano">+ Plano</button>
   </div>
   <div class="caixa">
    <h2>Horários</h2>
    <div id="horas-ed"></div>
    <button type="button" class="bt contorno" id="add-hora">+ Linha de horário</button>
   </div>
   <div class="caixa duas-col">
    <h2>Contato e endereço</h2>
    <label>WhatsApp (DDI + DDD + número)<input name="whatsapp" inputmode="numeric" required></label>
    <label>Instagram (link)<input name="instagram" type="url"></label>
    <label>Endereço<input name="endereco"></label>
    <label>Bairro e cidade<input name="bairro"></label>
    <label class="inteira">Link do mapa<input name="mapa" type="url"></label>
    <label class="inteira">E-mail para receber aviso a cada clique <small>(deixe vazio para não receber)</small><input name="avisoEmail" type="email"></label>
   </div>
   <div class="caixa">
    <h2>Foto de capa</h2>
    <p class="nota">Aparece no fundo do topo do site, escurecida, como nos posts do Instagram. Use uma foto horizontal do ginásio.</p>
    <div class="capa-linha"><div class="capa-prev" id="capa-prev"></div><div class="capa-bts"><label class="bt contorno arquivo">Escolher foto<input type="file" accept="image/*" id="capa-arq"></label><button type="button" class="bt contorno" id="capa-tira">Tirar foto</button></div></div>
   </div>
   <div class="salvar-barra"><button class="bt">Salvar</button></div>
  </form>
 </section>

 <section class="aba" id="aba-conta" hidden>
  <div class="topo-aba"><h1>Sua conta</h1></div>
  <form id="f-senha" class="caixa estreita">
   <h2>Trocar senha</h2>
   <label>Senha atual<input name="atual" type="password" autocomplete="current-password" required></label>
   <label>Senha nova <small>(10+ caracteres, letras e números)</small><input name="nova" type="password" autocomplete="new-password" required></label>
   <label>Repita a nova<input name="nova2" type="password" autocomplete="new-password" required></label>
   <button class="bt">Trocar senha</button>
  </form>
  <div class="caixa" id="equipe" hidden>
   <h2>Equipe</h2>
   <p class="nota">Quem cria conta na tela de entrada aparece aqui e só entra depois que você aprovar.</p>
   <div id="lista-equipe" class="lista-equipe"></div>
  </div>
  <button class="bt contorno" id="sair">Sair do painel</button>
 </section>
</div>

<dialog id="d-clique"><div class="d-clique">
  <h2 id="dc-tit">Clique</h2>
  <dl id="dc-dados"></dl>
  <h3>Mensagem enviada no WhatsApp</h3>
  <div class="dc-msg" id="dc-msg"></div>
  <div class="d-bts"><span></span><button type="button" class="bt" id="dc-fecha">Fechar</button></div>
</div></dialog>
<dialog id="d-prod">
 <form id="f-prod" method="dialog">
  <h2 id="d-prod-tit">Produto</h2>
  <div class="foto-ed"><div class="foto-prev" id="foto-prev"></div><div><label class="bt contorno arquivo">Escolher foto<input type="file" accept="image/*" id="foto-arq"></label><button type="button" class="bt contorno" id="foto-tira">Tirar foto</button></div></div>
  <label>Nome<input name="nome" maxlength="120" required></label>
  <label>Preço <small>(ex.: 89,90; deixe vazio para “consulte”)</small><input name="preco" maxlength="40"></label>
  <label>Descrição<textarea name="descricao" maxlength="600" rows="3"></textarea></label>
  <div class="linha2"><label>Ordem <small>(menor aparece antes)</small><input name="ordem" type="number" min="-999" max="999" value="0"></label><label class="check"><input name="ativo" type="checkbox" checked> Aparece no site</label></div>
  <p class="erro" id="prod-erro" hidden></p>
  <div class="d-bts"><button type="button" class="bt perigo" id="prod-excluir">Excluir</button><span></span><button type="button" class="bt contorno" value="cancel" id="prod-cancela">Cancelar</button><button class="bt" id="prod-salva">Salvar</button></div>
 </form>
</dialog>
<div class="toast" id="toast" role="status" hidden></div>
</body>
</html>
