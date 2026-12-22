(()=>{
const $=s=>document.querySelector(s), WA=document.body.dataset.whats;
const ck=n=>{const m=document.cookie.match('(?:^|; )'+n+'=([^;]*)');return m?decodeURIComponent(m[1]):null};
const setCk=(n,v,d)=>{document.cookie=n+'='+encodeURIComponent(v)+';path=/;max-age='+d*86400+';SameSite=Lax'+(location.protocol==='https:'?';Secure':'')};
const ss={get:k=>{try{return sessionStorage.getItem(k)}catch(e){return null}},set:(k,v)=>{try{sessionStorage.setItem(k,v)}catch(e){}}};
const rid=()=>{const a='abcdefghijklmnopqrstuvwxyz0123456789',r=new Uint8Array(24);crypto.getRandomValues(r);return Array.from(r,x=>a[x%36]).join('')};
const post=(a,d)=>fetch('api.php?a='+a,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(d),keepalive:true,credentials:'same-origin'}).catch(()=>{});

function origemAtual(){
  const p=new URLSearchParams(location.search), u=(p.get('utm_source')||p.get('origem')||'').toLowerCase().replace(/[^a-z0-9 ._\-\/]/g,'').slice(0,60);
  if(u) return u;
  if(p.get('fbclid')) return 'facebook';
  if(p.get('gclid')) return 'google ads';
  let h='';try{h=document.referrer?new URL(document.referrer).hostname.replace(/^www\./,''):''}catch(e){}
  if(!h||h===location.hostname) return 'direto';
  for(const [k,v] of [['instagram','instagram'],['facebook','facebook'],['fb.','facebook'],['google','google'],['bing','bing'],['tiktok','tiktok'],['whatsapp','whatsapp'],['wa.me','whatsapp'],['linktr','linktree'],['youtube','youtube'],['t.co','twitter/x'],['twitter','twitter/x'],['x.com','twitter/x'],['wellhub','wellhub'],['gympass','wellhub']]) if(h.includes(k)) return v;
  return h.slice(0,60);
}
let origem=ss.get('cv_o'); const novaSessao=!origem;
if(!origem){origem=origemAtual();ss.set('cv_o',origem);ss.set('cv_lp',(location.pathname+location.search+location.hash).slice(0,120))}
let retorno=ss.get('cv_r')==='1', ultAntes=ss.get('cv_ua'); if(ultAntes===null){ultAntes=ck('cv_ult')||'';ss.set('cv_ua',ultAntes)}

function aplicaCookies(){
  if(ck('cv_ok')!=='1') return;
  if(!ck('cv_src')) setCk('cv_src',origem,365);
  if(!ck('cv_ini')) setCk('cv_ini',new Date().toISOString().slice(0,10),365);
  if(!ck('cv_id')) setCk('cv_id',rid(),365);
  else if(novaSessao&&ck('cv_ult')!==new Date().toDateString()){retorno=true;ss.set('cv_r','1')}
  setCk('cv_ult',new Date().toDateString(),365);
}
const origemFinal=()=>ck('cv_ok')==='1'&&ck('cv_src')?ck('cv_src'):origem;
aplicaCookies();
if(novaSessao) post('visita',{origem:origemFinal()});

const banner=$('#cookies');
if(ck('cv_ok')===null) banner.hidden=false;
banner.addEventListener('click',e=>{const b=e.target.closest('[data-cookie]');if(!b)return;setCk('cv_ok',b.dataset.cookie,180);banner.hidden=true;aplicaCookies()});

const menuBt=$('.menu-bt'), menu=$('#menu');
menuBt.addEventListener('click',()=>{const a=menu.classList.toggle('aberto');menuBt.setAttribute('aria-expanded',a)});
menu.addEventListener('click',e=>{if(e.target.closest('a')){menu.classList.remove('aberto');menuBt.setAttribute('aria-expanded','false')}});

const modal=$('#modal'), form=$('#form-wa'), extra=$('#m-extra'), eqBox=$('#m-eq'), tagPlano=$('#m-plano'), erroEl=$('#m-erro');
let atual=null, voltarFoco=null;
const f=n=>form.elements[n];
function abre(bt){
  atual={tipo:bt.dataset.wa,botao:bt.dataset.botao||'',plano:bt.dataset.plano||'',item:bt.dataset.item||'',preco:bt.dataset.preco||'',precoEq:bt.dataset.precoEq||''};
  voltarFoco=bt; erroEl.textContent='';
  const pl=atual.tipo==='plano';
  extra.hidden=!pl; eqBox.hidden=!(pl&&atual.precoEq);
  ['nasc','email','cpf','genero'].forEach(n=>f(n).required=pl);
  tagPlano.hidden=atual.tipo==='geral';
  tagPlano.textContent=pl?'Plano '+atual.plano+' · R$ '+atual.preco:'Produto: '+atual.item;
  $('#m-tit').innerHTML=pl?'<span class="faixa vermelho">Fechar meu</span> <span class="faixa laranja">plano</span>':'<span class="faixa vermelho">Fala com</span> <span class="faixa laranja">a Caverna</span>';
  const n=ss.get('cv_nome'); if(n&&!f('nome').value) f('nome').value=n;
  modal.hidden=false; document.body.style.overflow='hidden';
  setTimeout(()=>f('nome').focus(),30);
}
function fecha(){modal.hidden=true;document.body.style.overflow='';if(voltarFoco)voltarFoco.focus()}
document.addEventListener('click',e=>{const b=e.target.closest('[data-wa]');if(b){e.preventDefault();abre(b)}else if(e.target.closest('[data-fechar]'))fecha()});
document.addEventListener('keydown',e=>{
  if(modal.hidden) return;
  if(e.key==='Escape') return fecha();
  if(e.key==='Tab'){const fs=[...form.querySelectorAll('button,input,select')].filter(x=>x.offsetParent);const a=fs[0],z=fs[fs.length-1];
    if(e.shiftKey&&document.activeElement===a){e.preventDefault();z.focus()}else if(!e.shiftKey&&document.activeElement===z){e.preventDefault();a.focus()}}
});

f('cpf').addEventListener('input',e=>{let d=e.target.value.replace(/\D/g,'').slice(0,11);e.target.value=d.replace(/(\d{3})(\d)/,'$1.$2').replace(/(\d{3})(\d)/,'$1.$2').replace(/(\d{3})(\d{1,2})$/,'$1-$2')});
function cpfOk(c){c=c.replace(/\D/g,'');if(c.length!==11||/^(\d)\1+$/.test(c))return false;for(const t of [9,10]){let s=0;for(let i=0;i<t;i++)s+=+c[i]*(t+1-i);if(((s*10)%11)%10!==+c[t])return false}return true}
const dataBR=v=>v?v.split('-').reverse().join('/'):'';

form.addEventListener('submit',e=>{
  e.preventDefault(); erroEl.textContent='';
  const nome=f('nome').value.trim().replace(/\s+/g,' ');
  if(nome.length<2) return erro('Escreve seu nome pra gente saber com quem fala.','nome');
  let msg, dados={};
  if(atual.tipo==='plano'){
    const nasc=f('nasc').value, email=f('email').value.trim(), cpf=f('cpf').value, gen=f('genero').value;
    if(!nasc||nasc<'1920-01-01'||new Date(nasc)>new Date()) return erro('Coloca sua data de nascimento.','nasc');
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) return erro('Coloca um e-mail válido, tipo voce@email.com.','email');
    if(!cpfOk(cpf)) return erro('Esse CPF não parece certo. Confere os números?','cpf');
    if(!gen) return erro('Escolhe uma opção de gênero.','genero');
    const com=atual.precoEq&&form.querySelector('[name=eq]:checked').value==='com';
    const det=atual.precoEq?(com?' com equipamento (R$ '+atual.precoEq+')':' sem equipamento (R$ '+atual.preco+')'):' (R$ '+atual.preco+')';
    msg='Oi, Caverna! Me chamo '+nome+', vim pelo site e quero fechar o plano '+atual.plano+det+'.\n\nMeus dados:\nNome: '+nome+'\nData de nascimento: '+dataBR(nasc)+'\nE-mail: '+email+'\nCPF: '+cpf+'\nGênero: '+gen;
    dados={email,nascimento:dataBR(nasc),cpf,genero:gen};
    atual.item=atual.plano+(atual.precoEq?(com?' · com equipamento':' · sem equipamento'):'');
  } else if(atual.tipo==='produto'){
    msg='Oi, Caverna! Me chamo '+nome+', vim pelo site e tenho interesse no produto '+atual.item+'.';
  } else {
    msg='Oi, Caverna! Me chamo '+nome+', vim pelo site e quero conhecer a Caverna.';
  }
  ss.set('cv_nome',nome);
  post('clique',{tipo:atual.tipo,botao:atual.tipo==='plano'?'Planos · '+atual.plano:atual.tipo==='produto'?'Produtos · '+atual.item:atual.botao,item:atual.item,nome,mensagem:msg,...dados,origem:origemFinal(),visitante:ck('cv_ok')==='1'?ck('cv_id')||'':'',retorno,cookies:{aceitou:ck('cv_ok')==='1'?'sim':ck('cv_ok')==='0'?'não':'não respondeu',primeiraOrigem:ck('cv_src')||'',primeiraVisita:ck('cv_ini')||'',visitaAnterior:ultAntes?new Date(ultAntes).toISOString().slice(0,10):'',paginaEntrada:ss.get('cv_lp')||''}});
  ['nasc','cpf','email'].forEach(n=>f(n).value='');
  const url='https://wa.me/'+WA+'?text='+encodeURIComponent(msg);
  fecha();
  setTimeout(()=>{location.href=url},120);
});
function erro(t,campo){erroEl.textContent=t;f(campo).focus()}

