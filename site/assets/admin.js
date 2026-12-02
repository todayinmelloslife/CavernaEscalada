(()=>{
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const API='../api.php?a=';
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let csrf='';
async function api(a,dados,opt={}){
  const o={credentials:'same-origin',headers:{}};
  if(dados!==undefined){o.method='POST';o.headers['X-CSRF']=csrf;if(dados instanceof Blob){o.headers['Content-Type']=dados.type||'application/octet-stream';o.body=dados}else{o.headers['Content-Type']='application/json';o.body=JSON.stringify(dados)}}
  const r=await fetch(API+a+(opt.qs||''),o); let j={}; try{j=await r.json()}catch(e){}
  if(r.status===401&&a!=='login'){mostraLogin();throw new Error(j.erro||'Entre de novo')}
  if(!r.ok) throw new Error(j.erro||'Algo deu errado. Tente de novo.');
  return j;
}
function toast(t,ruim){const el=$('#toast');el.textContent=t;el.className='toast'+(ruim?' ruim':'');el.hidden=false;clearTimeout(toast.t);toast.t=setTimeout(()=>el.hidden=true,3200)}

function mostraLogin(){$('#app').hidden=true;$('#tela-login').hidden=false;setTimeout(()=>$('#f-login [name=usuario]').focus(),20)}
async function inicia(){
  try{const r=await api('eu');csrf=r.csrf;if(r.logado){entra()}else mostraLogin()}catch(e){mostraLogin()}
}
$('#f-login').addEventListener('submit',async e=>{
  e.preventDefault();const f=e.target, er=$('#login-erro');er.hidden=true;
  try{const r=await api('login',{usuario:f.usuario.value,senha:f.senha.value});csrf=r.csrf;f.senha.value='';entra()}
  catch(x){er.textContent=x.message;er.hidden=false}
});
$$('[data-troca]').forEach(b=>b.addEventListener('click',()=>{const c=b.dataset.troca==='cad';$('#f-login').hidden=c;$('#f-cad').hidden=!c;(c?$('#f-cad [name=nome]'):$('#f-login [name=usuario]')).focus()}));
$('#f-cad').addEventListener('submit',async e=>{
  e.preventDefault();const f=e.target,er=$('#cad-erro');er.hidden=true;$('#cad-ok').hidden=true;
  if(f.senha.value!==f.senha2.value){er.textContent='As senhas não são iguais.';er.hidden=false;return}
  try{await api('cadastro',{nome:f.nome.value,usuario:f.usuario.value,senha:f.senha.value});f.reset();$('#cad-ok').hidden=false}
  catch(x){er.textContent=x.message;er.hidden=false}
});
function entra(){$('#tela-login').hidden=true;$('#app').hidden=false;abreAba(location.hash.slice(1)||'cliques')}

function abreAba(n){
  if(!$('#aba-'+n)) n='cliques';
  $$('.abas [data-aba]').forEach(b=>b.setAttribute('aria-selected',b.dataset.aba===n));
  $$('.aba').forEach(s=>s.hidden=s.id!=='aba-'+n);
  history.replaceState(null,'','#'+n);
  ({cliques:carregaCliques,produtos:carregaProdutos,site:carregaSite,conta:carregaEquipe})[n]();
}
$('.abas').addEventListener('click',e=>{const b=e.target.closest('[data-aba]');if(b)abreAba(b.dataset.aba)});

/* ---------- Cliques ---------- */
let cliques=[], visitas=[];
const hojeBR=()=>new Date(Date.now()-3*3600e3).toISOString().slice(0,10);
const diaMenos=n=>new Date(Date.now()-3*3600e3-n*864e5).toISOString().slice(0,10);
const quando=s=>{const d=new Date(s.replace(' ','T')+'Z');return d.toLocaleString('pt-BR',{timeZone:'America/Sao_Paulo',day:'2-digit',month:'2-digit',hour:'2-digit',minute:'2-digit'})};
async function carregaCliques(){
  const p=+$('#periodo').value;
  try{const r=await api('cliques',undefined,{qs:'&de='+diaMenos(p)+'&ate='+hojeBR()});cliques=r.cliques;visitas=r.visitas;desenhaCliques()}catch(e){toast(e.message,1)}
}
$('#periodo').addEventListener('change',carregaCliques);
$('#busca').addEventListener('input',desenhaTabela);
function conta(lista,f){const m=new Map();lista.forEach(x=>{const k=f(x);if(k)m.set(k,(m.get(k)||0)+1)});return [...m].sort((a,b)=>b[1]-a[1])}
function barras(el,dados,cor){
  if(!dados.length){el.innerHTML='<p class="vazio">Nada ainda.</p>';return}
  const max=dados[0][1];
  el.innerHTML=dados.slice(0,8).map(([k,v])=>`<div class="barra-l"><span class="b-nome" title="${esc(k)}">${esc(k)}</span><span class="b-trilho"><i class="${cor}" data-w="${Math.max(4,Math.round(v/max*100))}"></i></span><b>${v}</b></div>`).join('');
  el.querySelectorAll('i[data-w]').forEach(i=>i.style.width=i.dataset.w+'%');
}
function desenhaCliques(){
  const vis=visitas.reduce((s,v)=>s+ +v.n,0), pessoas=new Set(cliques.map(c=>c.visitante||c.nome.toLowerCase())).size, planos=cliques.filter(c=>c.tipo==='plano').length;
  $('#kpis').innerHTML=[['Visitas no site',vis,'roxo'],['Cliques nos botões',cliques.length,'laranja'],['Pessoas diferentes',pessoas,'verde'],['Pedidos de plano',planos,'vermelho'],['Quem clicou ÷ visitas',vis?Math.round(cliques.length/vis*100)+'%':'—','rosa']]
    .map(([t,v,c])=>`<div class="kpi ${c}"><span>${t}</span><b>${v}</b></div>`).join('');
  dias();
  barras($('#g-botao'),conta(cliques,c=>c.botao),'laranja');
  barras($('#g-plano'),conta(cliques.filter(c=>c.tipo==='plano'),c=>c.item),'vermelho');
  const orig=new Map();visitas.forEach(v=>orig.set(v.origem,(orig.get(v.origem)||0)+ +v.n));
  barras($('#g-origem'),conta(cliques,c=>c.origem).length?conta(cliques,c=>c.origem):[...orig].sort((a,b)=>b[1]-a[1]),'roxo');
  barras($('#g-aparelho'),conta(cliques,c=>c.aparelho+' · '+c.navegador),'verde');
  desenhaTabela();
}
function dias(){
  const p=Math.max(1,+$('#periodo').value+1), m=new Map();
  for(let i=p-1;i>=0;i--) m.set(diaMenos(i),0);
  cliques.forEach(c=>{const d=new Date(new Date(c.em.replace(' ','T')+'Z').getTime()-3*3600e3).toISOString().slice(0,10);if(m.has(d))m.set(d,m.get(d)+1)});
  const v=[...m], max=Math.max(1,...v.map(x=>x[1])), el=$('#g-dias');
  el.innerHTML=v.map(([d,n])=>`<div class="dia" title="${d.split('-').reverse().join('/')}: ${n} clique(s)"><b>${n||''}</b><i data-h="${Math.round(n/max*100)}"></i><span>${v.length<=31?d.slice(8)+'/'+d.slice(5,7):''}</span></div>`).join('');
  el.querySelectorAll('i[data-h]').forEach(i=>i.style.height=Math.max(2,i.dataset.h)+'%');
}
const dClique=$('#d-clique');
function abreClique(id){
  const c=cliques.find(x=>String(x.id)===String(id)); if(!c) return;
  $('#dc-tit').textContent=(c.nome||'Sem nome')+' · '+quando(c.em);
  const linhas=[['Botão',c.botao],['Plano / produto',c.item],['E-mail',c.email],['Data de nascimento',c.nascimento],['CPF',c.cpf],['Gênero',c.genero],['Veio de',c.origem],['Aparelho',c.aparelho+' · '+c.navegador],['Já tinha vindo?',+c.retorno?'Sim':'Primeira vez']].filter(x=>x[1]);
  $('#dc-dados').innerHTML=linhas.map(([k,v])=>`<dt>${esc(k)}</dt><dd>${esc(v)}</dd>`).join('');
  $('#dc-msg').textContent=c.mensagem||'(mensagem não registrada)';
  dClique.showModal();
}
$('#t-cliques').addEventListener('click',e=>{const r=e.target.closest('[data-clique]');if(r)abreClique(r.dataset.clique)});
$('#t-cliques').addEventListener('keydown',e=>{const r=e.target.closest('[data-clique]');if(r&&(e.key==='Enter'||e.key===' ')){e.preventDefault();abreClique(r.dataset.clique)}});
$('#dc-fecha').addEventListener('click',()=>dClique.close());
function desenhaTabela(){
  const q=$('#busca').value.trim().toLowerCase();
  const l=cliques.filter(c=>!q||[c.nome,c.email,c.botao,c.item,c.origem,c.aparelho].join(' ').toLowerCase().includes(q));
  $('#t-cliques').innerHTML=l.slice(0,1000).map(c=>`<tr data-clique="${esc(c.id)}" tabindex="0"><td>${esc(quando(c.em))}</td><td><b>${esc(c.nome||'—')}</b></td><td>${esc(c.email||'—')}</td><td>${esc(c.botao)}</td><td>${esc(c.item||'—')}</td><td><span class="tag">${esc(c.origem)}</span></td><td>${esc(c.aparelho)} · ${esc(c.navegador)}</td><td>${+c.retorno?'Sim':'Primeira vez'}</td></tr>`).join('');
  $('#sem-cliques').hidden=l.length>0;
}

/* ---------- Fotos ---------- */
async function enviaFoto(arq){
  if(!arq) return '';
  if(arq.size>8*1024*1024) throw new Error('Foto grande demais (máximo 8 MB).');
  const r=await api('foto',arq);return r.id;
}
const fotoUrl=id=>'../api.php?a=foto&id='+encodeURIComponent(id);
function prev(el,id){el.innerHTML=id?`<img src="${esc(fotoUrl(id))}" alt="">`:'<span>Sem foto</span>'}

/* ---------- Produtos ---------- */
let prods=[], editando=null;
async function carregaProdutos(){
  try{prods=(await api('produtos')).produtos;}catch(e){return toast(e.message,1)}
  $('#lista-prod').innerHTML=prods.map(p=>`<button class="pcard${+p.ativo?'':' oculto'}" data-id="${esc(p.id)}"><span class="pfoto">${p.foto?`<img src="${esc(fotoUrl(p.foto))}" alt="" loading="lazy">`:'<span>Sem foto</span>'}</span><span class="pinfo"><b>${esc(p.nome)}</b><span>${esc(p.preco?(/^\d/.test(p.preco)?'R$ '+p.preco:p.preco):'Consulte')}</span>${+p.ativo?'':'<em>Escondido</em>'}</span></button>`).join('');
  $('#sem-prod').hidden=prods.length>0;
}
const dProd=$('#d-prod'), fProd=$('#f-prod');
function abreProd(p){
  editando=p?{...p}:{id:'',nome:'',preco:'',descricao:'',foto:'',ativo:1,ordem:0};
  $('#d-prod-tit').textContent=p?'Editar produto':'Novo produto';
  fProd.nome.value=editando.nome;fProd.preco.value=editando.preco;fProd.descricao.value=editando.descricao;fProd.ordem.value=editando.ordem;fProd.ativo.checked=!!+editando.ativo;
  $('#prod-excluir').hidden=!p;$('#prod-erro').hidden=true;prev($('#foto-prev'),editando.foto);
  dProd.showModal();fProd.nome.focus();
}
$('#novo-prod').addEventListener('click',()=>abreProd(null));
$('#lista-prod').addEventListener('click',e=>{const b=e.target.closest('[data-id]');if(b)abreProd(prods.find(p=>p.id===b.dataset.id))});
$('#prod-cancela').addEventListener('click',()=>dProd.close());
$('#foto-arq').addEventListener('change',async e=>{try{toast('Enviando foto…');editando.foto=await enviaFoto(e.target.files[0]);prev($('#foto-prev'),editando.foto);toast('Foto pronta')}catch(x){toast(x.message,1)}e.target.value=''});
$('#foto-tira').addEventListener('click',()=>{editando.foto='';prev($('#foto-prev'),'')});
fProd.addEventListener('submit',async e=>{
  e.preventDefault();
  try{await api('produto_salvar',{id:editando.id,nome:fProd.nome.value,preco:fProd.preco.value,descricao:fProd.descricao.value,ordem:+fProd.ordem.value||0,ativo:fProd.ativo.checked,foto:editando.foto});dProd.close();toast('Produto salvo');carregaProdutos()}
  catch(x){$('#prod-erro').textContent=x.message;$('#prod-erro').hidden=false}
});
$('#prod-excluir').addEventListener('click',async()=>{
  if(!confirm('Excluir “'+editando.nome+'”? Isso não tem volta.'))return;
  try{await api('produto_excluir',{id:editando.id});dProd.close();toast('Produto excluído');carregaProdutos()}catch(x){toast(x.message,1)}
});

/* ---------- Site ---------- */
let capa='';
const fSite=$('#f-site');
function linhaPlano(p={}){
  const d=document.createElement('div');d.className='linha-plano';
  d.innerHTML=`<label>Nome<input data-k="nome" maxlength="40" value="${esc(p.nome)}"></label><label class="larga">Descrição<input data-k="desc" maxlength="140" value="${esc(p.desc)}"></label><label>Preço (R$)<input data-k="preco" maxlength="12" value="${esc(p.preco)}"></label><label>Texto abaixo do preço<input data-k="obs" maxlength="60" value="${esc(p.obs)}"></label><label>Com equipamento (R$)<input data-k="precoEq" maxlength="12" value="${esc(p.precoEq)}"></label><label class="check"><input type="checkbox" data-k="destaque" ${p.destaque?'checked':''}> Mais escolhido</label><div class="ordem-bts"><button type="button" data-mv="-1" aria-label="Subir">↑</button><button type="button" data-mv="1" aria-label="Descer">↓</button><button type="button" data-rm aria-label="Tirar plano">✕</button></div>`;
  return d;
}
function linhaHora(h={}){const d=document.createElement('div');d.className='linha-hora';d.innerHTML=`<input data-k="d" maxlength="40" placeholder="Dia (ex.: Sexta)" value="${esc(h.d)}" aria-label="Dia"><input data-k="h" maxlength="60" placeholder="Horário (ex.: 9h30 às 20h)" value="${esc(h.h)}" aria-label="Horário"><div class="ordem-bts"><button type="button" data-rm aria-label="Tirar linha">✕</button></div>`;return d}
async function carregaSite(){
  let c;try{c=await api('config')}catch(e){return toast(e.message,1)}
  ['whatsapp','instagram','endereco','bairro','mapa','avisoEmail'].forEach(k=>fSite[k].value=c[k]||'');
  $('#planos-ed').replaceChildren(...(c.planos||[]).map(linhaPlano));
  $('#horas-ed').replaceChildren(...(c.horarios||[]).map(linhaHora));
  capa=c.capa||'';prev($('#capa-prev'),capa);
}
$('#add-plano').addEventListener('click',()=>$('#planos-ed').append(linhaPlano()));
$('#add-hora').addEventListener('click',()=>$('#horas-ed').append(linhaHora()));
fSite.addEventListener('click',e=>{
  const rm=e.target.closest('[data-rm]'),mv=e.target.closest('[data-mv]');
  if(rm) rm.closest('.linha-plano,.linha-hora').remove();
  if(mv){const l=mv.closest('.linha-plano');if(+mv.dataset.mv<0&&l.previousElementSibling)l.parentNode.insertBefore(l,l.previousElementSibling);else if(+mv.dataset.mv>0&&l.nextElementSibling)l.parentNode.insertBefore(l.nextElementSibling,l)}
});
const ler=el=>Object.fromEntries([...el.querySelectorAll('[data-k]')].map(i=>[i.dataset.k,i.type==='checkbox'?i.checked:i.value.trim()]));
$('#capa-arq').addEventListener('change',async e=>{try{toast('Enviando foto…');capa=await enviaFoto(e.target.files[0]);prev($('#capa-prev'),capa);toast('Foto pronta. Clique em Salvar.')}catch(x){toast(x.message,1)}e.target.value=''});
$('#capa-tira').addEventListener('click',()=>{capa='';prev($('#capa-prev'),'')});
fSite.addEventListener('submit',async e=>{
  e.preventDefault();
  const d=Object.fromEntries(['whatsapp','instagram','endereco','bairro','mapa','avisoEmail'].map(k=>[k,fSite[k].value.trim()]));
  d.planos=$$('#planos-ed .linha-plano').map(ler);d.horarios=$$('#horas-ed .linha-hora').map(ler);d.capa=capa;
  try{await api('config_salvar',d);toast('Salvo! O site já está atualizado.')}catch(x){toast(x.message,1)}
});

/* ---------- Conta ---------- */
async function carregaEquipe(){
  let r;try{r=await api('equipe')}catch(e){return}
  $('#equipe').hidden=!r.dono; if(!r.dono) return;
  const dia=s=>new Date(s.replace(' ','T')+'Z').toLocaleDateString('pt-BR');
  $('#lista-equipe').innerHTML=r.pessoas.map(p=>`<div class="pessoa"><div><b>${esc(p.nome)}</b> <span class="muted">@${esc(p.usuario)} · desde ${esc(dia(p.criado_em))}</span>${+p.dono?' <span class="tag">Dona</span>':+p.pendente?' <span class="tag aguarda">Aguardando aprovação</span>':''}</div>${+p.dono||p.id===r.eu?'':`<div class="pessoa-bts">${+p.pendente?`<button class="bt" data-aprovar="${esc(p.id)}">Aprovar</button>`:''}<button class="bt perigo" data-tirar="${esc(p.id)}" data-nome="${esc(p.nome)}">${+p.pendente?'Recusar':'Tirar acesso'}</button></div>`}</div>`).join('');
}
$('#lista-equipe').addEventListener('click',async e=>{
  const ap=e.target.closest('[data-aprovar]'),tr=e.target.closest('[data-tirar]');
  try{
    if(ap){await api('aprovar',{id:ap.dataset.aprovar});toast('Acesso aprovado')}
    else if(tr){if(!confirm('Tirar o acesso de '+tr.dataset.nome+'?'))return;await api('tirar',{id:tr.dataset.tirar});toast('Pronto')}
    else return;
    carregaEquipe();
  }catch(x){toast(x.message,1)}
});
$('#f-senha').addEventListener('submit',async e=>{
  e.preventDefault();const f=e.target;
  if(f.nova.value!==f.nova2.value) return toast('As senhas novas não são iguais.',1);
  try{await api('senha',{atual:f.atual.value,nova:f.nova.value});f.reset();toast('Senha trocada')}catch(x){toast(x.message,1)}
});
$('#sair').addEventListener('click',async()=>{try{await api('sair',{})}catch(e){}location.reload()});

inicia();
})();
