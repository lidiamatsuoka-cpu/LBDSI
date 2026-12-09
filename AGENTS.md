# AGENTS.md — Regras do projeto

Projeto: **Primeiro Passo** — MVP descrito em `PRODUCT.md.txt` e planejado em `PLANO.md`.

Leia os dois arquivos antes de escrever código. Este documento define o que pode ser usado, como o código deve ser escrito, como proteger segredos e como testar.

> **Etapa atual:** apenas planejamento. Não implemente funcionalidades até o plano ser revisado. Quando a implementação começar, siga `PLANO.md` uma tarefa por vez.

---

## 1. Fluxo de trabalho

1. Leia `PRODUCT.md.txt` e `PLANO.md`.
2. Pegue a **primeira tarefa não marcada** do plano.
3. Implemente somente o necessário para essa tarefa.
4. Rode o lint e a verificação descrita na tarefa.
5. Marque o checkbox apenas se a verificação passar.
6. Faça um commit pequeno, com mensagem clara.
7. Informe o que mudou e o que foi testado.

Regras:

- Não pule fases: F1 → F2 → F3 → F4 → F5.
- Não implemente itens de "futuro" ou "fora de escopo" do `PRODUCT.md.txt`.
- Não altere `PRODUCT.md.txt` nem este arquivo sem pedir.
- Não misture refatorações grandes com a tarefa atual.
- Em caso de dúvida sobre regra de negócio, registre a dúvida e pergunte antes de inventar.

---

## 2. Tecnologias permitidas

| Camada | Permitido |
|---|---|
| Servidor | PHP **8.2** do XAMPP, sem framework |
| Banco | MySQL/MariaDB **10.4** via **PDO** |
| SQL | Prepared statements, InnoDB, `utf8mb4` |
| Front-end | HTML5, CSS3 e JavaScript puro |
| CSS | Um único `assets/css/estilo.css` |
| JS | Arquivos em `assets/js/`, sem etapa de build |
| Ícones | Emojis de uma lista fixa |
| Ambiente | Apache + MySQL do XAMPP, phpMyAdmin para inspeção |
| Versionamento | Git e GitHub |

### Não permitido

- Frameworks PHP (Laravel, Symfony, CodeIgniter etc.).
- Composer, npm, bundlers ou qualquer build.
- jQuery, React, Vue, Bootstrap, Tailwind ou bibliotecas via CDN.
- `mysqli` ou funções `mysql_*`; use sempre PDO.
- Áudio, fala, alarmes ou qualquer som (contraindicação por DPA).
- APIs externas, WebSocket, sincronização em tempo real ou offline.
- Aplicativo mobile nativo.
- PIN, reset diário, histórico, relatório, recuperação de senha ou compartilhamento de rotina nesta versão.
- Upload de imagens ou arquivos.
- Cadastro de terapeuta pela interface; o terapeuta é criado por script/CLI.

---

## 3. Estrutura e responsabilidades

A estrutura completa está na seção 2 de `PLANO.md`. Regras:

- **Páginas na raiz** (`login.php`, `painel.php`, `atividade_form.php`, `modo_crianca.php`): exibem HTML e formulários; toda escrita é enviada para `acoes/`.
- **`acoes/`**: só aceitam **POST**, não renderizam HTML, validam CSRF e terminam com redirect (padrão PRG).
- **`includes/`**: código compartilhado. Toda página/ação começa com:
  ```php
  require __DIR__ . '/includes/iniciar.php';
  ```
  Ajuste o caminho relativo quando o arquivo estiver em `acoes/`.
- **`assets/`**: apenas CSS/JS estático. Nada de lógica de negócio.
- **`sql/` e `scripts/`**: instalação e criação de usuários. Não são acessíveis pelo navegador em produção.
- Não crie novas pastas ou padrões sem atualizar `PLANO.md`.

---

## 4. Convenções de código

### Idioma e nomes

- Textos da interface, mensagens e comentários: **português (pt-BR)**.
- Arquivos e pastas: `snake_case`, minúsculos, sem acentos e sem espaços.
- Tabelas e colunas: `snake_case`, em português (`usuarios`, `micro_passos`, `duracao_segundos`).
- Funções PHP: verbos em português (`exigir_login`, `buscar_atividade`, `salvar_atividade`).
- Variáveis: `$snake_case`.
- Constantes: `MAIUSCULAS_COM_UNDERLINE`.
- IDs e durações: inteiros; converta explicitamente com `(int)`.

