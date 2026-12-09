# NAVEGACAO.md — Telas e fluxo de navegação

Documento de planejamento do MVP **Primeiro Passo**. Ele descreve as telas, os caminhos de navegação, os campos, as mensagens e os estados de interface previstos em `PRODUCT.md` e `PLANO.md`.

> **Escopo:** este arquivo não implementa funcionalidades. Ele serve de contrato para a construção das telas na ordem F1 → F2 → F3 → F4 → F5.

---

## 1. Princípios de navegação

- O MVP tem **quatro telas visíveis** e **um redirecionador**:
  - `login.php` — entrar;
  - `painel.php` — visão do adulto;
  - `atividade_form.php` — criar ou editar atividade;
  - `modo_crianca.php` — executar a próxima atividade;
  - `index.php` — apenas decide para onde redirecionar.
- Toda escrita acontece em `acoes/`, sempre por **POST**, com **CSRF**, e termina em **redirect (PRG)**.
- O adulto resolve tudo pelo painel. A criança só vê o modo criança, sem criar, editar ou excluir.
- Nenhuma tela emite áudio. O timer é sempre texto.
- A navegação é síncrona, renderizada no servidor. Não há spinner, skeleton ou requisição assíncrona para montar as telas.
- Não existem PIN, histórico, relatório, recuperação de senha, reset diário, notificações, offline ou compartilhamento de rotina nesta versão.
- Mensagens de erro são genéricas quando envolvem segurança, mas claras quando envolvem um campo do formulário.

---

## 2. Mapa de telas e ações

### 2.1 Telas

| Tela | Arquivo | Método principal | Proteção | Objetivo |
|---|---|---|---|---|
| Login | `login.php` | GET (formulário) | Pública; se já houver sessão, redireciona ao painel | Autenticar pai ou terapeuta |
| Painel | `painel.php` | GET | `exigir_login()` | Listar atividades, mostrar progresso e abrir as demais telas |
| Formulário de atividade | `atividade_form.php` | GET | `exigir_login()`; no modo edição, confirmar `id` + `usuario_id` | Criar ou editar atividade e micro-passos |
| Modo criança | `modo_crianca.php` | GET | `exigir_login()` | Mostrar a próxima atividade pendente e executar o timer |
| Raiz | `index.php` | GET | Pública | Redirecionar para `login.php` ou `painel.php` |

### 2.2 Ações (não renderizam HTML)

| Ação | Arquivo | Campos recebidos | Efeito | Destino em caso de sucesso |
|---|---|---|---|---|
| Entrar | `acoes/login.php` | `email`, `senha`, `csrf_token` | Valida credenciais e regenera a sessão | `painel.php` |
| Sair | `acoes/logout.php` | `csrf_token` | Encerra a sessão e o cookie | `login.php` |
| Salvar atividade | `acoes/atividade_salvar.php` | `id` (opcional), `titulo`, `icone`, `ordem`, `passos[][texto]`, `passos[][duracao_segundos]`, `csrf_token` | Cria ou atualiza atividade e micro-passos em transação | `painel.php` |
| Excluir atividade | `acoes/atividade_excluir.php` | `atividade_id`, `csrf_token` | Exclui a atividade do usuário; o cascade remove os passos | `painel.php` |
| Concluir/reabrir | `acoes/atividade_concluir.php` | `atividade_id`, `concluida` (`1` ou `0`), `voltar` (`painel` ou `modo_crianca`), `csrf_token` | Marca ou desmarca a atividade | `painel.php` ou `modo_crianca.php` |

Regras das ações:

- Requisição GET em qualquer arquivo de `acoes/` recebe **405 Method Not Allowed**, sem alterar dados.
- `voltar` é validado contra uma lista fixa (`painel`, `modo_crianca`); qualquer outro valor cai em `painel.php`.
- `atividade_id` e `id` são convertidos para inteiro e sempre conferidos junto com o `usuario_id` da sessão.
- CSRF inválido nunca altera dados: redireciona ao login se não houver sessão, ou ao painel com mensagem genérica se houver.

