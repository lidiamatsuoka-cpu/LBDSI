# PLANO.md — Primeiro Passo (MVP)

Plano de construção do MVP descrito em `PRODUCT.md.txt`.

> **Etapa atual: planejamento.** Nenhuma funcionalidade deve ser implementada antes da revisão deste plano. As tarefas serão feitas uma por vez, na ordem abaixo, e só serão marcadas como concluídas depois da verificação indicada.

---

## 1. Resultado esperado

Ao final, a aplicação deve entregar as cinco funcionalidades essenciais:

1. **F1** — login e logout de pai/terapeuta;
2. **F2** — criar, editar e excluir atividades com micro-passos;
3. **F3** — modo criança restrito, sem controles de edição;
4. **F4** — botão "Começar" com timer em texto, sem áudio;
5. **F5** — conclusão e progresso "X de Y", persistidos no MySQL.

Ficam **fora** desta entrega: PIN, histórico por dia, recuperação de senha, permissões diferentes para pai/terapeuta, convite de terapeuta pela interface, reset diário automático, notificações, offline, temas e compartilhamento de rotina entre contas.

---

## 2. Estrutura de arquivos proposta

Estrutura simples, sem framework, sem Composer, sem roteador e sem build. Cada arquivo tem uma responsabilidade fácil de explicar.

```text
controle/
├── index.php                  # redireciona para login ou painel
├── login.php                  # tela de login (exibe formulário)
├── painel.php                 # lista de atividades do adulto
├── atividade_form.php         # criar/editar atividade + micro-passos
├── modo_crianca.php           # visualização restrita + timer
│
├── acoes/                     # só processam POST e redirecionam
│   ├── login.php
│   ├── logout.php
│   ├── atividade_salvar.php
│   ├── atividade_excluir.php
│   └── atividade_concluir.php
│
├── includes/
│   ├── config.example.php     # modelo versionado, sem segredos
│   ├── config.php             # credenciais locais; NÃO versionado
│   ├── iniciar.php            # require comum + session_start()
│   ├── conexao.php            # função conexao(): PDO
│   ├── auth.php               # login, logout, exigir_login()
│   ├── csrf.php               # token e validação CSRF
│   ├── funcoes.php            # e(), redirecionar(), mensagens flash
│   ├── header.php             # início do HTML e navegação
│   └── footer.php             # fim do HTML e scripts
│
├── assets/
│   ├── css/
│   │   └── estilo.css
│   └── js/
│       ├── atividade_form.js  # adicionar/remover linhas de micro-passo
│       └── timer.js           # contagem regressiva em texto
│
├── sql/
│   └── schema.sql             # banco completo para importar no phpMyAdmin
│
├── scripts/
│   └── criar_usuario.php      # CLI para criar pai/terapeuta com hash
│
├── .gitignore
├── AGENTS.md
├── PLANO.md
├── PRODUCT.md.txt
└── README.md
```

### Por que assim?

- **Páginas na raiz:** o iniciante abre `painel.php`, `atividade_form.php` etc. e entende o fluxo sem decorar rotas.
- **`acoes/`:** toda alteração de dados fica em um arquivo pequeno que só aceita POST, valida CSRF, grava e redireciona. Isso evita lógica de escrita misturada com HTML.
- **`includes/`:** configuração, banco, sessão e layout ficam em um só lugar. Toda página começa com um único `require` de `iniciar.php`.
- **`assets/`:** CSS e JS puros, sem CDN e sem etapa de compilação.
- **`sql/` e `scripts/`:** instalação e criação de usuários são reproduzíveis, sem depender de cliques manuais no phpMyAdmin.

---

## 3. Decisões assumidas para destravar o MVP

Estas decisões resolvem pontos em aberto da especificação. Podem ser alteradas, mas devem ser registradas antes de mudar o código.