### PHP

- Arquivos em UTF-8 sem BOM.
- Em arquivos só de PHP, **não feche** com `?>`.
- Não use `declare(strict_types=1)` no MVP; faça casts explícitos.
- Não use variáveis globais próprias; passe dados por parâmetros (as superglobais do PHP, como `$_SESSION` e `$_POST`, são permitidas).
- Toda página interna começa com `exigir_login()`.
- Toda escrita no banco usa transação quando envolver mais de uma tabela.
- Não exiba erros do banco ou stack traces ao usuário; registre no log e mostre mensagem amigável.
- Não confie em validação feita só no JavaScript.

### Banco e SQL

- Sempre **prepared statements** com parâmetros nomeados ou `?`.
- Toda consulta de atividade deve filtrar por `usuario_id` da sessão.
- Toda ação que recebe `id` pela URL deve confirmar `id` **e** `usuario_id`.
- Nunca monte SQL concatenando entrada do usuário.
- `ON DELETE CASCADE` em `micro_passos` em relação a `atividades`.
- Durações em segundos; formate como `MM:SS` apenas na exibição.
- `concluida` é `TINYINT(1)`, com valores `0` ou `1`.
- Não há filtro por data no MVP.

### HTML, CSS e JavaScript

- HTML semântico: `header`, `main`, `section`, `label` associado a cada campo.
- Não use placeholder como único rótulo.
- Escape **toda** saída dinâmica com `e()`:
  ```php
  function e(?string $texto): string {
      return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
  }
  ```
- Formulários de escrita: `method="post"` e token CSRF.
- Botões de ação destrutiva: confirmação explícita na interface.
- CSS mobile-first, uma única folha, contraste adequado e alvos de toque mínimos de 44px.
- JavaScript externo; usar `addEventListener`; nada de `onclick` inline.
- Timer baseado em `Date.now()` + timestamp final, exibido em texto `MM:SS`.
- Não use `alert()` para mensagens de negócio; use mensagens flash.
- Não use emoji como único indicador de status; combine com texto.

### Experiência e acessibilidade

- Interface sóbria, adequada a uma criança de 12 anos; não infantilizar.
- **Nenhum áudio** em nenhuma tela.
- Modo criança: apenas próxima atividade, passo atual, progresso, botão "Começar" e a ação explícita "Sair do modo criança".
- Modo criança não tem criar, editar nem excluir; o único caminho de volta é a ação explícita de sair.
- Mensagens de erro claras, em português, preservando os dados digitados.
- Estados vazios explicativos ("Nenhuma atividade cadastrada", "Tudo concluído").

---

## 5. Segurança e segredos

### Credenciais

- `includes/config.php` contém as credenciais locais e **não é versionado**.
- Versione apenas `includes/config.example.php`, com valores fictícios.
- Nunca coloque senha real, token, chave ou dado de criança em código, commit, print, log ou issue.
- A URL do remote **não pode conter token**. Verifique sem imprimir a credencial:
  ```powershell
  $u = git remote get-url origin
  if ($u -match 'ghp_|github_pat_|https://[^/@]+@') {
      'ATENÇÃO: credencial embutida na URL do remote'
  } else {
      'OK: remote sem credencial'
  }
  ```
- Se um token for exposto: revogue no GitHub, troque a URL do remote e verifique o histórico antes de continuar.

### Senhas e sessão

- Gravar senha somente com `password_hash($senha, PASSWORD_DEFAULT)`.
- Verificar com `password_verify`.
- Nunca registrar a senha digitada.
- Login inválido mostra mensagem genérica: "E-mail ou senha inválidos".
- Regenerar o ID da sessão no login com `session_regenerate_id(true)`.
- No logout, limpar `$_SESSION`, destruir a sessão e o cookie.
- Cookie de sessão com `HttpOnly` e `SameSite=Lax`; em produção, `Secure`.
- Não usar sessão para guardar dados sensíveis desnecessários.

### Formulários e autorização

- Token CSRF em **todo** POST, validado com `hash_equals`.
- Toda ação de escrita confirma que o registro pertence ao usuário logado.
- Não confie em campos ocultos para determinar o dono; use sempre a sessão.
- Não permita exclusão ou conclusão por GET.
- Valide no servidor: campos obrigatórios, tamanhos, duração entre 1 e 3600 segundos, pelo menos um micro-passo.
- Escape a saída para evitar XSS.
- Em produção: `display_errors=0`, HTTPS e permissões mínimas no banco.

