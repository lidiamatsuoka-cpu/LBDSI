# DESIGN.md — Sistema visual e desenho de interface

Documento de design do MVP **Primeiro Passo**. Ele traduz as telas de `NAVEGACAO.md` em uma proposta visual simples, sóbria e adequada a celular e computador.

> **Princípio central:** a interface existe para reduzir o esforço de **iniciar** a atividade. Tudo o que não ajuda a criança a tocar em **Começar** ou o adulto a organizar a rotina deve ficar fora da tela.

---

## 1. Direção de design

### 1.1 Personalidade

**Calma, previsível e silenciosa.**

- Cores quentes e neutras no fundo, com um azul profundo reservado para a ação principal.
- Poucos elementos por tela e uma única ação principal bem evidente.
- Tipografia grande e legível, sem fontes externas.
- Nada de som, brilho, piscar, confete ou animação chamativa.
- Aparência adequada a uma criança de 12 anos: sem personagens infantis, sem excesso de emojis e sem linguagem de "bebê".

### 1.2 Objetivos de experiência

1. O adulto entende em poucos segundos o progresso e o que pode fazer.
2. A criança vê apenas a próxima atividade, o passo atual e o botão **Começar**.
3. O timer é a informação mais destacada do modo criança, mas não compete com o texto do passo.
4. Nenhuma informação depende de áudio, cor isolada ou animação.
5. A mesma interface funciona no celular do adulto e no tablet da criança.

### 1.3 Páginas públicas e protegidas

O sistema tem **controle de acesso** por e-mail e senha (sessão PHP + MySQL).

- **Públicas (sem login):** `login.php`, `index.php` (redirecionador), `quem-somos.php`, `como-chegar.php`.
- **Protegidas (exigem login):** `painel.php`, `atividade_form.php`, `modo_crianca.php` e qualquer ação em `acoes/` que altere dados.

Regras de navegação:
- `index.php`: se logado, redireciona para `painel.php`; se não, redireciona para `login.php`.
- Páginas protegidas sem sessão redirecionam para `login.php` com mensagem clara.
- Login bem-sucedido leva ao `painel.php` (página recebida após o login).
- Logout é POST com CSRF, encerra a sessão e volta para `login.php`.

As páginas públicas **Quem somos** e **Como chegar** usam o mesmo cabeçalho/rodapé simples do sistema, com link para entrar. Elas não exibem dados da conta.

---

## 2. Princípios

1. **Uma ação principal por tela.**
   - Login: Entrar.
   - Painel vazio: Criar primeira atividade.
   - Painel com atividades: Modo criança.
   - Formulário: Salvar atividade.
   - Modo criança: Começar.

2. **Hierarquia antes de decoração.**
   - No modo criança: atividade → passo atual → tempo → botão.
   - No painel: progresso → ações principais → lista.

3. **Pouca cor, com significado.**
   - Azul: ação principal e conclusão.
   - Vermelho: erro e exclusão.
   - Âmbar: aviso.
   - Cinza: informação neutra.
   - Cor nunca é o único indicador de status; sempre há texto.

4. **Sem áudio em nenhuma tela.**
   - O timer é texto.
   - Não há alarme, fala, vibração obrigatória ou som de conclusão.

5. **Mobile-first.**
   - Primeiro o layout de 320–430 px.
   - Depois tablet (768 px) e computador (1024 px).
   - O tablet é o dispositivo principal do modo criança.

6. **Acessibilidade desde o começo.**
   - Contraste, foco visível, rótulos, alvos de 44 px e erros associados aos campos.

7. **Consistência.**
   - Os mesmos componentes e mensagens em todas as telas.
   - Nada de telas com padrões visuais diferentes.

---

## 3. Identidade

### 3.1 Marca

- Nome exibido: **Primeiro Passo**.
- Sem logotipo em imagem e sem upload de imagem.
- A marca é um texto curto no cabeçalho ou no cartão de login.
- Não usar emoji como logotipo.

### 3.2 Ícones

A lista de ícones é fixa. O emoji é armazenado no campo `icone` e sempre acompanhado do rótulo textual.

| Emoji | Rótulo | Uso |
|---|---|---|
| 📚 | Estudo | Atividade de estudo |
| 🪥 | Escovar os dentes | Higiene |
| 🛁 | Banho | Higiene |
| 🍽️ | Refeição | Alimentação |
| 🎒 | Mochila | Organização |
| 🧹 | Tarefa | Tarefa genérica |
| 😴 | Dormir | Rotina noturna |

