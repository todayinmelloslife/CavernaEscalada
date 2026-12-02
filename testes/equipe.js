// Uso: BASE=http://127.0.0.1:8090 USU=caverna SENHA=... node testes/equipe.js
const {chromium}=require('playwright');
const BASE=process.env.BASE||'http://127.0.0.1:8090', USU=process.env.USU||'caverna', SENHA=process.env.SENHA||'caverna2026xy';
const ok=(c,m)=>{if(!c){console.error('FALHOU: '+m);process.exitCode=1}else console.log('ok  '+m)};
(async()=>{
  const b=await chromium.launch(), nova='bia'+Date.now()%100000;
  const p=await (await b.newContext()).newPage();
  await p.goto(BASE+'/admin/');
  await p.click('[data-troca=cad]');
  await p.fill('#f-cad [name=nome]','Bia Teste'); await p.fill('#f-cad [name=usuario]',nova);
  await p.fill('#f-cad [name=senha]','biateste2026'); await p.fill('#f-cad [name=senha2]','biateste2026');
  await p.click('#f-cad .bt'); await p.waitForSelector('#cad-ok:not([hidden])');
  ok(true,'pedido de acesso enviado');
  await p.click('#f-cad [data-troca=login]');
  await p.fill('#f-login [name=usuario]',nova); await p.fill('#f-login [name=senha]','biateste2026'); await p.click('#f-login .bt');
  await p.waitForSelector('#login-erro:not([hidden])');
  ok((await p.textContent('#login-erro')).includes('aprovado'),'conta pendente não entra');

  const d=await (await b.newContext()).newPage();
  await d.goto(BASE+'/admin/#conta');
  await d.fill('#f-login [name=usuario]',USU); await d.fill('#f-login [name=senha]',SENHA); await d.click('#f-login .bt');
  await d.waitForSelector('#lista-equipe .pessoa');
  ok((await d.textContent('#lista-equipe')).includes('Aguardando aprovação'),'dona vê o pedido');
  await d.click('[data-aprovar]'); await d.waitForTimeout(600);
  ok(!(await d.textContent('#lista-equipe')).includes('Aguardando'),'dona aprova');

  await p.click('#f-login .bt'); await p.waitForSelector('#app:not([hidden])');
  ok(true,'pessoa aprovada entra');
  await p.click('[data-aba=conta]'); await p.waitForTimeout(500);
  ok(await p.isHidden('#equipe'),'quem não é dona não vê a equipe');
  const r=await p.evaluate(async()=>{const e=await (await fetch('../api.php?a=eu')).json();return (await fetch('../api.php?a=aprovar',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF':e.csrf},body:'{"id":"x"}'})).status});
  ok(r===403,'quem não é dona não aprova ninguém');

  d.once('dialog',x=>x.accept());
  await d.click('[data-tirar]'); await d.waitForTimeout(600);
  await p.reload(); await p.waitForSelector('#tela-login:not([hidden])');
  ok(true,'tirar acesso derruba a pessoa');
  await b.close();
})();