---

## 3. Fluxo principal

### 3.1 Entrada no sistema

```text
Visitante
  └─ index.php
       ├─ sem sessão ──> login.php ──POST──> acoes/login.php
       │                    ^                    │
       │                    └──── erro ──────────┤
       │                                         │ sucesso
       └─ com sessão ─────────────────────────> painel.php
```

### 3.2 Fluxo do adulto

```text
painel.php
  ├─ "Modo criança" ────────> modo_crianca.php
  │                              └─ timer ──POST──> acoes/atividade_concluir.php
  │                                                    └─> modo_crianca.php
  ├─ "Nova atividade" ──────> atividade_form.php
  │                              └─ POST ──> acoes/atividade_salvar.php ──> painel.php
  ├─ "Editar" ──────────────> atividade_form.php?id=N
  │                              └─ POST ──> acoes/atividade_salvar.php ──> painel.php
  ├─ "Excluir" ─────────────> confirmação no próprio painel
  │                              └─ POST ──> acoes/atividade_excluir.php ──> painel.php
  ├─ "Marcar como concluída"
  │  ou "Reabrir" ──────────> POST ──> acoes/atividade_concluir.php ──> painel.php
  └─ "Sair" ────────────────> POST ──> acoes/logout.php ──> login.php
```

### 3.3 Fluxo da criança

```text
modo_crianca.php
  ├─ nenhuma atividade cadastrada ──> estado "Nenhuma atividade cadastrada"
  ├─ todas concluídas ──────────────> estado "Tudo concluído"
  └─ atividade pendente
       └─ passo 1 ── "Começar" ──> timer
            └─ fim do passo ──> passo 2 (inicia automaticamente)
                 └─ ... ──> último passo
                      └─ POST ──> acoes/atividade_concluir.php
                           └─> modo_crianca.php
                                ├─ próxima pendente
                                ├─ "Tudo concluído"
                                └─ erro: permanece na atividade com mensagem
```

O passo 1 sempre depende de um toque explícito em **Começar**. Os passos seguintes começam automaticamente, sem áudio, porque o objetivo do produto é destravar o início da atividade.

### 3.4 Regras de redirecionamento

| Situação | Destino |
|---|---|
| Página interna sem sessão | `login.php` |
| `login.php` com sessão ativa | `painel.php` |
| Login correto | `painel.php` |
| Login incorreto | `login.php`, com erro genérico e e-mail preservado |
| Logout | `login.php` |
| Atividade salva | `painel.php`, com sucesso |
| Erro de validação ao salvar | `atividade_form.php` (ou `atividade_form.php?id=N`), com dados preservados |
| Atividade excluída | `painel.php`, com sucesso |
| Conclusão pelo painel | `painel.php`, com sucesso |
| Conclusão pelo modo criança | `modo_crianca.php`, com sucesso |
| `id` inexistente ou de outro usuário no formulário | Tela "Atividade não encontrada" com link para o painel |
| CSRF inválido | `login.php` ou `painel.php`, com mensagem genérica |
| GET em ação de escrita | 405, sem alteração |

---

## 4. Telas

### 4.1 `login.php` — Entrar

**Objetivo:** autenticar pai ou terapeuta com e-mail e senha.

**Campos**

| Campo | Tipo | Regras |
|---|---|---|
| E-mail | `email` | Obrigatório, `autocomplete="username"`, no máximo 190 caracteres |
| Senha | `password` | Obrigatório, `autocomplete="current-password"` |
| Token CSRF | `hidden` | Gerado por `csrf_token()` |

**Botões e ações**

| Elemento | Tipo | Ação |
|---|---|---|
| Entrar | `submit` primário | Envia POST para `acoes/login.php` |

Não há "criar conta", "esqueci minha senha" nem login social. O terapeuta é criado por script/CLI.

**Mensagens**

