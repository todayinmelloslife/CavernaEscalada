# Site da Caverna — contexto para o Claude Code

Site da Caverna Ginásio de Escalada (Curitiba) feito para a Duda. Tudo em português do Brasil; fale com ela de forma simples, sem jargão.
Leia o `README.md`. Código compacto, sem comentários desnecessários.

## Arquivos
- `site/` é o que vai para o `public_html` (PHP + SQLite, Hostinger). O ramo `deploy` tem só a pasta `site/`.
- `site/index.php` página pública (texto do site antigo — não mudar sem pedir). `site/api.php` cliques/visitas públicos + API do painel. `site/lib.php` banco, sessão, CSRF, limites, padrões (`PADRAO`: planos, horários, WhatsApp).
- `site/admin/index.php` + `assets/admin.js|css` painel.
- `testes/e2e.js` teste ponta a ponta (Playwright); `testes/router.php` emula o `.htaccess` no `php -S`.

## Regras decididas
- Visual: o mais parecido possível com os posts do Instagram (fundo preto, faixas vermelho/laranja inclinadas, pílulas com bolinha colorida, número grosso serifado, selo da logo girado). Cores: #f4f4ef #fb691e #7349f5 #6a1908 #6717a0 #fd44a6 #2fac66 #000.
- Botões gerais: só nome → “Oi, Caverna! Me chamo X, vim pelo site e quero conhecer a Caverna.”
- Planos: nome, nascimento, CPF (validado), gênero, com/sem equipamento → “quero fechar o plano …” com os dados.
- Painel guarda nome, botão, item, origem (utm/referrer, cookie `cv_src` de primeira visita), aparelho, navegador, visitante (`cv_id`), retorno. Nos planos, e-mail, nascimento, CPF, gênero e a mensagem completa ficam em `cliques.dados`, **criptografados** (OpenSSL AES-256-GCM — a Hostinger não tem sodium; chave derivada de `caverna-dados/sal.php`). Aviso opcional por e-mail (`ajustes.avisoEmail`) nunca leva CPF.
- Sem seção de atletas (pedido da Duda).

## Segurança
CSP sem inline (nada de `style=""` nem `<script>` inline), todo dado com `e()`/`esc()`, POST do painel com `X-CSRF` + origem, login com limite de tentativas, fotos reprocessadas pelo GD.

## Painel e dados
- Login fixo, sem cadastro: `USUARIO`/`SENHA_HASH` em `lib.php` (pedido da Duda: simples). Link "Administrador" no menu.
- Sem instalação: SQLite em `../caverna-dados/caverna.sqlite` (cria as tabelas sozinho via `SCHEMA` + `PRAGMA user_version`); chave de criptografia em `caverna-dados/sal.php`; fotos em `caverna-dados/fotos/`.
- **Git do hPanel puxa o ramo `claude/focused-rubin-hbmg6t` (deploy automático a cada push).** O `main` também funciona na raiz graças ao `.htaccess` da raiz (manda tudo para `site/`, bloqueia testes/docs/dados). Ao publicar, atualize `main`, `deploy` e `claude/focused-rubin-hbmg6t`.
- Publicação: zip da pasta `site/` → `hosting_files_generate-upload-url` (TUS) → `hosting_websites_deploy-static-site-archive` (conta u437468182, cavernaescalada.com.br). O ramo `deploy` = `git subtree split --prefix site`.

## Agentes de IA
- JSON-LD em `lib.php` (`schema()`): Organization, LocalBusiness/ExerciseGym, WebSite, WebPage, FAQPage, OfferCatalog com os planos; `sameAs` = Instagram + Wellhub (`mesmo_que()`).
- Páginas `sobre/`, `contato/`, `termos/` (usam `pagina.php`). Telefone com `tel:`.
- `index.php` responde Markdown quando `Accept: text/markdown` (`md_site()`); `/llms.txt` → `llms.php`.
- WebMCP em `assets/site.js` (`navigator.modelContext.registerTool`) + `toolname` no formulário. Servidor MCP só leitura em `/mcp` (`mcp.php`, JSON-RPC Streamable HTTP) e cartão em `.well-known/mcp/server-card.json`.
- `robots.txt` com `Content-Signal: search=yes, ai-input=yes, ai-train=no`; `sitemap.xml` com `lastmod` (atualizar a data quando mudar conteúdo).