Regras:

- O ícone é decorativo quando o título já descreve a atividade; use `aria-hidden="true"`.
- No `select`, mostre emoji + rótulo.
- Não use emoji como único status. "Concluída" e "Pendente" são sempre texto.
- Não crie ícones fora dessa lista no MVP.

### 3.3 Tom de voz

- Frases curtas, diretas e adultas.
- Sem exclamações em excesso, sem diminutivos e sem "você consegue!".
- Use os mesmos nomes em todo o sistema: **atividade**, **micro-passo**, **modo criança**, **concluída**.
- Mensagens de erro explicam o que fazer, sem culpar o usuário.
- Nunca use "Ops!", "Eita!" ou linguagem infantilizada.

---

## 4. Tokens de design

### 4.1 Cores

| Token | Valor | Uso |
|---|---|---|
| `--cor-fundo` | `#F6F4EF` | Fundo geral |
| `--cor-superficie` | `#FFFFFF` | Cartões, formulários, cabeçalho |
| `--cor-superficie-suave` | `#EFEBE2` | Áreas de apoio, trilha de progresso |
| `--cor-texto` | `#1F2933` | Texto principal |
| `--cor-texto-suave` | `#52606D` | Texto secundário e metadados |
| `--cor-borda` | `#D9D4C8` | Bordas e divisores |
| `--cor-primaria` | `#1D4ED8` | Botão principal, links e progresso |
| `--cor-primaria-escura` | `#1E3A8A` | Hover/active do botão principal |
| `--cor-primaria-clara` | `#DBEAFE` | Fundo suave, timer e seleção |
| `--cor-concluido` | `#1E40AF` | Texto de status concluído |
| `--cor-concluido-fundo` | `#EFF6FF` | Fundo do status concluído |
| `--cor-erro` | `#9B2C2C` | Texto de erro e ação destrutiva |
| `--cor-erro-fundo` | `#FDECEC` | Fundo de mensagens de erro |
| `--cor-alerta` | `#8A4B08` | Texto de aviso |
| `--cor-alerta-fundo` | `#FFF4D6` | Fundo de aviso |
| `--cor-foco` | `#0B57D0` | Contorno de foco |
| `--cor-timer-fundo` | `#DBEAFE` | Painel do timer |
| `--cor-timer-texto` | `#1E3A8A` | Dígitos do timer |

Contraste:

- Texto principal sobre branco: acima de 13:1.
- Texto secundário sobre branco: cerca de 6,4:1.
- Branco sobre o azul principal: cerca de 6,4:1.
- Texto de erro sobre o fundo de erro: cerca de 6,6:1.
- Dígitos do timer sobre o fundo do timer: cerca de 8,5:1.

Nenhum texto normal deve ficar abaixo de **4,5:1**.

### 4.2 Tipografia

Fonte do sistema, sem download e sem CDN:

```css
--fonte-base: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
```

| Token | Tamanho | Uso |
|---|---|---|
| `--texto-xs` | `0.875rem` (14 px) | Apoio, mensagens de erro, metadados |
| `--texto-sm` | `1rem` (16 px) | Corpo e campos |
| `--texto-md` | `1.125rem` (18 px) | Texto de destaque e passo atual |
| `--texto-lg` | `1.375rem` (22 px) | Título de seção |
| `--texto-xl` | `1.75rem` (28 px) | Título de página no celular |
| `--texto-2xl` | `2.25rem` (36 px) | Título de página no computador |
| Timer | `clamp(2.75rem, 8vw, 4.5rem)` | Contagem regressiva |

Regras:

- Peso 400 para corpo, 600 para rótulos e botões, 700 para títulos e timer.
- Altura de linha 1,5 no corpo, 1,2 em títulos e 1 no timer.
- Largura máxima de texto: 70 caracteres por linha.
- Não usar texto justificado.
- Não usar maiúsculas em frases longas.
- Números do timer e das durações usam `font-variant-numeric: tabular-nums` para não "pular" a cada segundo.

### 4.3 Espaçamento, forma e movimento

```css
--esp-1: 0.25rem;  /* 4 px */
--esp-2: 0.5rem;   /* 8 px */
--esp-3: 0.75rem;  /* 12 px */
--esp-4: 1rem;     /* 16 px */
--esp-5: 1.5rem;   /* 24 px */
--esp-6: 2rem;     /* 32 px */
--esp-7: 3rem;     /* 48 px */

--raio-sm: 8px;
--raio-md: 12px;
--raio-lg: 16px;
--raio-pill: 999px;

--sombra-cartao: 0 1px 2px rgba(31, 41, 51, 0.06),
                 0 8px 24px rgba(31, 41, 51, 0.06);

--transicao: 150ms ease;
```

