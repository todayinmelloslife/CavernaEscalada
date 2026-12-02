import html,re
P='/tmp/claude-0/-home-user-Loja-3d/430d7586-d871-56c3-b1e7-a6bd3b9651c2/scratchpad/pdf/mensagens.html'
H='Seg e sex 9h30–17h\nTer a qui 9h30–20h\nSáb 10h–12h'

def fmt(t):
    t=html.escape(t)
    return re.sub(r'\[([^\]]+)\]',r'<span class="var">[\1]</span>',t)

def chat(nome,ini,trocas,rotulo):
    b=''.join(
        f'<div class="b-in">{fmt(t)}<span class="h">{h}</span></div>' if lado=='in' else
        f'<div class="b-out"><span class="atalho">atalho /{a}</span>{fmt(t)}<span class="h">{h} ✓✓</span></div>'
        for lado,t,h,a in trocas)
    return f'''<div class="chat"><div class="chat-top"><span class="av">{ini}</span><div><b>{nome}</b><br><span>{rotulo}</span></div></div><div class="chat-corpo">{b}</div></div>'''

def pg(titulo1,titulo2,olho,conteudo,n,rod):
    return f'''<section class="pg"><p class="olho">{olho}</p><h2 class="tit"><span class="faixa v">{titulo1}</span><span class="faixa l">{titulo2}</span></h2>{conteudo}<div class="rod"><span>Mensagens do site · {rod}</span><span>{n}</span></div></section>'''

def pedido(nome,plano,det,nasc,email,gen):
    return f'Oi, Caverna! Me chamo {nome}, vim pelo site e quero fechar o plano {plano}{det}.\n\nMeus dados:\nNome: {nome}\nData de nascimento: {nasc}\nE-mail: {email}\nCPF: 123.456.789-09\nGênero: {gen}'

ATALHOS=[
 ('boasvindas','Primeira resposta para quem apertou um botão geral'),
 ('iniciante','Pessoa respondeu que nunca escalou'),
 ('escalador','Pessoa respondeu que já escala'),
 ('diaria','Pedido do plano Diária'),
 ('5diarias','Pedido do pacote 5 Diárias'),
 ('mensal','Pedido do plano Mensal'),
 ('trimestral','Pedido do plano Trimestral'),
 ('minicurso','Pedido do Mini Curso'),
 ('produto','Interesse em produto da loja'),
]

eq_com='Seu equipamento fica separado pra você, é só chegar. 🧗'
eq_sem='Como você vai usar o seu equipamento, é só trazer tudo no dia. 🧗'

def resp_plano(plano,com):
    eq=eq_com if com else eq_sem
    base={
     'Diária':f'Oi, [nome]! Recebi seus dados, valeu! 🙌\n\nSua Diária fica em R$ {"68" if com else "55"}{" com equipamento" if com else ""}.\n{eq}\n\nQual dia e horário você quer vir?\n{H}\n\nO pagamento é [forma de pagamento].',
     '5 Diárias':f'Oi, [nome]! Recebi seus dados, valeu! 🙌\n\nSeu pacote de 5 Diárias fica em R$ {"320" if com else "265"}{" com equipamento" if com else ""} e vale [validade do pacote].\n{eq}\n\nPra ativar: [forma de pagamento]. Depois é só vir nos nossos horários:\n{H}',
     'Mensal':f'Oi, [nome]! Que demais ter você com a gente! 🔥\n\nSeu plano Mensal fica em R$ {"285" if com else "255"}/mês{" com equipamento" if com else ""}, com treino livre o mês todo.\n{eq}\n\nPra ativar: [forma de pagamento]. A partir de que dia você quer começar?\n{H}',
     'Trimestral':f'Oi, [nome]! Bora evoluir de verdade! 🔥\n\nSeu plano Trimestral fica em R$ {"812" if com else "736"}{" com equipamento" if com else ""}, três meses de treino livre.\n{eq}\n\nPra ativar: [forma de pagamento / parcelamento]. A partir de que dia você quer começar?',
    }
    return base[plano]