| Situação | Mensagem |
|---|---|
| Campos vazios | "Informe seu e-mail e sua senha." |
| Credenciais inválidas | "E-mail ou senha inválidos." |
| CSRF inválido/expirado | "Sua sessão expirou. Recarregue a página e tente novamente." |
| Erro interno | "Não foi possível entrar agora. Tente novamente." |

A mensagem de credenciais inválidas é sempre a mesma, independentemente de o e-mail existir. A senha nunca é preservada nem exibida.

**Estados**

| Estado | Comportamento |
|---|---|
| Carregamento | Não se aplica. A página é renderizada no servidor; o navegador mostra seu indicador padrão durante o POST |
| Inicial/vazio | Formulário limpo, com foco visual no primeiro campo |
| Sucesso | Redireciona ao painel; não é necessário mostrar mensagem de boas-vindas |
| Erro | Mensagem acima do formulário; e-mail preservado; senha em branco |
| Já autenticado | Redireciona ao painel sem mostrar o formulário |

**Layout**

- Cartão central de até 420 px, com marca, frase curta e formulário.
- No celular, ocupa a largura disponível com margem de 16 px; no computador, fica centralizado.
- Botão "Entrar" com largura total e altura mínima de 44 px.
- Sem imagens, sem áudio, sem animação de entrada.

---

### 4.2 `painel.php` — Painel do adulto

**Objetivo:** mostrar o progresso, listar as atividades e oferecer as ações do adulto.

**Campos**

Não há campos de texto visíveis. Cada formulário embutido carrega `hidden` com `atividade_id` e `csrf_token`.

**Conteúdo da tela**

- Saudação curta com o nome do usuário logado.
- Progresso: "X de Y concluídas" e barra de progresso quando `Y > 0`.
- Ação principal: **Modo criança**, com destaque.
- Ação secundária: **Nova atividade**.
- Lista ordenada por `ordem, id`.
- Cada item mostra: ícone, título, quantidade de micro-passos e status ("Pendente" ou "Concluída").
- No cabeçalho: marca, nome/papel do usuário e **Sair**.

**Botões e ações**

| Elemento | Tipo | Ação |
|---|---|---|
| Modo criança | Link/botão primário | Abre `modo_crianca.php` |
| Nova atividade | Link/botão secundário | Abre `atividade_form.php` |
| Editar | Link secundário por atividade | Abre `atividade_form.php?id=N` |
| Excluir | Botão de perigo por atividade | Abre a confirmação inline no próprio painel |
| Confirmar exclusão | `submit` de perigo dentro da confirmação | POST para `acoes/atividade_excluir.php` |
| Cancelar exclusão | Link/botão secundário | Fecha a confirmação e volta à lista |
| Marcar como concluída | `submit` por atividade | POST para `acoes/atividade_concluir.php` com `concluida=1` e `voltar=painel` |
| Reabrir | `submit` por atividade | POST para `acoes/atividade_concluir.php` com `concluida=0` e `voltar=painel` |
| Sair | `submit` no cabeçalho | POST para `acoes/logout.php` |

A confirmação de exclusão é uma seção inline dentro do cartão da atividade, não um `confirm()` do navegador. Ela mostra o título da atividade, avisa que os micro-passos também serão removidos e informa que a ação não pode ser desfeita.

**Mensagens**

| Situação | Mensagem |
|---|---|
| Atividade criada | "Atividade criada." |
| Atividade atualizada | "Atividade atualizada." |
| Atividade excluída | "Atividade excluída." |
| Atividade concluída | "Atividade marcada como concluída." |
| Atividade reaberta | "Atividade reaberta." |
| Nenhuma atividade | "Nenhuma atividade cadastrada. Crie a primeira atividade para começar." |
| Todas concluídas | "Tudo concluído. Você pode reabrir uma atividade quando precisar." |
| Atividade não encontrada | "Atividade não encontrada." |
| Erro ao carregar | "Não foi possível carregar suas atividades. Recarregue a página e tente novamente." |
| Erro ao excluir/concluir | "Não foi possível concluir a ação. Tente novamente." |
| CSRF inválido | "Sua sessão expirou. Recarregue a página e tente novamente." |