- Bordas: 1 px sólido em `--cor-borda`.
- Cartões: raio 12 px, fundo branco e sombra discreta.
- Botões: raio 10 px e altura mínima de 44 px (recomendado 48 px).
- Não usar gradientes, vidro, neon ou sombras fortes.
- Animações permitidas: mudança de cor e largura da barra de progresso em até 200 ms.
- Respeitar `prefers-reduced-motion: reduce`, reduzindo transições para praticamente zero.
- O timer não pulsa nem pisca.

### 4.4 Bloco de tokens

```css
:root {
  --cor-fundo: #f6f4ef;
  --cor-superficie: #ffffff;
  --cor-superficie-suave: #efebe2;
  --cor-texto: #1f2933;
  --cor-texto-suave: #52606d;
  --cor-borda: #d9d4c8;

  --cor-primaria: #1d4ed8;
  --cor-primaria-escura: #1e3a8a;
  --cor-primaria-clara: #dbeafe;

  --cor-concluido: #1e40af;
  --cor-concluido-fundo: #eff6ff;

  --cor-erro: #9b2c2c;
  --cor-erro-fundo: #fdecec;
  --cor-alerta: #8a4b08;
  --cor-alerta-fundo: #fff4d6;

  --cor-foco: #0b57d0;
  --cor-timer-fundo: #dbeafe;
  --cor-timer-texto: #1e3a8a;

  --fonte-base: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;

  --texto-xs: 0.875rem;
  --texto-sm: 1rem;
  --texto-md: 1.125rem;
  --texto-lg: 1.375rem;
  --texto-xl: 1.75rem;
  --texto-2xl: 2.25rem;

  --esp-1: 0.25rem;
  --esp-2: 0.5rem;
  --esp-3: 0.75rem;
  --esp-4: 1rem;
  --esp-5: 1.5rem;
  --esp-6: 2rem;
  --esp-7: 3rem;

  --raio-sm: 8px;
  --raio-md: 12px;
  --raio-lg: 16px;
  --raio-pill: 999px;

  --sombra-cartao: 0 1px 2px rgba(31, 41, 51, 0.06),
                   0 8px 24px rgba(31, 41, 51, 0.06);
  --transicao: 150ms ease;
}
```

---

## 5. Componentes

### 5.1 Cabeçalho

- Fundo branco, borda inferior de 1 px, sem sombra.
- Marca à esquerda; navegação/ações à direita.
- **Páginas públicas (login/quem-somos/como-chegar):** mostrar links públicos (Entrar, Quem somos, Como chegar). Não mostrar nome de usuário.
- **Páginas protegidas (painel/atividade):** mostrar nome/papel do usuário e botão **Sair**.
- No celular, o cabeçalho quebra em linhas: marca na primeira; navegação/usuário na segunda.
- O botão **Sair** é um POST com CSRF; nunca um link GET.
- No modo criança não existe o botão **Sair** (logout). Existe apenas **Sair do modo criança** no rodapé da tela.
- Altura dos controles: pelo menos 44 px.

### 5.2 Botões

| Variante | Uso | Aparência |
|---|---|---|
| Primário | Ação principal da tela | Fundo azul, texto branco, borda azul |
| Secundário | Ações de apoio | Fundo branco, texto azul, borda neutra |
| Perigo | Excluir e confirmar exclusão | Fundo branco com texto vermelho; confirmar usa fundo vermelho e texto branco |
| Discreto | Cancelar, sair do modo criança | Fundo transparente, texto neutro, sublinhado no hover/focus |
| Desabilitado | Timer em andamento | Fundo cinza claro, texto cinza escuro, cursor não permitido |

Regras:

- Altura mínima de 44 px; 48 px para a ação principal.
- Largura total no celular para a ação principal; largura automática no computador.
- Texto sempre em minúsculas/maiúsculas naturais, sem `text-transform: uppercase`.
- `:focus-visible` com contorno de 3 px em `--cor-foco` e `outline-offset: 3px`.
- Nunca remover o contorno de foco.
- Não usar `onclick` inline.
- Não usar `alert()` ou `confirm()` do navegador para confirmações de negócio.

### 5.3 Formulários

