<?php
require dirname(__DIR__).'/pagina.php';
pagina('termos','Termos de uso e privacidade',['Termos e','privacidade'],'Termos de uso do site da Caverna Ginásio de Escalada e como tratamos seus dados e cookies, de acordo com a LGPD.',
'<p>Última atualização: 22/12/2026.</p>
<h2>Quem somos</h2><p>Este site é da <strong>Caverna Ginásio de Escalada</strong>, '.e(ajuste('endereco')).', Centro, Curitiba (PR), CEP 80060-110. Contato: <a href="tel:'.e(tel_e164()).'">'.e(tel_br()).'</a>.</p>
<h2>Uso do site</h2><p>O site apresenta o ginásio, os planos e os horários e encaminha você para o nosso WhatsApp. Preços, planos e horários podem mudar; o valor que vale é o confirmado pela equipe no atendimento. O uso do ginásio segue as regras e orientações de segurança da equipe.</p>
<h2>Dados que coletamos</h2><ul>
<li><strong>Em qualquer botão de WhatsApp:</strong> o nome que você digita, qual botão foi usado, de onde você chegou ao site (por exemplo, Instagram ou Google), o tipo de aparelho e navegador.</li>
<li><strong>Para fechar um plano:</strong> nome, data de nascimento, e-mail, CPF e gênero, além da mensagem enviada.</li></ul>
<p>Usamos esses dados só para atender você, controlar as matrículas e entender como as pessoas chegam até a Caverna. Os dados do formulário de planos ficam <strong>criptografados</strong> e só a equipe da Caverna tem acesso. <strong>Não vendemos nem compartilhamos</strong> seus dados.</p>
<h2>Cookies</h2><p>Guardamos sua escolha sobre cookies. Se você aceitar, usamos também cookies para reconhecer uma nova visita do mesmo aparelho, a data da primeira visita e por onde você chegou pela primeira vez. Se escolher “Só o necessário”, o site funciona normalmente sem esses cookies.</p>
<h2>Seus direitos (LGPD)</h2><p>Você pode pedir para ver, corrigir ou apagar seus dados a qualquer momento pelo <a href="tel:'.e(tel_e164()).'">'.e(tel_br()).'</a> (telefone ou WhatsApp).</p>');