**Estados**

| Estado | Comportamento |
|---|---|
| Carregamento | Não se aplica. A lista chega pronta na renderização do servidor |
| Vazio | Cartão explicativo com o texto de lista vazia e botão "Criar primeira atividade"; a barra de progresso não aparece |
| Com atividades | Lista de cartões; progresso "X de Y"; ações por item |
| Todas concluídas | Progresso "Y de Y"; mensagem "Tudo concluído"; cartões continuam visíveis com a ação "Reabrir" |
| Confirmação de exclusão | Um único cartão entra em estado de confirmação, com fundo de alerta e foco na ação "Cancelar" |
| Sucesso | Mensagem flash no topo, exibida uma vez após o redirect |
| Erro de carregamento | Mensagem amigável no lugar da lista, com link "Recarregar página" |
| Muitas atividades | Todas são listadas na mesma página; não há paginação no MVP |

**Layout**

- Cabeçalho com marca à esquerda e usuário/Sair à direita; no celular, quebra em duas linhas.
- Conteúdo em largura máxima de 1040 px.
- No celular: uma coluna; botões principais com largura total.
- No computador: cartões em grade de até duas colunas, com largura mínima de 280 px.
- Títulos longos quebram linha; não são cortados com reticências.
- O status é sempre texto ("Pendente"/"Concluída"), não apenas cor.

---

### 4.3 `atividade_form.php` — Criar ou editar atividade

**Objetivo:** cadastrar ou alterar título, ícone, ordem e micro-passos de uma atividade.

**Campos**

| Campo | Tipo | Regras |
|---|---|---|
| Título | `text` | Obrigatório, no máximo 150 caracteres |
| Ícone | `select` | Obrigatório; opção inicial vazia "Selecione um ícone", seguida apenas dos emojis da lista fixa |
| Ordem | `number` | Inteiro; valor inválido é normalizado para `0` |
| Texto do micro-passo | `text` | Obrigatório quando a linha tem algum dado, no máximo 255 caracteres |
| Duração do micro-passo | `number` | Inteiro entre 1 e 3600 segundos |
| `id` | `hidden` | Presente apenas no modo edição |
| Token CSRF | `hidden` | Obrigatório |

Lista fixa de ícones:

| Emoji | Rótulo |
|---|---|
| 📚 | Estudo |
| 🦷 | Escovar os dentes |
| 🚿 | Banho |
| 🍽️ | Refeição |
| 🎒 | Mochila |
| 🧩 | Tarefa |
| 🛏️ | Dormir |

Regras de micro-passos:

- Toda atividade precisa de pelo menos um micro-passo válido.
- A ordem dos micro-passos é a ordem das linhas no formulário; não há drag-and-drop.
- O formulário abre com uma linha vazia no modo criação.
- Linhas completamente vazias (texto e duração em branco) são ignoradas ao salvar.
- Linha com apenas um dos dois campos preenchido gera erro claro.
- A duração é sempre exibida e enviada em segundos; a conversão para `MM:SS` ocorre apenas no timer.

**Botões e ações**

| Elemento | Tipo | Ação |
|---|---|---|
| Adicionar micro-passo | `button type="button"` | Adiciona uma linha via `atividade_form.js` |
| Remover | `button type="button"` por linha | Remove a linha via `atividade_form.js`; a última linha não pode ser removida |
| Salvar atividade | `submit` primário | POST para `acoes/atividade_salvar.php` |
| Cancelar | Link secundário | Volta ao painel sem salvar |

**Mensagens**