- Cada campo tem `label` visível e associado por `for`/`id`.
- Campos obrigatórios recebem `*` visível e uma nota no topo: "Campos com * são obrigatórios."
- Inputs e selects têm altura mínima de 48 px, borda de 1 px, raio 8 px e fundo branco.
- Texto de ajuda em `--texto-xs` e `--cor-texto-suave`.
- Erro do campo:
  - borda de 2 px em `--cor-erro`;
  - texto abaixo do campo em `--cor-erro`;
  - `aria-invalid="true"` e `aria-describedby` apontando para a mensagem.
- No topo do formulário, um resumo de erro com links para os campos, quando houver mais de um erro.
- O `select` de ícone começa com uma opção vazia e desabilitada, "Selecione um ícone", para que a escolha seja explícita.
- Micro-passos ficam em um `fieldset` com `legend` "Micro-passos".
- A ordem dos micro-passos é a ordem das linhas; não há drag-and-drop.
- Cada linha de micro-passo é um subcartão no celular e uma grade no computador.
- "Adicionar micro-passo" é um `button type="button"`; "Remover" é um botão por linha.
- A última linha não pode ser removida.
- A duração fica sempre com a unidade visível: "segundos".
- O botão de salvar fica no fim do formulário; não usar barra fixa.

### 5.4 Cartão de atividade

Estrutura:

1. Ícone em um quadrado de 44 × 44 px com fundo `--cor-primaria-clara`.
2. Título em `--texto-md`, peso 600, quebrando linha.
3. Status em etiqueta textual:
   - "Pendente": fundo `--cor-superficie-suave`, texto `--cor-texto-suave`;
   - "Concluída": fundo `--cor-concluido-fundo`, texto `--cor-concluido`.
4. Metadado: "1 micro-passo" ou "3 micro-passos".
5. Linha de ações: marcar/reabrir, editar e excluir.

Regras:

- Cartão concluído não usa texto riscado; usa a etiqueta e um fundo levemente mais suave.
- Título longo quebra linha; não usar reticências.
- Ações podem quebrar linha no celular, mas cada uma mantém 44 px de altura.
- Excluir é sempre uma ação de perigo e abre a confirmação inline.

### 5.5 Progresso

- Texto sempre visível: "X de Y concluídas".
- Barra de progresso apenas quando `Y > 0`.
- Usar `<progress>` nativo com `accent-color: var(--cor-primaria)` ou uma barra com `role="progressbar"` e `aria-valuemin`, `aria-valuemax` e `aria-valuenow`.
- Altura visual de 8 a 10 px, com trilha em `--cor-superficie-suave`.
- Quando `Y = 0`, não mostrar "0 de 0"; mostrar o estado vazio explicativo.
- O progresso não depende de cor: o texto "X de Y" é a informação principal.

### 5.6 Mensagens flash

| Tipo | Fundo | Borda/texto | Uso |
|---|---|---|---|
| Sucesso | `--cor-concluido-fundo` | `--cor-concluido` | Atividade criada, salva, excluída, concluída |
| Erro | `--cor-erro-fundo` | `--cor-erro` | Falha de validação geral, banco, CSRF |
| Aviso | `--cor-alerta-fundo` | `--cor-alerta` | Aviso de exclusão, limitação |
| Informação | `--cor-primaria-clara` | `--cor-primaria-escura` | Orientação neutra |

Regras:

- Borda esquerda de 4 px, raio 8 px, padding de 12–16 px.
- Sucesso usa `role="status"` e `aria-live="polite"`.
- Erro usa `role="alert"`.
- Não desaparecer automaticamente; a mensagem permanece até a próxima navegação.
- Uma mensagem flash aparece uma única vez.
- Não usar emoji como único sinal do tipo; o texto já explica.

### 5.7 Estado vazio

- Cartão centralizado, com padding generoso.
- Título curto: "Nenhuma atividade cadastrada." ou "Tudo concluído."
- Uma frase de orientação.
- Uma ação clara:
  - painel vazio: "Criar primeira atividade";
  - modo criança sem atividades: "Sair do modo criança";
  - modo criança com tudo concluído: "Sair do modo criança".
- Sem ilustração obrigatória; se houver, que seja discreta e não substitua o texto.

### 5.8 Confirmação de exclusão

- Inline, dentro do cartão da atividade; não usar modal.
- Fundo `--cor-erro-fundo`, borda em `--cor-erro`, raio 8 px.
- Texto:
  - "Excluir \"Título\"?"
  - "Os micro-passos também serão removidos. Esta ação não pode ser desfeita."
