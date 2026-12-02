# Site da Caverna Ginásio de Escalada

Site de uma página no estilo do Instagram da Caverna, com painel do administrador.

- **Site** (`site/index.php`): o mesmo texto do site antigo, visual novo com a logo e as cores da marca.
- **Botões gerais**: pedem o nome e abrem o WhatsApp com “Oi, Caverna! Me chamo …, vim pelo site e quero conhecer a Caverna.”
- **Botões dos planos**: pedem nome, data de nascimento, CPF, gênero e (quando tem) com/sem equipamento, e mandam “quero fechar o plano …” com os dados.
- **Produtos**: “Quero esse” manda “tenho interesse no produto …”.
- **Painel** (`/admin/`): quem clicou (nome, botão, plano, de onde veio, aparelho, se já tinha vindo), visitas, planilha; cadastro de produtos com foto; planos, preços, horários, WhatsApp, endereço e foto de capa.
- **Dados**: cada clique guarda nome, botão, origem, aparelho e (nos planos) e-mail, nascimento, CPF, gênero e a mensagem, criptografados no banco; o painel mostra tudo e pode avisar por e-mail a cada clique. Cookies de visitante só depois de “Aceitar”.

## Publicar na Hostinger
Não tem instalação nem banco para configurar. Basta colocar o conteúdo da pasta `site/` (ou o ramo `deploy`) no `public_html`.
Os dados (cliques, produtos, ajustes) ficam num arquivo SQLite criado sozinho em `../caverna-dados/` (fora do `public_html`; se não der para gravar lá, usa `site/dados/`, bloqueado pelo `.htaccess`). As fotos ficam em `caverna-dados/fotos/`.
Painel: link **Administrador** no topo do site → `/admin/`. Login fixo: usuário `caverna` (a senha a Duda tem; no código fica só o hash em `lib.php`).

Requisitos: PHP 8.1+ com `pdo_sqlite`, `gd` e `openssl`.

## Testar localmente
```
mkdir -p /tmp/www && cp -r site /tmp/www/public_html
php -S 127.0.0.1:8090 -t /tmp/www/public_html testes/router.php
BASE=http://127.0.0.1:8090 node testes/e2e.js
```