| Situação | Mensagem |
|---|---|
| Erros de validação | "Corrija os campos destacados." |
| Título vazio | "Informe um título para a atividade." |
| Título longo | "O título deve ter no máximo 150 caracteres." |
| Ícone inválido | "Escolha um ícone da lista." |
| Nenhum passo | "Adicione pelo menos um micro-passo." |
| Texto do passo vazio | "Informe o texto do micro-passo." |
| Duração inválida | "A duração deve ser um número entre 1 e 3600 segundos." |
| Erro ao salvar | "Não foi possível salvar a atividade. Tente novamente." |
| Atividade não encontrada | "Atividade não encontrada." |
| CSRF inválido | "Sua sessão expirou. Recarregue a página e tente novamente." |
| Sucesso | "Atividade criada." ou "Atividade atualizada." no painel |

**Estados**

| Estado | Comportamento |
|---|---|
| Carregamento | Não se aplica. A página é renderizada no servidor; o navegador mostra seu indicador padrão durante o POST |
| Criação | Título e ordem vazios/zerados, ícone na opção inicial vazia, uma linha de micro-passo vazia |
| Edição | Campos preenchidos com os dados da atividade; título "Editar atividade"; `id` oculto |
| Erro de validação | Retorna ao formulário com todos os dados digitados, resumo de erro no topo e mensagens por campo |
| Atividade não encontrada | Não renderiza o formulário; mostra "Atividade não encontrada" e link "Voltar ao painel" |
| Sucesso | Redireciona ao painel com mensagem flash |
| JavaScript desativado | É possível abrir e salvar com a linha inicial; adicionar/remover linhas depende de JavaScript |

**Layout**

- Largura máxima de 760 px.
- No celular: campos empilhados, cada micro-passo em um subcartão, botões com largura total.
- No computador: título, ícone e ordem na mesma linha; cada passo em uma grade com texto, duração e remover.
- Duração sempre com a unidade visível ao lado: "segundos".
- O botão "Salvar atividade" fica no fim do formulário, sem barra flutuante.
- "Cancelar" descarta o que foi digitado, sem confirmação adicional.

---

### 4.4 `modo_crianca.php` — Modo criança

**Objetivo:** apresentar apenas a próxima atividade pendente e conduzir a criança pelo timer, sem controles de edição.

**Campos**

Não há campos visíveis. Existem apenas `hidden` para `atividade_id` e `csrf_token` no formulário de conclusão.

**Conteúdo da tela**

- Progresso "X de Y concluídas", com barra quando `Y > 0`.
- Ícone e título da atividade atual.
- "Passo N de M".
- Texto do passo atual em destaque.
- Timer em texto `MM:SS`.
- Botão **Começar**.
- Ação explícita **Sair do modo criança**, visualmente discreta, mas com alvo de 44 px.

Não há criar, editar, excluir, marcar manualmente, navegar para o painel sem sair explicitamente, nem qualquer outro botão de gestão.

**Botões e ações**

| Elemento | Tipo | Ação |
|---|---|---|
| Começar | `submit`/botão primário | Inicia o timer do primeiro passo |
| Sair do modo criança | Link secundário | Volta ao `painel.php` |
| Conclusão automática | POST oculto | Ao fim do último passo, envia para `acoes/atividade_concluir.php` com `concluida=1` e `voltar=modo_crianca` |

**Mensagens**

| Situação | Mensagem |
|---|---|
| Nenhuma atividade cadastrada | "Nenhuma atividade cadastrada. Peça a um adulto para preparar a rotina." |
| Todas concluídas | "Tudo concluído." |
| Atividade concluída | "Atividade concluída." (flash curto antes da próxima) |
| Erro ao carregar | "Não foi possível carregar a atividade. Recarregue a página e tente novamente." |
| Erro ao concluir | "Não foi possível concluir a atividade. Tente novamente." |
| CSRF inválido | "Sua sessão expirou. Recarregue a página e tente novamente." |

**Estados da tela**