paginas=[]
n=7
# índice + como salvar
idx=''.join(f'<tr><td><span class="tag">/{a}</span></td><td>{d}</td></tr>' for a,d in ATALHOS)
paginas.append(pg('Respostas','prontas','Para a equipe da Caverna',f'''
<p>Nas próximas páginas está <b>cada mensagem que pode chegar pelo site</b>, do jeito que aparece no WhatsApp da Caverna, com uma <b>sugestão de resposta</b> logo abaixo. Cada resposta tem um <b>atalho</b>: salve uma vez e depois é só digitar <b>/</b> e o nome do atalho na conversa.</p>
<div class="caixa"><h3>Como salvar os atalhos no WhatsApp Business</h3>
<ol class="lista"><li>Abra o <b>WhatsApp Business</b> → <b>Configurações</b> (ou ⋮) → <b>Ferramentas comerciais</b> → <b>Respostas rápidas</b>.</li>
<li>Toque em <b>+</b>, cole a mensagem e escreva o atalho (ex.: <b>iniciante</b>).</li>
<li>Na conversa, digite <b>/iniciante</b> e toque na sugestão: a mensagem aparece pronta.</li>
<li>Troque o que estiver entre <span class="var">[colchetes]</span> antes de enviar: nome da pessoa, forma de pagamento, datas.</li></ol></div>
<div class="caixa"><h3>Lista de atalhos</h3><table><tr><th>Atalho</th><th>Quando usar</th></tr>{idx}</table></div>
<p class="nota">Dica: se a pessoa já mandou o nome na mensagem, troque <span class="var">[nome]</span> pelo nome dela. O WhatsApp Business não preenche sozinho.</p>''',n,'Respostas prontas'))
n+=1

boas='Oi, [nome]! Que bom te ver por aqui! 🧗 Bem-vindo(a) à Caverna.\n\nPra eu te ajudar melhor: você já escalou alguma vez ou seria a sua primeira vez?'
inic=f'Perfeito, a maioria das pessoas começa assim! 🙌\n\nAqui é boulder: paredes mais baixas, sem corda, com colchão grosso embaixo. A equipe te explica o básico e empresta o equipamento.\n\n👉 Pra primeira vez, a Diária com equipamento sai R$ 68. Se quiser mais orientação, tem o Mini Curso (R$ 120).\n👕 Vem com roupa confortável e traz uma garrafinha de água.\n\nQual dia fica melhor pra você?\n{H}'
esc=f'Que demais! Então você vai curtir a Caverna. 🔥\n\nSão +100 boulders e uma das maiores spray walls do país pra treinar força e técnica.\n\nValores (sem equipamento):\nDiária R$ 55 · 5 Diárias R$ 265\nMensal R$ 255 · Trimestral R$ 736\n\nBora marcar uma visita? Horários:\n{H}'
geral='Oi, Caverna! Me chamo Pedro, vim pelo site e quero conhecer a Caverna.'
geral2='Oi, Caverna! Me chamo Júlia, vim pelo site e quero conhecer a Caverna.'
c1=chat('Pedro','P',[('in',geral,'09:41',''),('out',boas.replace('[nome]','Pedro'),'09:43','boasvindas'),('in','Nunca escalei 😅','09:44',''),('out',inic,'09:45','iniciante')],'Botão geral · quem nunca escalou')
c2=chat('Júlia','J',[('in',geral2,'18:02',''),('out',boas.replace('[nome]','Júlia'),'18:03','boasvindas'),('in','Já escalo faz uns 2 anos!','18:05',''),('out',esc,'18:06','escalador')],'Botão geral · quem já escala')
paginas.append(pg('Botões','gerais','Mensagem que chega · tipo 1',f'<p>Todos os botões gerais mandam a mesma mensagem. A primeira resposta pergunta se a pessoa já escalou. Dependendo da resposta, use <b>/iniciante</b> ou <b>/escalador</b>.</p><div class="chats">{c1}{c2}</div>',n,'Respostas · botões gerais'))
n+=1

pessoas=[('Ana Souza','A','20/04/1995','ana.souza@email.com','Feminino'),('Lucas Lima','L','03/11/1990','lucas.lima@email.com','Masculino'),
 ('Marina Costa','M','15/07/2001','marina.c@email.com','Feminino'),('Rafael Alves','R','28/02/1988','rafa.alves@email.com','Masculino'),
 ('Carla Dias','C','09/09/1998','carla.dias@email.com','Feminino'),('Bruno Rocha','B','12/05/1993','bruno.r@email.com','Masculino'),
 ('Sofia Nunes','S','30/01/2003','sofia.nunes@email.com','Feminino'),('Gabriel Melo','G','21/06/1996','gabi.melo@email.com','Prefiro não dizer'),
 ('Luiza Prado','L','11/12/1999','luiza.prado@email.com','Feminino')]
