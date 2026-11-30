# Aplicação — Sistema de Gestão de Festivais

PHP 7.4+ com MVC próprio, sem framework nem Composer: para pôr online, basta copiar a pasta. Bootstrap 5 (por CDN), PDO para MySQL/MariaDB e AJAX nos filtros. Interface em PT e EN.

## Arrancar em local

1. Criar a base de dados: ver `../bd/LEIAME.md`.
2. Copiar `app/config/config.exemplo.php` para `app/config/config.php` e preencher os dados de acesso à BD.
3. Arrancar o servidor:
   ```bash
   cd MODSI/festivais
   php -S localhost:8000
   ```
4. Abrir http://localhost:8000. As contas de demonstração (palavra-passe `Demo1234!`) estão em `../bd/LEIAME.md`.

Com XAMPP, copiem a pasta para `htdocs/` e abram http://localhost/festivais/. O URL base é detetado sozinho.

## Estrutura

```
index.php               entrada única: index.php?r=controlador/acao
app/
  config/               config.php (local, não vai para o Git) e config.exemplo.php
  core/                 App (router), Controller, Model, Database, Auth, Lang, Csrf,
                        Validacao, NegocioException, helpers.php
  controllers/          um por área: Festivais, Auth, Perfil, Participante,
                        Organizador, Staff, Admin
  models/               acesso à BD (só aqui há SQL)
  views/<area>/         HTML; views/layout/layout.php tem o menu por perfil
  lang/pt.php, en.php   todos os textos visíveis
assets/css, assets/js   app.css e app.js (AJAX)
```

## Regras para todo o grupo

| Regra | Como |
|---|---|
| Rotas | `index.php?r=organizador/festivais&id=3` → `OrganizadorController::festivais()`. Para gerar ligações, usar `url('organizador/festivais', ['id' => 3])` |
| Controlo de acesso (RNF02) | primeira linha de cada ação: `$u = $this->exigirPerfil('ORGANIZADOR');` |
| Formulários POST | incluir sempre `<?= csrf_campo() ?>` e testar com `if ($this->ePost())` |
| Mostrar dados | sempre com `e(...)`, para evitar XSS |
| SQL | só nos models e sempre com parâmetros `?`. As consultas prontas estão em `../bd/04_consultas.sql` |
| Transações | `$this->transacao(function ($pdo) { ... })` no model |
| Erros de negócio | `throw new NegocioException('LOTACAO_ESGOTADA')`; no controller, `flash('danger', $e->mensagem())` |
| Textos | nunca escritos diretamente na view: `t('chave')`, com a chave em `pt.php` **e** em `en.php` |
| Mensagens | `flash('success', t('...'))` e depois `redirecionar('rota')` (padrão POST → redirect → GET) |
| AJAX | `if ($this->eAjax()) { $this->parcial('view', $dados); return; }` ou `$this->json([...])` |

## Testes

O `../testes/testes_http.py` faz 157 verificações com pedidos reais à aplicação, cobrindo os 31 casos de uso e as regras RN01–RN14: páginas públicas e AJAX, idiomas, 404, CSRF (419), controlo de acesso (403), inscrição, pagamento recusado e aprovado, bilhete, cancelamento, gestão de festivais, palcos, artistas, programação e Staff, validação de bilhetes, administração de contas e de festivais, XSS e regeneração da sessão. As instruções estão no topo do ficheiro (para outra porta: `FESTIVAIS_URL=http://127.0.0.1:8001`). **Última execução (2026-11-23, PHP 8.3 + MySQL 8.0): 157/157 OK, sem avisos de PHP.**

## Estado

| Área | Casos de uso | Estado |
|---|---|---|
| Visitante | UC01–UC06 | feito: lista com pesquisa e filtros AJAX, paginação, detalhe, programação, artistas, registo |
| Utilizador autenticado | UC07–UC09 | feito: login, logout, perfil, idioma, palavra-passe |
| Participante | UC10–UC14 | feito: inscrição, pagamento simulado (com opção de simular recusa), bilhete com QR e código manual, impressão, cancelamento |
| Organizador | UC15–UC21 | feito: criar/editar festival, estados, palcos, artistas, programação, Staff, inscrições com indicadores e gráfico |
| Staff | UC22–UC26 | feito: festivais associados, leitura de QR pela câmara (só em localhost/HTTPS) ou código manual por AJAX, participantes, histórico |
| Administrador | UC27–UC31 | feito: dashboard com gráficos, contas (criar, editar, perfil, ativar), festivais (ativar/desativar) |

Bibliotecas por CDN, carregadas só nas páginas que as usam: Bootstrap 5.3, Bootstrap Icons, qrcodejs (gerar QR), html5-qrcode (ler QR) e Chart.js (gráficos).

### Código QR
O QR do bilhete contém um endereço: `…/index.php?r=staff/ler&c=<código>`, construído a partir do endereço onde o site está.
- **Leitor da aplicação** (página do Staff): extrai o código do endereço e verifica-o. Funciona já em localhost.
- **Câmara normal do telemóvel**: abre o endereço. Um Staff associado ao festival vai direto para a validação, com o bilhete já verificado; outros perfis veem uma explicação; quem não tem sessão vai para o login.
  Só funciona com o site online (o telemóvel não chega ao `localhost` do PC).

### Por testar à mão
- leitura de QR com a câmara (precisa de câmara e permissão do navegador);
- aspeto em telemóvel;
- impressão do bilhete.