- Ações:
  - "Cancelar" (secundário) — fecha a confirmação;
  - "Excluir definitivamente" (perigo preenchido) — envia o POST.
- Foco inicial no botão "Cancelar" quando a confirmação for aberta.
- A exclusão jamais ocorre por GET.

### 5.9 Timer

- Painel com fundo `--cor-timer-fundo`, raio 12 px, borda suave e padding de 16–24 px.
- Implementação baseada em `Date.now()` + horário final; o texto é derivado do relógio, não de um contador que apenas decrementa.
- Dígitos em `--cor-timer-texto`, peso 700, `font-variant-numeric: tabular-nums`.
- Tamanho: `clamp(2.75rem, 8vw, 4.5rem)`.
- Texto `MM:SS`, com zero à esquerda.
- Estados:
  - **Aguardando início:** duração visível, botão Começar habilitado.
  - **Em contagem:** botão desabilitado com texto "Em andamento"; timer decrementando.
  - **Troca de passo:** próximo passo aparece; "Passo N de M" atualiza; a contagem reinicia automaticamente.
  - **Último passo:** botão desabilitado com "Concluindo...".
  - **Concluído:** próxima atividade ou "Tudo concluído".
- Acessibilidade:
  - `role="timer"` com atualização visual a cada segundo.
  - Não usar `aria-live="assertive"` no relógio; isso falaria a cada segundo.
  - Mudanças de passo e conclusão usam uma região separada com `role="status"` e `aria-live="polite"`.
  - O tempo nunca fica negativo.
  - Clique duplo em Começar não cria duas contagens.
  - Ao voltar de uma aba em segundo plano, no máximo um passo é concluído por vez; o próximo começa do zero.
- Sem som, sem vibração obrigatória, sem piscar.

### 5.10 Login

- Cartão de até 420 px, centralizado verticalmente quando houver espaço.
- Marca no topo do cartão.
- Frase curta: "Organize a rotina em pequenos passos."
- Campos de e-mail e senha com rótulos visíveis.
- Erro genérico acima do formulário (não informar se o e-mail existe).
- Botão "Entrar" com largura total.
- Link discreto para páginas públicas ("Quem somos", "Como chegar") no cabeçalho/rodapé.
- Sem "esqueci minha senha", sem cadastro e sem login social.
- Sem imagens e sem áudio.

### 5.11 Páginas públicas (Quem somos / Como chegar)

- Mesma identidade visual do sistema (cabeçalho, tipografia, cores, rodapé).
- Conteúdo em cartão simples, sem funções de rotina.
- "Quem somos": texto curto explicando o propósito do Primeiro Passo.
- "Como chegar": endereço/contato/horário (dados fictícios no protótipo/local) com rótulos claros.
- Sempre com link para `login.php` e navegação por teclado/foco visível.
- Não exigem autenticação.

---

## 6. Layout responsivo

### 6.1 Breakpoints

| Faixa | Largura | Diretrizes |
|---|---|---|
| Celular | 320–767 px | Uma coluna; padding lateral de 16 px; ações principais com largura total |
| Tablet | 768–1023 px | Padding de 24 px; formulário em duas colunas quando couber; cartões em uma ou duas colunas |
| Computador | 1024 px ou mais | Padding de 32 px; conteúdo centralizado em até 1040 px; cartões em até duas colunas |

Larguras de conteúdo:

- Login: 420 px.
- Formulário: 760 px.
- Modo criança: 720 px.
- Painel: 1040 px.

Regras:

- Nada de rolagem horizontal em 320 px.
- Inputs ocupam 100% da largura disponível.
- Áreas de toque com pelo menos 44 × 44 px.
- O layout deve funcionar com zoom de 200% e com fonte aumentada.
- Não usar posicionamento absoluto para elementos essenciais.

### 6.2 Login no celular

```text
┌──────────────────────────────┐
│ Primeiro Passo               │
│ Organize a rotina em         │
│ pequenos passos.             │
│                              │
│ (mensagem de erro, se houver)│
│ E-mail                       │
│ [__________________________] │
│ Senha                        │
│ [__________________________] │
│ [          Entrar          ] │
└──────────────────────────────┘
```

No computador, o mesmo cartão fica centralizado na página, sem mudar a ordem dos elementos.

### 6.3 Painel no celular

