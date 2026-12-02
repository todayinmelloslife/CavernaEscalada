# Site da Caverna Ginásio de Escalada

Site de uma página no estilo do Instagram da Caverna, com painel do administrador.

- **Site** (`site/index.php`): o mesmo texto do site antigo, visual novo com a logo e as cores da marca.
- **Botões gerais**: pedem o nome e abrem o WhatsApp com “Oi, Caverna! Me chamo …, vim pelo site e quero conhecer a Caverna.”
- **Botões dos planos**: pedem nome, data de nascimento, CPF, gênero e (quando tem) com/sem equipamento, e mandam “quero fechar o plano …” com os dados.
- **Produtos**: “Quero esse” manda “tenho interesse no produto …”.
- **Painel** (`/admin/`): quem clicou (nome, botão, plano, de onde veio, aparelho, se já tinha vindo), visitas, planilha; cadastro de produtos com foto; planos, preços, horários, WhatsApp, endereço e foto de capa.
- **Dados**: cada clique guarda nome, botão, origem, aparelho e (nos planos) e-mail, nascimento, CPF, gênero e a mensagem, criptografados no banco; o painel mostra tudo e pode avisar por e-mail a cada clique. Cookies de visitante só depois de “Aceitar”.

## Publicar na Hostinger
1. hPanel → Bancos de dados MySQL → criar banco + usuário.
2. Publicar o ramo `deploy` (gerado pelo GitHub Actions a cada push no `main`) na pasta `public_html`.
3. Abrir `https://cavernaescalada.com.br/install.php` uma vez: dados do banco + usuário e senha do painel.
   A configuração fica em `../caverna-config.php` e as fotos em `../caverna-uploads/` (fora do `public_html`, não somem quando publica de novo).
4. Painel: `https://cavernaescalada.com.br/admin/`.

Requisitos: PHP 8.2+ com `pdo_mysql` e `gd`.

## Testar localmente
```
mysqld_safe & ; criar banco `caverna` e usuário
cp -r site /tmp/www/public_html   # a config é gravada na pasta acima de public_html
php -S 127.0.0.1:8090 -t /tmp/www/public_html testes/router.php
# abrir /install.php uma vez
BASE=http://127.0.0.1:8090 USU=... SENHA=... node testes/e2e.js
```