---

## 6. Procedimento de testes

### Preparação

1. Iniciar **Apache** e **MySQL** no painel do XAMPP.
2. Copiar `includes/config.example.php` para `includes/config.php` e preencher os dados locais.
3. Importar `sql/schema.sql`.
4. Criar um usuário `pai` e um `terapeuta` com `scripts/criar_usuario.php`.
5. Abrir `http://localhost/controle/`.

Use apenas **dados fictícios** nos testes. Não use dados reais da criança.

### Antes de cada commit

```powershell
# 1. Lint de todos os arquivos PHP
Get-ChildItem -Recurse -Filter *.php | ForEach-Object {
    & C:\xampp\php\php.exe -l $_.FullName
}

# 2. Conferir que o config local não será commitado
git status --short
git check-ignore includes/config.php

# 3. Evitar espaços/quebras problemáticas no diff
git diff --check
```

O lint deve terminar sem `Parse error` ou `syntax error`. O `config.php` deve aparecer como ignorado e nunca no `git status` para commit.

### Matriz mínima de testes manuais

| Área | O que testar | Resultado esperado |
|---|---|---|
| F1 | Abrir `painel.php` sem sessão | Redireciona para o login |
| F1 | Login com senha errada | Erro genérico, sem sessão |
| F1 | Banco após criar usuário | `senha_hash` é hash, não texto puro |
| F2 | Criar atividade sem passo | Erro claro; nada é gravado |
| F2 | Criar com 2 passos | Atividade e passos aparecem na lista |
| F2 | Editar/excluir atividade | Alteração persiste; passos somem na exclusão |
| F2 | Segundo usuário tenta abrir atividade do primeiro | Bloqueado, sem vazar dados |
| F3 | Abrir modo criança | Sem botões de edição; sem áudio |
| F3 | Progresso com 0, 1 e 3 pendentes | "X de Y" correto; "Tudo concluído" no fim |
| F4 | Timer de 5 segundos | Conta até `00:00`, avança e conclui |
| F4 | Clique duplo em "Começar" | Apenas uma contagem |
| F4 | Aba em segundo plano | Sem tempo negativo; atraso tolerado |
| F5 | Marcar/desmarcar manualmente | Persiste após recarregar |
| F5 | Dois navegadores na mesma conta | Mesmo estado ao atualizar |
| Segurança | POST sem token CSRF | Recusado |
| Segurança | Texto `<script>alert(1)</script>` | Exibido como texto |
| Segurança | Login com `' OR 1=1 --` | Não autentica |
| Segurança | URL com `id` de outro usuário | Bloqueado |

### Testes por fase

- Ao concluir cada tarefa: rodar a verificação descrita nela.
- Ao concluir cada fase: rodar o checklist correspondente em `PRODUCT.md.txt` (F1–F5).
- Antes da entrega: rodar a matriz completa e o teste de instalação limpa.

### Teste do timer

- Criar uma atividade de teste com duração de **5 segundos** e outra de **30 segundos**.
- Confirmar que a tela mostra `00:05`, `00:04`... sem som.
- Recarregar no meio: o comportamento esperado no MVP é reiniciar a atividade no primeiro passo; isso deve estar documentado no README.
- Trocar de aba e voltar: o tempo pode atrasar, mas nunca pode ficar negativo.

### Limpeza

- Não deixar atividades ou usuários de teste na entrega final.
- Não commitar dumps do banco com dados reais.
- Se precisar recriar o banco de desenvolvimento:
  ```powershell
  Get-Content .\sql\schema.sql -Raw | C:\xampp\mysql\bin\mysql.exe -u root
  ```
  Isso apaga e recria apenas o banco local de desenvolvimento.

---

## 7. Definição de pronto

Uma tarefa está pronta quando:

- [ ] o código segue as regras deste arquivo;
- [ ] o lint passa;
- [ ] a verificação da tarefa foi executada e passou;
- [ ] nenhum segredo foi adicionado;
- [ ] nenhum item fora do escopo foi incluído;
- [ ] o checkbox foi marcado em `PLANO.md`;
- [ ] o commit é pequeno e descreve o que foi feito.

O projeto está pronto quando todas as tarefas de `PLANO.md` e todos os critérios de aceitação de `PRODUCT.md.txt` estiverem verificados.