```text
┌──────────────────────────────┐
│ Primeiro Passo        Sair   │
│ Olá, Ana.                    │
│ 2 de 4 concluídas            │
│ [████████░░░░░░]             │
│ [       Modo criança       ] │
│ [      Nova atividade      ] │
│                              │
│ Suas atividades              │
│ ┌──────────────────────────┐ │
│ │ 🪥 Escovar os dentes     │ │
│ │ 3 micro-passos  Pendente │ │
│ │ [Concluir] [Editar]      │ │
│ │ [Excluir]                │ │
│ └──────────────────────────┘ │
└──────────────────────────────┘
```

### 6.4 Painel no computador

```text
┌──────────────────────────────────────────────────────────────────────┐
│ Primeiro Passo                            Ana · Sair       │
├──────────────────────────────────────────────────────────────────────┤
│ 2 de 4 concluídas                                          │
│ [████████░░░░░░░]                                         │
│ [ Modo criança ]  [ Nova atividade ]                        │
│                                                            │
│ Suas atividades                                            │
│ ┌────────────────────────────┐  ┌────────────────────────────┐   │
│ │ 🪥 Escovar os dentes    │  │ 🛁 Banho                │   │
│ │ 3 micro-passos          │  │ 2 micro-passos          │   │
│ │ Pendente                │  │ Concluída               │   │
│ │ [Concluir] [Editar]     │  │ [Reabrir] [Editar]      │   │
│ └────────────────────────────┘  └────────────────────────────┘   │
└──────────────────────────────────────────────────────────────────────┘
```

### 6.5 Formulário no celular

```text
┌──────────────────────────────┐
│           Nova atividade     │
│                              │
│ Título *                     │
│ [__________________________] │
│ Ícone *                      │
│ [📚 Estudo              ▼]   │
│ Ordem                        │
│ [0]                          │
│                              │
│ Micro-passos                 │
│ ┌ Passo 1 ───────────────┐  │
│ │ Texto *                 │  │
│ │ [_____________________] │  │
│ │ Duração *               │  │
│ │ [30] segundos           │  │
│ │ [Remover]               │  │
│ └─────────────────────────┘  │
│ [ + Adicionar micro-passo ] │
│                              │
│ [     Salvar atividade     ] │
│ [        Cancelar          ] │
└──────────────────────────────┘
```

No computador, título, ícone e ordem ficam na mesma linha; cada micro-passo usa uma grade com texto, duração e remover.

### 6.6 Modo criança no celular

```text
┌──────────────────────────────┐
│ Primeiro Passo               │
│ 2 de 4 concluídas            │
│ [████████░░░░░░]             │
│                              │
│ ┌──────────────────────────┐ │
│ │ 🪥                       │ │
│ │ Escovar os dentes        │ │
│ │ Passo 1 de 3             │ │
│ │                          │ │
│ │ Abrir a pasta            │ │
│ │                          │ │
│ │          00:30           │ │
│ │ [        Começar       ] │ │
│ └──────────────────────────┘ │
│                              │
│ [   Sair do modo criança   ] │
└──────────────────────────────┘
```

No computador, o cartão continua centralizado em até 720 px; o timer pode chegar a 4,5 rem e o botão principal pode ter largura automática.

### 6.7 Confirmação de exclusão

```text
┌──────────────────────────────────────────┐
│ Excluir "Escovar os dentes"?     │
│ Os micro-passos também serão     │
│ removidos. Esta ação não pode    │
│ ser desfeita.                    │
│ [ Cancelar ] [ Excluir ]         │
└──────────────────────────────────────────┘
```

### 6.8 Página pública (Quem somos / Como chegar)

```text
┌──────────────────────────────┐
│ Primeiro Passo     Entrar    │
│ Quem somos | Como chegar     │
├──────────────────────────────┤
│ [cartão de conteúdo]         │
│ Título da página             │
│ Texto/contato/endereço       │
│                              │
│ [Ir para login] (opcional)   │
└──────────────────────────────┘
```

---

## 7. Estados e feedback

### 7.1 Carregamento

Não há spinner, skeleton ou barra de carregamento customizada.

- As telas são renderizadas no servidor e chegam prontas.
- Durante um POST, o navegador mostra seu indicador padrão.
- No timer, "Em andamento" e "Concluindo..." são estados reais de interface, não um carregamento de página.
- Não simular progresso falso.

### 7.2 Matriz de estados