| Tema | Decisão inicial |
|---|---|
| Progresso "do dia" | Como o reset diário está fora do MVP, `concluida` vale até o adulto desmarcar. A tela mostra "X de Y concluídas", sem filtro por data. |
| Ícone | Lista fixa de emojis (ex.: 📚 🦷 🚿 🍽️ 🎒 🧩 🛏️). Sem upload de imagem. |
| Ordem | Campo numérico `ordem`; empate desempata por `id`. Sem drag-and-drop. |
| Timer | Roda no navegador com `Date.now()` + horário final. Recarregar a página reinicia a atividade no primeiro passo (limitação documentada). A conclusão é persistida no banco. |
| Estado do passo | Não é gravado no banco no MVP. Apenas a conclusão da atividade é compartilhada entre dispositivos. |
| Modo criança | Uma visualização da mesma conta, aberta por link. Sem PIN e sem botões de edição. |
| Isolamento | Toda consulta e toda ação usam `usuario_id` da sessão, inclusive ao receber um `id` pela URL. |
| Terapeuta | Criado pelo script CLI; `papel` não muda permissões no MVP. |
| Áudio | Proibido em todas as telas, inclusive no timer. |

---

## 4. Modelo de dados mínimo

O `sql/schema.sql` da tarefa T0.2 deve criar estas três tabelas (InnoDB, `utf8mb4`):

```text
usuarios
  id            INT PRIMARY KEY AUTO_INCREMENT
  nome          VARCHAR(120) NOT NULL
  email         VARCHAR(190) NOT NULL UNIQUE
  senha_hash    VARCHAR(255) NOT NULL
  papel         ENUM('pai','terapeuta') NOT NULL DEFAULT 'pai'
  criado_em     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP

atividades
  id            INT PRIMARY KEY AUTO_INCREMENT
  usuario_id    INT NOT NULL  -> usuarios(id) ON DELETE CASCADE
  titulo        VARCHAR(150) NOT NULL
  icone         VARCHAR(16) NOT NULL
  ordem         INT NOT NULL DEFAULT 0
  concluida     TINYINT(1) NOT NULL DEFAULT 0
  criado_em     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP

micro_passos
  id                INT PRIMARY KEY AUTO_INCREMENT
  atividade_id      INT NOT NULL -> atividades(id) ON DELETE CASCADE
  ordem             INT NOT NULL DEFAULT 0
  texto             VARCHAR(255) NOT NULL
  duracao_segundos  INT NOT NULL
```

Regras: duração entre 1 e 3600 segundos; toda atividade tem pelo menos um micro-passo; a exclusão em cascata remove os passos.

---

## 5. Tarefas pequenas e verificáveis

### Fase 0 — Preparação do projeto

- [x] **T0.1 — Limpar credenciais do Git e criar `.gitignore`**
  - Fazer: trocar a URL do remote por uma sem token, revogar o token exposto no GitHub e ignorar `includes/config.php` e arquivos de log.
  - Verificar: `git remote get-url origin` não contém `ghp_` nem credencial embutida; `git check-ignore includes/config.php` responde com o caminho; `git status` limpo.

- [ ] **T0.2 — Criar o banco em `sql/schema.sql`**
  - Fazer: criar o banco `controle` (`CREATE DATABASE IF NOT EXISTS` + `USE`) e as tabelas da seção 4, com chaves estrangeiras, índices em `usuario_id` e `atividade_id`, e `ON DELETE CASCADE`. Para permitir reinstalação previsível, o script pode recriar as tabelas de desenvolvimento.
  - Verificar: importar no phpMyAdmin; `SHOW TABLES` mostra as 3 tabelas. Inserir uma atividade e dois passos de teste; excluir a atividade e confirmar que os passos sumiram.

- [ ] **T0.3 — Configuração e conexão PDO**
  - Fazer: criar `includes/config.example.php`, copiar para `includes/config.php` e implementar `conexao()` com `ERRMODE_EXCEPTION` e `charset=utf8mb4`.
  - Verificar: todos os arquivos passam no lint; um script temporário de CLI executa `SELECT 1` sem erro; apagar o script temporário.

