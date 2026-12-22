<?php
require dirname(__DIR__).'/pagina.php';
$hor=ajuste('horarios'); $wa='https://wa.me/'.preg_replace('/\D/','',(string)ajuste('whatsapp')).'?text='.rawurlencode('Oi, Caverna! Vim pelo site e quero conhecer a Caverna.');
pagina('contato','Contato',['Fale com a','Caverna'],'Endereço, horário de funcionamento, telefone e WhatsApp da Caverna Ginásio de Escalada, no Centro de Curitiba.',
'<h2>Endereço</h2><p>'.e(ajuste('endereco')).' · '.e(ajuste('bairro')).' · CEP 80060-110<br><a href="'.e(ajuste('mapa')).'" target="_blank" rel="noopener">Abrir no mapa</a></p>
<h2>Telefone e WhatsApp</h2><p><a href="tel:'.e(tel_e164()).'">'.e(tel_br()).'</a> · <a href="'.e($wa).'" target="_blank" rel="noopener">Chamar no WhatsApp</a></p>
<h2>Horário de funcionamento</h2><ul>'.implode('',array_map(fn($h)=>'<li><strong>'.e($h['d']).':</strong> '.e($h['h']).'</li>',$hor)).'</ul><p>Não precisa agendar: é só chegar dentro do horário.</p>'
.(fimano_ativo()?'<h2>Horários de fim de ano</h2><ul>'.implode('',array_map(fn($x)=>'<li><strong>'.e($x[0]).':</strong> '.e($x[1]).'</li>',array_merge(...FIMANO))).'</ul>':'').'
<h2>Redes</h2><p><a href="'.e(ajuste('instagram')).'" target="_blank" rel="noopener me">Instagram @caverna.escalada</a></p>
<div class="bts"><a class="pill-bt laranja grande" href="/#planos">Ver planos</a></div>');