| Tela | Vazio | Sucesso | Erro |
|---|---|---|---|
| Login | Formulário inicial | Redireciona ao painel | Mensagem genérica acima do formulário; e-mail preservado |
| Painel | "Nenhuma atividade cadastrada" + CTA | Flash de criação, edição, exclusão ou conclusão | "Não foi possível carregar" ou "Não foi possível concluir a ação" |
| Formulário | Uma linha de micro-passo vazia no modo criação | Flash no painel após salvar | Resumo + erros por campo, com dados preservados |
| Modo criança | "Nenhuma atividade cadastrada" ou "Tudo concluído" | Próxima atividade ou estado final | "Não foi possível carregar" ou "Não foi possível concluir" |
| Confirmação de exclusão | — | Atividade removida e flash no painel | Mensagem de falha e atividade permanece |

### 7.3 Estados especiais

- **Sessão expirada:** mensagem "Sua sessão expirou. Faça login novamente." e retorno ao login.
- **Acesso sem login:** ao abrir página protegida, redireciona para login com mensagem "Faça login para continuar."
- **Atividade não encontrada:** título "Atividade não encontrada" e link "Voltar ao painel"; não mostrar detalhes técnicos.
- **Todas concluídas:** "Tudo concluído." com ação de sair do modo criança.
- **Sem atividades:** "Nenhuma atividade cadastrada." com orientação e ação adequada.
- **Timer reiniciado por recarregamento:** volta ao primeiro passo; isso é uma limitação documentada, não um erro de interface.
- **Aba em segundo plano:** o tempo pode atrasar; nunca mostrar valor negativo.
- **Clique duplo:** ignorar a segunda ativação.
- **Offline:** não há suporte; não criar estado de sincronização offline no MVP.

---

## 8. Acessibilidade

Checklist obrigatório:

- [ ] Todo texto normal tem contraste mínimo de 4,5:1; textos grandes, 3:1.
- [ ] Todos os campos têm `label` visível e associado.
- [ ] Campos obrigatórios são indicados por texto, não apenas por cor.
- [ ] Erros usam texto e `aria-invalid`/`aria-describedby`.
- [ ] Foco visível em todos os elementos interativos, com contorno de 3 px.
- [ ] Alvos de toque com pelo menos 44 × 44 px.
- [ ] Botões são `<button>` ou links com aparência de link; nunca `div` clicável.
- [ ] A ordem de tabulação segue a ordem visual.
- [ ] A página tem `lang="pt-BR"`, um `h1` e landmarks `header`, `main` e `footer`.
- [ ] Status não depende apenas de cor; "Pendente"/"Concluída" são texto.
- [ ] O timer não é anunciado a cada segundo; mudanças de passo usam `aria-live="polite"`.
- [ ] Mensagens flash usam `role="status"` ou `role="alert"` conforme o caso.
- [ ] Animações respeitam `prefers-reduced-motion`.
- [ ] A interface funciona com zoom de 200% e em tela de 320 px.
- [ ] Nenhum áudio é usado em nenhuma tela.
- [ ] Nenhuma informação importante aparece apenas no hover.
- [ ] A confirmação de exclusão é explícita e não usa `confirm()`.
- [ ] O foco retorna a um ponto previsível depois de uma ação.

Sugestão de link "Pular para o conteúdo" no início do `body`, visível apenas ao receber foco, para usuários de teclado.

---

## 9. Microcopy

### 9.1 Regras

- Voz ativa e direta.
- Uma ideia por frase.
- Sem culpar a pessoa: "Não foi possível salvar" em vez de "Você errou".
- Sem detalhes técnicos: nada de SQL, stack trace, nome de tabela ou código de erro.
- Sem "por favor" repetido em todos os botões.
- Botões começam com verbo: "Entrar", "Salvar atividade", "Adicionar micro-passo", "Começar".

### 9.2 Exemplos

| Contexto | Texto |
|---|---|
| Título da tela de login | "Entrar" |
| Ação principal do login | "Entrar" |
| Erro de login | "E-mail ou senha inválidos." |
| Sessão expirada | "Sua sessão expirou. Faça login novamente." |
| Acesso protegido sem login | "Faça login para continuar." |
| Painel vazio | "Nenhuma atividade cadastrada. Crie a primeira atividade para começar." |
| Tudo concluído | "Tudo concluído." |
| Erro de título | "Informe um título para a atividade." |
| Erro de duração | "A duração deve ser um número entre 1 e 3600 segundos." |
| Confirmação de exclusão | "Os micro-passos também serão removidos. Esta ação não pode ser desfeita." |
| Modo criança sem atividades | "Nenhuma atividade cadastrada. Peça a um adulto para preparar a rotina." |
| Erro de conclusão | "Não foi possível concluir a atividade. Tente novamente." |

Evitar:

