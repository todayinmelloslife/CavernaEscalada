# Site da Caverna — contexto para o Claude Code

Site da Caverna Ginásio de Escalada (Curitiba) feito para a Duda. Tudo em português do Brasil; fale com ela de forma simples, sem jargão.
Leia o `README.md`. Código compacto, sem comentários desnecessários.

## Arquivos
- `site/` é o que vai para o `public_html` (PHP 8.2 + MySQL, Hostinger). O workflow publica `site/` no ramo `deploy`.
- `site/index.php` página pública (texto do site antigo — não mudar sem pedir). `site/api.php` cliques/visitas públicos + API do painel. `site/lib.php` banco, sessão, CSRF, limites, padrões (`PADRAO`: planos, horários, WhatsApp).
- `site/admin/index.php` + `assets/admin.js|css` painel. `site/install.php` instalador (grava `../caverna-config.php`).
- `testes/e2e.js` teste ponta a ponta (Playwright); `testes/router.php` emula o `.htaccess` no `php -S`.

## Regras decididas
- Visual: o mais parecido possível com os posts do Instagram (fundo preto, faixas vermelho/laranja inclinadas, pílulas com bolinha colorida, número grosso serifado, selo da logo girado). Cores: #f4f4ef #fb691e #7349f5 #6a1908 #6717a0 #fd44a6 #2fac66 #000.
- Botões gerais: só nome → “Oi, Caverna! Me chamo X, vim pelo site e quero conhecer a Caverna.”
- Planos: nome, nascimento, CPF (validado), gênero, com/sem equipamento → “quero fechar o plano …” com os dados.
- Painel guarda nome, botão, item, origem (utm/referrer, cookie `cv_src` de primeira visita), aparelho, navegador, visitante (`cv_id`), retorno. Nos planos, e-mail, nascimento, CPF, gênero e a mensagem completa ficam em `cliques.dados`, **criptografados** (sodium secretbox, chave derivada de `sal` da config — sem a config o banco não lê). Aviso opcional por e-mail (`ajustes.avisoEmail`) nunca leva CPF.
- Sem seção de atletas (pedido da Duda).

## Segurança
CSP sem inline (nada de `style=""` nem `<script>` inline), todo dado com `e()`/`esc()`, POST do painel com `X-CSRF` + origem, login com limite de tentativas e Argon2id, fotos reprocessadas pelo GD.

## Painel: contas
Igual à Central da loja: a conta criada no `install.php` é a **dona** (`admins.dono=1`). Outras pessoas usam “Criar conta” na tela de entrada → ficam `pendente=1` e só entram depois que a dona aprova em Conta → Equipe (aprovar / recusar / tirar acesso). Teste: `testes/equipe.js`.

## Publicação (Hostinger u437468182, cavernaescalada.com.br)
- Banco: `u437468182_caverna` (usuário igual), host `localhost`.
- Sem Git ligado no hPanel: publicar com zip da pasta `site/` → `hosting_files_generate-upload-url` (TUS) → `hosting_websites_deploy-static-site-archive`. Isso substitui o `public_html`; config e fotos ficam fora dele (`../caverna-config.php`, `../caverna-uploads/`).
- O ramo `deploy` (= `git subtree split --prefix site`) serve para ligar o deploy automático pelo Git no hPanel.