- [ ] **T0.4 — Script de criação de usuários**
  - Fazer: `scripts/criar_usuario.php` pede nome, e-mail, senha e papel, valida os dados e grava com `password_hash(..., PASSWORD_DEFAULT)`.
  - Verificar: criar um usuário `pai` e um `terapeuta`; no banco, `senha_hash` começa com `$2y$` ou `$argon2` e não contém a senha digitada; e-mails duplicados são recusados com mensagem clara.

- [ ] **T0.5 — Layout base**
  - Fazer: `includes/iniciar.php`, `header.php`, `footer.php` e `assets/css/estilo.css` com estrutura mínima, navegação, área de mensagens e fonte legível.
  - Verificar: uma página temporária abre sem warnings e sem erros no console; não existe tag `<audio>`; apagar a página temporária.

---

### Fase 1 — F1: autenticação

- [ ] **T1.1 — Sessão e funções de autenticação**
  - Fazer: em `includes/auth.php`, implementar `usuario_logado()`, `exigir_login()`, `entrar()` e `sair()`; configurar cookie de sessão com `HttpOnly` e `SameSite=Lax`.
  - Verificar: sem sessão, uma página protegida redireciona para `login.php`; depois de definir `usuario_id` manualmente em teste local, `usuario_logado()` retorna os dados corretos.

- [ ] **T1.2 — CSRF e funções auxiliares**
  - Fazer: `csrf_token()` com `random_bytes`, `validar_csrf()` com `hash_equals`, `e()` com `htmlspecialchars`, `redirecionar()` e mensagens flash.
  - Verificar: `e('<script>alert(1)</script>')` exibe o texto escapado; POST sem token é recusado; após um redirect, a mensagem flash aparece uma única vez.

- [ ] **T1.3 — Tela de login**
  - Fazer: `login.php` com campos de e-mail e senha, token CSRF e mensagem de erro genérica ("E-mail ou senha inválidos").
  - Verificar: a página abre; o formulário contém o token; nenhuma senha aparece no HTML; erro não revela se o e-mail existe.

- [ ] **T1.4 — Processar login**
  - Fazer: `acoes/login.php` só aceita POST, valida CSRF, busca o usuário por e-mail, usa `password_verify`, chama `session_regenerate_id(true)` e grava `usuario_id` na sessão.
  - Verificar: credenciais corretas levam ao `painel.php`; credenciais erradas voltam ao login com mensagem genérica e sem sessão criada.

- [ ] **T1.5 — Logout**
  - Fazer: `acoes/logout.php` só aceita POST com CSRF, limpa a sessão e destrói o cookie; botão de sair no header.
  - Verificar: após sair, `painel.php` redireciona para o login; o botão "voltar" do navegador não restaura a sessão.

- [ ] **T1.6 — Proteger páginas e redirecionar a raiz**
  - Fazer: `painel.php` começa com `exigir_login()`; `index.php` redireciona para `login.php` ou `painel.php` conforme a sessão.
  - Verificar: abrir `painel.php` e `atividade_form.php` sem sessão sempre cai no login; logado, `index.php` vai ao painel.

- [ ] **T1.7 — Rodar o checklist F1**
  - Verificar: todos os itens de F1 em `PRODUCT.md.txt` marcados; conferir no banco que a senha é hash.

---

### Fase 2 — F2: atividades e micro-passos

- [ ] **T2.1 — Listar atividades do usuário**
  - Fazer: `painel.php` mostra ícone, título, quantidade de passos e status; lista ordenada por `ordem, id`; estado vazio com link para criar. O "X de Y" fica para a F5.
  - Verificar: dois usuários de teste veem apenas as próprias atividades; a ordem exibida corresponde ao banco.

- [ ] **T2.2 — Formulário de criação**
  - Fazer: `atividade_form.php` em modo criação com título, select de ícones permitidos e uma linha inicial de micro-passo (texto + duração em segundos).
  - Verificar: a página abre sem erros; existe pelo menos uma linha; os campos têm `label`; nenhum botão de edição aparece para quem não é dono.