- "Ops! Algo deu errado."
- "Você esqueceu de preencher."
- "Clique aqui!!"
- "Vamos lá, você consegue!"
- "Bebê", "docinho", "estrelinha" e similares.

---

## 10. Implementação

### 10.1 Arquivo único de CSS

Todo o estilo fica em `assets/css/estilo.css`, organizado nesta ordem:

1. Reset curto e `box-sizing`.
2. Tokens em `:root`.
3. Base: `body`, tipografia, links, foco.
4. Layout: contêiner, cabeçalho, rodapé, grades.
5. Componentes: botões, campos, cartões, mensagens, progresso, timer.
6. Utilitários: `.visualmente-oculto`, `.quebra-linha`.
7. Media queries mobile-first.

### 10.2 Convenções

- Classes em português e `snake_case` ou BEM simples:
  - `.botao`, `.botao--primario`, `.botao--perigo`;
  - `.cartao`, `.cartao-atividade`;
  - `.campo`, `.campo--erro`;
  - `.mensagem`, `.mensagem--sucesso`;
  - `.timer`, `.progresso`, `.passo`.
- Estados preferencialmente por atributo:
  - `[aria-invalid="true"]`;
  - `[disabled]`;
  - `[aria-current="step"]`.
- Não usar frameworks, CDN, Bootstrap, Tailwind, jQuery ou bibliotecas de ícones.
- Não usar estilo inline para lógica de negócio.
- Não usar `onclick` inline.
- JavaScript apenas em `assets/js/atividade_form.js` e `assets/js/timer.js`.
- Não criar etapa de build.

### 10.3 Exemplo de base

```css
*,
*::before,
*::after {
  box-sizing: border-box;
}

body {
  margin: 0;
  background: var(--cor-fundo);
  color: var(--cor-texto);
  font-family: var(--fonte-base);
  font-size: var(--texto-sm);
  line-height: 1.5;
}

:focus-visible {
  outline: 3px solid var(--cor-foco);
  outline-offset: 3px;
}

.botao {
  min-height: 44px;
  padding: var(--esp-3) var(--esp-5);
  border: 1px solid transparent;
  border-radius: 10px;
  font: inherit;
  font-weight: 600;
  cursor: pointer;
}

.botao--primario {
  background: var(--cor-primaria);
  border-color: var(--cor-primaria);
  color: #fff;
}

.botao--primario:hover {
  background: var(--cor-primaria-escura);
}

@media (min-width: 768px) {
  .conteudo {
    max-width: 1040px;
    margin-inline: auto;
    padding-inline: var(--esp-5);
  }
}
```

### 10.4 Regras de ouro

- A ação principal deve ser reconhecível sem ler a tela inteira.
- Nenhum botão crítico pode depender de hover.
- Nenhum texto essencial pode ficar escondido atrás de ícone.
- O modo criança não pode exibir controles de edição.
- O timer não pode emitir som.
- O layout não pode "quebrar" com título longo, texto com `<script>` ou 320 px de largura.

---

## 11. Checklist de QA visual

Antes de considerar uma tela pronta:

- [ ] Abre em 320 px sem rolagem horizontal.
- [ ] Funciona em 768 px (tablet) e 1024 px (computador).
- [ ] A ação principal é óbvia e tem pelo menos 44 px de altura.
- [ ] Todos os campos têm rótulo visível.
- [ ] Erros aparecem junto ao campo e há resumo no topo quando necessário.
- [ ] O estado vazio explica o que fazer.
- [ ] O estado "tudo concluído" é claro e tem saída.
- [ ] A confirmação de exclusão é explícita e não usa `confirm()`.
- [ ] Nenhum status depende apenas de cor.
- [ ] Nenhuma tela tem áudio.
- [ ] O timer é legível e não fica negativo.
- [ ] O foco do teclado é visível em todos os controles.
- [ ] Contraste conferido nos textos e botões.
- [ ] Textos longos quebram linha sem sobrepor botões.
- [ ] O layout funciona com zoom de 200%.
- [ ] `prefers-reduced-motion` é respeitado.
- [ ] Não há `onclick` inline, biblioteca externa ou estilo em CDN.
- [ ] O modo criança não mostra criar, editar ou excluir.
- [ ] O botão **Sair** (logout) não aparece no modo criança.
- [ ] "Sair do modo criança" é a única saída explícita do modo criança.
- [ ] Páginas protegidas redirecionam para login quando não há sessão.
- [ ] Páginas públicas (login, quem-somos, como-chegar) abrem sem login.
- [ ] Login com sucesso leva ao painel.