const mc=navigator.modelContext, dEl=$('#dados-agente');
if(mc&&typeof mc.registerTool==='function'&&dEl){
  let D={};try{D=JSON.parse(dEl.textContent)}catch(e){}
  const res=t=>({content:[{type:'text',text:typeof t==='string'?t:JSON.stringify(t,null,1)}]});
  const nomes=(D.planos||[]).map(p=>p.nome);
  const tools=[
    {name:'caverna_informacoes',description:'Informações da Caverna Ginásio de Escalada (Curitiba): endereço, telefone, WhatsApp, horários, planos com preços e perguntas frequentes.',inputSchema:{type:'object',properties:{}},execute:async()=>res(D)},
    {name:'caverna_planos',description:'Lista os planos da Caverna (diária, pacotes, mensal, trimestral) com preço sem e com equipamento emprestado.',inputSchema:{type:'object',properties:{}},execute:async()=>res(D.planos||[])},
    {name:'caverna_horarios',description:'Horário de funcionamento da Caverna, incluindo horários especiais de fim de ano quando houver. Não precisa agendar.',inputSchema:{type:'object',properties:{}},execute:async()=>res({horarios:D.horarios,fimDeAno:D.horariosFimDeAno,agendamento:D.agendamento})},
    {name:'caverna_abrir_whatsapp',description:'Abre na página o formulário para falar com a Caverna no WhatsApp. Sem plano, abre o contato geral; com plano, abre o formulário de fechar aquele plano. A pessoa preenche e confirma o envio.',inputSchema:{type:'object',properties:{plano:{type:'string',enum:nomes,description:'Nome do plano (opcional).'}}},
      execute:async(a={})=>{const b=a.plano?[...document.querySelectorAll('[data-wa="plano"]')].find(x=>x.dataset.plano===a.plano):document.querySelector('.hero [data-wa="geral"]');if(!b)return res('Plano não encontrado. Planos: '+nomes.join(', '));abre(b);return res('Formulário aberto. A pessoa precisa colocar o nome'+(a.plano?' e os dados do plano':'')+' e tocar em "Abrir o WhatsApp".')}}
  ];
  for(const t of tools){try{mc.registerTool(t)}catch(e){}}
}
})();