- [ ] **T2.3 — Adicionar e remover micro-passos no navegador**
  - Fazer: `atividade_form.js` adiciona e remove linhas e renumera os campos; usar `addEventListener`, sem `onclick` inline.
  - Verificar: adicionar 3 linhas, remover a do meio e enviar; o console fica limpo; o HTML não contém handlers inline.

- [ ] **T2.4 — Salvar atividade e micro-passos**
  - Fazer: `acoes/atividade_salvar.php` valida título, ícone permitido, pelo menos 1 passo, texto não vazio e duração entre 1 e 3600; grava atividade e passos em uma transação; aplica PRG + flash.
  - Verificar: sem título, sem passo, passo vazio e duração 0 mostram erro claro e preservam os dados; um envio válido cria as linhas corretas; um erro no meio não deixa atividade sem passos.

- [ ] **T2.5 — Editar atividade**
  - Fazer: modo edição no `atividade_form.php`, carregando a atividade por `id` **e** `usuario_id`; ao salvar, atualizar a atividade e substituir os passos em transação.
  - Verificar: a edição persiste após recarregar; abrir `atividade_form.php?id=<id de outro usuário>` não mostra nem altera dados; tentativa forçada de POST também é bloqueada.

- [ ] **T2.6 — Excluir atividade**
  - Fazer: `acoes/atividade_excluir.php` só aceita POST, valida CSRF e confirma que a atividade pertence ao usuário logado.
  - Verificar: a atividade some da lista e os micro-passos são removidos; acessar a ação por GET não exclui nada; o `id` de outro usuário é recusado.

- [ ] **T2.7 — Ordenar atividades**
  - Fazer: campo numérico `ordem` no formulário; lista ordenada por `ordem, id`; valor inválido usa 0.
  - Verificar: mudar a ordem de duas atividades muda a posição na lista; empates mantêm ordem estável por `id`.

- [ ] **T2.8 — Rodar o checklist F2**
  - Verificar: todos os itens de F2 em `PRODUCT.md.txt` marcados, incluindo o isolamento entre pai e terapeuta.

---

### Fase 3 — F3: modo criança

- [ ] **T3.1 — Abrir e sair do modo criança**
  - Fazer: link "Modo criança" no painel; `modo_crianca.php` exige login e não exibe criar, editar ou excluir; link explícito "Sair do modo criança" volta ao painel.
  - Verificar: a tela não contém botões de edição; o link de saída retorna ao painel; a sessão continua a mesma.

- [ ] **T3.2 — Próxima atividade e progresso**
  - Fazer: buscar a próxima atividade pendente (`concluida = 0`, ordenada por `ordem, id`) e exibir "X de Y concluídas"; se não houver pendente, mostrar "Tudo concluído".
  - Verificar: testar com 0, 1 e 3 atividades; os números conferem; sem atividades, aparece o estado final sem erro.

- [ ] **T3.3 — Exibir apenas o primeiro passo em destaque**
  - Fazer: mostrar título, ícone e primeiro micro-passo em destaque; incluir todos os passos em um `<script type="application/json">` para o timer, com texto escapado.
  - Verificar: o JSON é válido; somente o primeiro passo fica visível; um título com `<script>` aparece como texto e não executa.

- [ ] **T3.4 — Revisar áudio e toque**
  - Fazer: garantir que não há áudio em nenhuma tela e ajustar botões/áreas de toque para pelo menos 44px.
  - Verificar: busca por `audio`, `Audio(` e `speech` não encontra uso; teste visual em largura de tablet (768px); checklist F3 marcado.

---

### Fase 4 — F4: Começar + timer

- [ ] **T4.1 — Contagem regressiva em texto**
  - Fazer: `timer.js` com botão "Começar", exibição `MM:SS` e cálculo por `Date.now()` + horário final; sem som.
  - Verificar: uma atividade de 5 segundos chega a `00:00`; o botão fica desabilitado durante a contagem; nenhum áudio é reproduzido.

