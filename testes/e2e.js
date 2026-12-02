// Uso: BASE=http://127.0.0.1:8090 USU=caverna SENHA=... node testes/e2e.js
const {chromium}=require('playwright');
const BASE=process.env.BASE||'http://127.0.0.1:8090', USU=process.env.USU||'caverna', SENHA=process.env.SENHA||'C4vern43sc4l4d4';
const ok=(c,m)=>{if(!c){console.error('FALHOU: '+m);process.exitCode=1}else console.log('ok  '+m)};
(async()=>{
  const b=await chromium.launch(), erros=[];
  const ctx=await b.newContext({viewport:{width:390,height:844},userAgent:'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Instagram 300.0'});
  let wa=null;
  await ctx.route('https://wa.me/**',r=>{wa=decodeURIComponent(new URL(r.request().url()).searchParams.get('text'));r.fulfill({body:'wa'})});
  const p=await ctx.newPage();
  p.on('pageerror',e=>erros.push(e.message)); p.on('console',m=>{if(m.type()==='error')erros.push(m.text())});
  await p.goto(BASE+'/?utm_source=instagram');
  ok(await p.isVisible('#cookies'),'aviso de cookies aparece');
  await p.click('[data-cookie="1"]');
  ok((await ctx.cookies()).some(c=>c.name==='cv_id'),'cookie de visitante criado após aceitar');

  await p.click('.hero [data-botao="Início · Quero experimentar"]');
  ok(await p.isVisible('#modal'),'modal geral abre');
  ok(await p.isHidden('#m-extra'),'botão geral pede só o nome');
  await p.click('#form-wa [type=submit]');
  ok((await p.textContent('#m-erro')).includes('nome'),'nome é obrigatório');
  await p.fill('[name=nome]','Ana Teste');
  await Promise.all([p.waitForURL('https://wa.me/**'),p.click('#form-wa [type=submit]')]);
  ok(wa==='Oi, Caverna! Me chamo Ana Teste, vim pelo site e quero conhecer a Caverna.','mensagem geral: '+wa);

  await p.goto(BASE+'/');
  await p.click('[data-plano="Mensal"]');
  ok(await p.isVisible('[name=cpf]'),'plano pede CPF');
  ok(await p.isVisible('#m-eq'),'plano mensal mostra opção de equipamento');
  ok((await p.inputValue('[name=nome]'))==='Ana Teste','nome já vem preenchido');
  await p.fill('[name=nasc]','1995-04-20');
  await p.fill('[name=email]','ana@teste.com');
  await p.fill('[name=cpf]','11111111111');
  await p.selectOption('[name=genero]','Feminino');
  await p.click('#form-wa [type=submit]');
  ok((await p.textContent('#m-erro')).includes('CPF'),'CPF inválido é recusado: '+await p.textContent('#m-erro'));
  await p.fill('[name=cpf]','52998224725');
  ok((await p.inputValue('[name=cpf]'))==='529.982.247-25','CPF ganha máscara');
  await p.check('[name=eq][value=com]');
  await Promise.all([p.waitForURL('https://wa.me/**'),p.click('#form-wa [type=submit]')]);
  ok(wa.startsWith('Oi, Caverna! Me chamo Ana Teste, vim pelo site e quero fechar o plano Mensal com equipamento (R$ 285).'),'mensagem do plano: '+wa.split('\n')[0]);
  ok(wa.includes('CPF: 529.982.247-25')&&wa.includes('Data de nascimento: 20/04/1995')&&wa.includes('Gênero: Feminino')&&wa.includes('E-mail: ana@teste.com'),'dados do formulário vão na mensagem');

  await p.goto(BASE+'/');
  ok(!(await p.content()).includes('Mini Curso'),'mini curso saiu do site');
  await p.click('[data-plano="Diária"]');
  await p.keyboard.press('Escape');
  ok(await p.isHidden('#modal'),'Esc fecha o modal');
  await p.waitForTimeout(400);

  const a=await (await b.newContext({viewport:{width:1366,height:900}})).newPage();
  a.on('pageerror',e=>erros.push('admin: '+e.message));
  await a.goto(BASE+'/admin/');
  await a.fill('[name=usuario]',USU); await a.fill('[name=senha]','errada12345');
  await a.click('#f-login button'); await a.waitForSelector('#login-erro:not([hidden])');
  ok(true,'senha errada é recusada');
  await a.fill('[name=senha]',SENHA); await a.click('#f-login button');
  await a.waitForSelector('#t-cliques tr');
  const linhas=await a.$$eval('#t-cliques tr',t=>t.map(r=>r.innerText));
  ok(linhas.some(l=>l.includes('Ana Teste')&&l.includes('Mensal · com equipamento')&&l.includes('instagram')),'clique do plano aparece no painel com nome e origem');
  ok(linhas.some(l=>l.includes('Início · Quero experimentar')),'clique geral aparece no painel');
  ok(linhas.some(l=>l.includes('ana@teste.com')),'e-mail aparece na lista do painel');
  await a.click('#t-cliques tr:has-text("Mensal")');
  const det=await a.textContent('#d-clique');
  ok(det.includes('529.982.247-25')&&det.includes('20/04/1995')&&det.includes('Feminino'),'detalhe mostra CPF, nascimento e gênero');
  ok((await a.textContent('#dc-msg')).includes('quero fechar o plano Mensal'),'detalhe mostra a mensagem completa');
  ok(det.includes('Aceitou cookies?')&&det.includes('Chegou pela 1ª vez por')&&det.includes('instagram'),'detalhe mostra os cookies');
  await a.click('#dc-fecha');
  const antes=(await a.$$('#t-cliques tr')).length;
  await a.click('#t-cliques tr:has-text("Início")');
  a.once('dialog',x=>x.accept()); await a.click('#dc-apaga'); await a.waitForTimeout(700);
  ok((await a.$$('#t-cliques tr')).length===antes-1,'apagar um clique tira ele da lista');
  ok(await a.isVisible('#g-dias .dia'),'gráfico de cliques por dia aparece');
  ok(linhas.some(l=>l.includes('Celular · Instagram')),'aparelho e navegador detectados');
  ok(linhas.some(l=>l.includes('Aceitou')&&l.includes('1ª visita')&&/#[a-z0-9]{6}/.test(l)),'coluna de cookies mostra aceite, código e 1ª visita');

  await a.click('[data-aba=produtos]'); await a.click('#novo-prod');
  await a.fill('#f-prod [name=nome]','Camiseta <b>Caverna</b>'); await a.fill('#f-prod [name=preco]','89,90'); await a.fill('#f-prod [name=descricao]','Algodão, preta, logo na frente.');
  const png=Buffer.from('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','base64');
  await a.setInputFiles('#foto-arq',{name:'f.png',mimeType:'image/png',buffer:png});
  await a.waitForSelector('#foto-prev img');
  await a.click('#prod-salva'); await a.waitForSelector('.pcard');
  ok(true,'produto salvo com foto');

  await a.click('[data-aba=site]'); await a.waitForSelector('.linha-plano');
  await a.click('#add-hora');
  const ls=await a.$$('.linha-hora'); const ult=ls[ls.length-1];
  await (await ult.$('[data-k=d]')).fill('Sexta'); await (await ult.$('[data-k=h]')).fill('9h30 às 20h');
  await a.click('.salvar-barra .bt'); await a.waitForSelector('.toast:not(.ruim):not([hidden])');
  ok(true,'configuração salva');

  await p.goto(BASE+'/');
  ok(await p.isVisible('#produtos'),'seção de produtos aparece no site');
  ok((await p.innerHTML('#produtos')).includes('Camiseta &lt;b&gt;Caverna&lt;/b&gt;'),'nome do produto é escapado (sem HTML)');
  ok((await p.textContent('.horarios')).includes('Sexta'),'horário novo aparece no site');
  await p.click('[data-item^="Camiseta"]'); await p.fill('[name=nome]','Ana Teste');
  await Promise.all([p.waitForURL('https://wa.me/**'),p.click('#form-wa [type=submit]')]);
  ok(wa.includes('tenho interesse no produto Camiseta'),'mensagem do produto');

  const r=await p.request.post(BASE+'/api.php?a=produto_salvar',{data:{nome:'x'},headers:{Origin:BASE}});
  ok(r.status()===401,'API do painel recusa quem não entrou');
  const r2=await a.request.post(BASE+'/api.php?a=produto_salvar',{data:{nome:'x'},headers:{Origin:BASE}});
  ok(r2.status()===403,'API recusa sem token CSRF');
  const r3=await p.request.post(BASE+'/api.php?a=clique',{data:{tipo:'geral',botao:'x'},headers:{Origin:'https://malicioso.com'}});
  ok(r3.status()===403,'clique de outro site é recusado');
  for (const f of ['lib.php','../caverna-dados/caverna.sqlite','dados/caverna.sqlite']) { const s=(await p.request.get(BASE+'/'+f)).status(); ok(s===403||s===404,'arquivo interno bloqueado: '+f+' ('+s+')'); }
  ok(erros.length===0,'sem erros no navegador '+erros.join(' | '));
  await b.close();
})();