| Estado | Comportamento |
|---|---|
| Carregamento | Não se aplica. A tela chega pronta na renderização do servidor; o navegador mostra seu indicador padrão durante o POST de conclusão |
| Nenhuma atividade | "Nenhuma atividade cadastrada. Peça a um adulto para preparar a rotina."; apenas a ação "Sair do modo criança" |
| Todas concluídas | "Tudo concluído."; apenas a ação "Sair do modo criança" |
| Atividade pendente | Atividade atual, passo atual, timer e botão "Começar" |
| Sucesso | Mensagem "Atividade concluída." e próxima atividade pendente, ou estado final |
| Erro ao carregar | Mensagem amigável e link para recarregar; sem detalhes técnicos |
| Erro ao concluir | Mensagem de erro; a atividade permanece pendente e o modo criança continua aberto |

**Estados do timer**

| Estado | Interface |
|---|---|
| Aguardando início | Passo 1 visível, duração em `MM:SS`, botão **Começar** habilitado |
| Em contagem | Timer decrementando, botão desabilitado com texto "Em andamento", status textual "Passo 1 de M" |
| Troca de passo | Próximo passo aparece, "Passo N de M" atualiza e a contagem reinicia automaticamente, sem som |
| Último passo | Botão mostra "Concluindo..." e fica desabilitado enquanto o POST é enviado |
| Atividade concluída | Redirect para `modo_crianca.php`; mensagem de sucesso e próxima atividade pendente |
| Tudo concluído | Estado final com "Tudo concluído" e **Sair do modo criança** |
| Erro ao concluir | Permanece no modo criança, com mensagem de erro; a atividade continua pendente |
| Clique duplo em Começar | Ignorado; existe apenas uma contagem ativa |
| Aba em segundo plano | O tempo pode atrasar, mas nunca fica negativo; ao voltar, no máximo um passo é concluído por vez e o próximo começa do zero |
| Recarregar a página | A atividade reinicia no primeiro passo; isso deve estar documentado no README |

**Acessibilidade do timer**

- O relógio não deve ser anunciado a cada segundo por leitores de tela.
- Mudanças de passo e conclusão podem usar uma região `role="status"` com `aria-live="polite"`.
- O tempo visível é sempre texto; nenhuma informação depende de som, cor ou animação.

**Layout**

- Largura máxima de 720 px, uma coluna, centralizada.
- No celular: timer entre 2,75 rem e 3,5 rem, botão com largura total.
- No computador: timer maior, cartão central, mesmo com uma única ação principal.
- "Sair do modo criança" fica no rodapé da tela, para reduzir toque acidental, mas continua explícito.
- Sem elementos de navegação do adulto no cabeçalho; a criança não deve ver "Sair" (logout).

---

### 4.5 `index.php` — Redirecionador

Não é uma tela. Apenas verifica a sessão:

- com sessão: redireciona para `painel.php`;
- sem sessão: redireciona para `login.php`.

Não renderiza HTML e não mostra mensagem.

---

## 5. Regras transversais

### 5.1 Segurança e autorização

- Toda página interna começa com `exigir_login()`.
- Toda consulta de atividade filtra por `usuario_id` da sessão.
- Cada conta vê e edita apenas a própria rotina; o campo `papel` não altera permissões no MVP.
- Todo `id` recebido por URL é confirmado junto com `usuario_id`, inclusive ao exibir a confirmação de exclusão via `?excluir=`.
- Toda ação de escrita valida CSRF com `hash_equals`.
- O cookie de sessão usa `HttpOnly` e `SameSite=Lax`; em produção, também `Secure`.
- Toda saída dinâmica é escapada com `e()`; um título com `<script>` aparece como texto e não executa.
- A validação no servidor é obrigatória; o JavaScript é apenas conveniência.
- Nenhuma exclusão ou conclusão acontece por GET.
- Erros de banco não aparecem para o usuário; são registrados no log e substituídos por mensagem amigável.
- O formulário de login não revela se o e-mail existe.

### 5.2 Persistência e mensagens

- Todas as escritas usam transação quando envolvem mais de uma tabela.
- Todas as ações terminam em redirect (PRG).
- Mensagens flash aparecem uma única vez, no topo da tela de destino.
- O estado `concluida` é persistido no MySQL e compartilhado entre dispositivos; não há sincronização em tempo real, então a outra tela reflete a mudança ao atualizar a página.
- Erros de validação do formulário preservam os dados digitados por meio de sessão temporária, sem renderizar HTML dentro de `acoes/`.