- [ ] **T4.2 — Avançar pelos micro-passos**
  - Fazer: ao zerar, revelar o próximo passo da lista e reiniciar a contagem; no último passo, enviar POST para `acoes/atividade_concluir.php`.
  - Verificar: atividade de 3 passos avança 1 → 2 → 3 e conclui; atividade de 1 passo conclui direto; o passo anterior deixa de ficar em destaque.

- [ ] **T4.3 — Concluir atividade no servidor**
  - Fazer: `acoes/atividade_concluir.php` só aceita POST, valida CSRF, confere `usuario_id` e grava `concluida = 1`; redireciona para o modo criança.
  - Verificar: após o último passo, o banco mostra `concluida = 1`; recarregar exibe a próxima pendente; o `id` de outro usuário é recusado.

- [ ] **T4.4 — Tratar casos-limite do timer**
  - Fazer: impedir início duplo, nunca exibir tempo negativo e documentar que recarregar reinicia a atividade no primeiro passo; aba em segundo plano pode atrasar.
  - Verificar: clicar duas vezes em "Começar" não cria duas contagens; trocar de aba e voltar não mostra número negativo; o comportamento do refresh está descrito no README.

- [ ] **T4.5 — Rodar o checklist F4**
  - Verificar: todos os itens de F4 em `PRODUCT.md.txt` marcados, testando com atividades de 5 e 30 segundos.

---

### Fase 5 — F5: conclusão e progresso

- [ ] **T5.1 — Marcar e desmarcar manualmente**
  - Fazer: ação no painel para alternar `concluida` via POST, CSRF e verificação de dono.
  - Verificar: marcar e desmarcar atualiza o banco e persiste após recarregar; outro usuário não consegue alterar.

- [ ] **T5.2 — Mostrar "X de Y" em todas as telas**
  - Fazer: calcular o progresso no painel e no modo criança; atualizar após conclusão manual ou automática.
  - Verificar: concluir uma atividade aumenta X; desmarcar diminui; o total Y não muda ao concluir.

- [ ] **T5.3 — Testar persistência e sincronização**
  - Fazer: testar recarregamento e dois navegadores com a mesma conta.
  - Verificar: o estado é o mesmo no painel e no modo criança; após recarregar, permanece; concluir em um navegador reflete no outro ao atualizar.

- [ ] **T5.4 — Rodar o checklist F5**
  - Verificar: todos os itens de F5 em `PRODUCT.md.txt` marcados.

---

### Fase 6 — Fechamento

- [ ] **T6.1 — Escrever o README**
  - Fazer: explicar instalação (XAMPP, copiar `config.example.php`, importar `schema.sql`, criar usuários), como abrir o sistema e as limitações conhecidas.
  - Verificar: uma pessoa consegue seguir o README do zero, sem pedir ajuda, em um ambiente XAMPP limpo.

- [ ] **T6.2 — Rodar o lint em todos os arquivos PHP**
  - Verificar: o comando de lint de `AGENTS.md` termina sem nenhum `Parse error` ou `syntax error`.

- [ ] **T6.3 — Rodada final de aceitação**
  - Verificar: todos os checkboxes de F1–F5 em `PRODUCT.md.txt` marcados; testar também sem sessão, com outro usuário, sem CSRF e com texto malicioso.

- [ ] **T6.4 — Revisão final de segredos e Git**
  - Verificar: `includes/config.php` não está versionado; nenhum token/senha aparece em `git diff` ou no remote; `git status` limpo; commits pequenos e descritivos.

- [ ] **T6.5 — Teste de instalação limpa**
  - Verificar: apagar o banco de desenvolvimento, importar o schema novamente, criar os usuários, entrar e concluir uma atividade de ponta a ponta.

---

## 6. Definição de pronto

Uma tarefa só pode ser marcada com `[x]` quando:

1. o código foi escrito e passa no lint;
2. a verificação descrita na própria tarefa foi executada;
3. nenhum item de escopo futuro foi adicionado;
4. nenhum segredo foi commitado;
5. o checklist da fase correspondente continua passando.

O MVP só termina quando **todas as tarefas deste plano** e **todos os critérios de aceitação de `PRODUCT.md.txt`** estiverem verificados.