planos=[('Diária','55','68','diaria'),('5 Diárias','265','320','5diarias'),('Mensal','255','285','mensal'),('Trimestral','736','812','trimestral')]
chats=[];i=0
for pl,sem,com,at in planos:
    for c in (False,True):
        nm,ini,nasc,em,gen=pessoas[i];i+=1
        det=f' com equipamento (R$ {com})' if c else f' sem equipamento (R$ {sem})'
        chats.append(chat(nm,ini,[('in',pedido(nm,pl,det,nasc,em,gen),'10:1'+str(i%10),''),('out',resp_plano(pl,c).replace('[nome]',nm.split()[0]),'10:2'+str(i%10),at)],f'Plano {pl} · {"com" if c else "sem"} equipamento'))
nm,ini,nasc,em,gen=pessoas[8]
mini=chat(nm,ini,[('in',pedido(nm,'Mini Curso',' (R$ 120)',nasc,em,gen),'15:20',''),('out',f'Oi, {nm.split()[0]}! Que legal que você quer aprender com a gente! 🙌\n\nO Mini Curso custa R$ 120 e é o básico da escalada com orientação da equipe.\n\nA próxima turma é [data e horário da turma]. Posso confirmar sua vaga?\nPra garantir: [forma de pagamento].','15:24','minicurso')],'Mini Curso')
prod=chat('Thiago','T',[('in','Oi, Caverna! Me chamo Thiago, vim pelo site e tenho interesse no produto Camiseta Caverna.','16:05',''),('out','Oi, Thiago! Que bom que curtiu! 😍\n\nA [nome do produto] sai R$ [valor]. [Qual tamanho / cor você prefere?]\n\nDá pra retirar aqui na Caverna (R. Tibagi, 674 · Centro) no nosso horário. Quer que eu separe pra você?','16:07','produto')],'Loja · interesse em produto')
grupos=[chats[0:4],chats[4:8]]
nomes=[('Diária e','5 Diárias'),('Mensal e','Trimestral')]
for g,(t1,t2) in zip(grupos,nomes):
    paginas.append(pg(t1,t2,'Mensagem que chega · tipo 2 · planos',f'<div class="chats quatro">{"".join(g)}</div>',n,'Respostas · planos'));n+=1
paginas.append(pg('Mini Curso','e produtos','Mensagem que chega · tipos 2 e 3',f'<div class="chats">{mini}{prod}</div><div class="caixa"><h3>Antes de salvar os atalhos, preencha</h3><ul class="lista"><li><span class="var">[forma de pagamento]</span>: ex. “Pix na chave X ou cartão aqui na recepção”.</li><li><span class="var">[validade do pacote]</span>: por quanto tempo valem as 5 Diárias.</li><li><span class="var">[data e horário da turma]</span>: a próxima turma do Mini Curso.</li><li><span class="var">[nome do produto]</span>, <span class="var">[valor]</span>: muda a cada produto.</li></ul></div>',n,'Respostas · mini curso e produtos'))

css='''
.chats{display:grid;grid-template-columns:1fr 1fr;gap:4mm;align-items:start}
.chat{background:#0b141a;border:.5mm solid #1f2c33;border-radius:5mm;overflow:hidden}
.chat-top{display:flex;align-items:center;gap:2.5mm;padding:2.5mm 3.5mm;background:#202c33;font-size:7.5pt;color:#aebac1}
.chat-top b{color:#e9edef;font-size:9pt}
.av{width:8mm;height:8mm;border-radius:50%;background:var(--roxo);display:grid;place-items:center;font-weight:900;color:#fff;font-size:9pt;flex:none}
.chat-corpo{display:flex;flex-direction:column;gap:2mm;padding:3mm;background:radial-gradient(circle at 20% 10%,rgba(255,255,255,.025) 0 1mm,transparent 1.2mm) 0 0/6mm 6mm,#0b141a}
.b-in,.b-out{max-width:94%;border-radius:2.5mm;padding:2mm 2.8mm 1.5mm;font-size:7.6pt;line-height:1.4;white-space:pre-line;color:#e9edef}
.b-in{align-self:flex-start;background:#202c33;border-top-left-radius:0}
.b-out{align-self:flex-end;background:#005c4b;border-top-right-radius:0}
.b-in .h,.b-out .h{display:block;text-align:right;font-size:6pt;color:#8fa4ad;margin-top:.6mm}
.b-out .h{color:#8fc3b8}
.atalho{display:inline-block;margin-bottom:1.2mm;background:var(--laranja2);color:#fff;font-weight:900;font-size:6.5pt;letter-spacing:.04em;border-radius:5mm;padding:.4mm 2mm}
.chats.quatro .b-in,.chats.quatro .b-out{font-size:7pt}
'''
s=open(P).read()
s=s.replace('</style>',css+'</style>',1)
s=s.replace('</body>',''.join(paginas)+'</body>',1)
open(P,'w').write(s)
print('ok',n)