### 5.3 Interface

- Nenhum áudio em nenhuma tela.
- Nenhum emoji é o único indicador de status; sempre há texto ao lado.
- Nenhum `alert()` para mensagens de negócio.
- Nenhum `onclick` inline; JavaScript externo em `assets/js/`.
- Alvos de toque com pelo menos 44 × 44 px.
- Textos em português (pt-BR), sóbrios e adequados a uma criança de 12 anos.

---

## 6. Rastreabilidade com o MVP

| Funcionalidade | Telas e ações |
|---|---|
| F1 — Autenticação | `login.php`, `acoes/login.php`, `acoes/logout.php`, `exigir_login()` em todas as páginas internas |
| F2 — Atividades e micro-passos | `painel.php`, `atividade_form.php`, `acoes/atividade_salvar.php`, `acoes/atividade_excluir.php` |
| F3 — Modo criança | `modo_crianca.php`, link "Modo criança" no painel, "Sair do modo criança" |
| F4 — Começar + timer | `modo_crianca.php`, `assets/js/timer.js`, `acoes/atividade_concluir.php` |
| F5 — Conclusão e progresso | `painel.php`, `modo_crianca.php`, `acoes/atividade_concluir.php`, cálculo de "X de Y" |

---

## 7. Desenho geral (resumo)

O desenho é **mobile-first**, com uma única coluna no celular e conteúdo centralizado no computador:

- **Login:** cartão curto e centralizado, com marca, dois campos e um botão.
- **Painel:** progresso no topo, duas ações principais e cartões de atividade em uma ou duas colunas.
- **Formulário:** campos básicos no topo e micro-passos em subcartões no celular ou em linhas no computador.
- **Modo criança:** um único cartão central com atividade, passo atual, timer grande e um botão; a saída fica no rodapé.
- **Cores e tipografia:** fundo neutro, azul para a ação principal e textos grandes; sem fontes externas e sem áudio.
- **Wireframes, tokens e componentes:** detalhados em `DESIGN.md`.

---

## 8. Limitações e decisões registradas

### 8.1 Limitações do MVP

- Não há PIN para sair do modo criança; a saída é uma ação explícita, mas qualquer pessoa com o tablet pode sair.
- O timer reinicia no primeiro passo se a página for recarregada.
- Em segundo plano, o navegador pode atrasar a contagem; o tempo nunca fica negativo.
- O formulário depende de JavaScript para adicionar e remover micro-passos; sem JavaScript, a linha inicial continua funcionando.
- A confirmação de exclusão usa `painel.php?excluir=ID` apenas para exibir o estado de confirmação. A exclusão em si só ocorre por POST.
- O mesmo endpoint `acoes/atividade_concluir.php` atende à conclusão automática do modo criança e ao toggle manual do painel, usando o campo `concluida` (`1` ou `0`).
- Não há tela de erro dedicada; os erros são mensagens dentro das telas existentes ou estados "não encontrado" com link de volta.

### 8.2 Fora do MVP — versões futuras

Registrado para orientar versões futuras. Nada desta lista deve ser implementado agora nem aparecer nas telas atuais.

- **Reset diário:** "concluída" permanece até o adulto reabrir a atividade; o estado não zera sozinho a cada dia.
- **Histórico e relatório:** o sistema mostra apenas o estado atual; não guarda nem exibe o que foi concluído em dias anteriores.
- **Paginação:** todas as atividades são listadas na mesma página; a lista não é dividida em partes.
- **Filtro por data:** o painel mostra todas as atividades do usuário, sem filtro nem navegação por data.

Alinhado a `PRODUCT.md` §3.2: reset diário e histórico já constam na lista de futuro; paginação e filtro por data ficam registrados aqui para a mesma fase futura.
