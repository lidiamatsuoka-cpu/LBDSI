Aplicação web para ajudar pais e terapeutas a organizarem a rotina diária de uma criança autista de 12 anos com TDAH e DPA, com foco em **iniciar** as tarefas — não apenas listá-las.


## 1. Problema

Crianças autistas com TDAH frequentemente travam no **início** da tarefa: a criança "olha e não faz". Planejadores tradicionais (papel, agenda, apps genéricos) falham porque são estáticos e não puxam a criança para a ação.

O problema central deste produto é a **iniciação da tarefa**, não a transição entre tarefas nem o registro do que foi feito. A solução parte de duas hipóteses de design:

- Quebrar a atividade em **micro-passos curtos** reduz a barreira de início.

- Um **botão único e explícito de "Começar"** com timer visível destrava o primeiro passo.

Além disso, a criança tem **DPA (distúrbio do processamento auditivo)**, o que torna **áudio contraindicado**: a interface deve ser visual e silenciosa.


## 2. Público

### Usuários diretos

- **Pai / mãe / responsável** — cadastra e edita a rotina, abre o modo criança no tablet da criança, acompanha o progresso do dia.

- **Terapeuta** — cadastrado manualmente no banco; edita **a própria** rotina (cada conta tem a sua).

### Usuário indireto

- **Criança de 12 anos**, alfabetizada, reconhece imagens e pictogramas, com TDAH e DPA. **Não tem conta própria**: usa o tablet logado como pai, em modo criança.

### Contexto de uso

- Dispositivos: **celular dos pais** e **tablet da criança**.

- Acesso via navegador web; servidor PHP + MySQL.

- Interface sóbria, **sem áudio**, adequada a uma criança de 12 anos (não infantilizada).


## 3. Escopo

### 3.1 Essencial (MVP — 5 funcionalidades)

| \# | Funcionalidade | Descrição |
| - | - | - |
| **F1** | Autenticação de pai e terapeuta | Login com e-mail e senha; sessão protegida; logout. |
| **F2** | Criar e editar atividade com micro-passos | Atividade com título, ícone e 1+ micro-passos com duração; editar e excluir. |
| **F3** | Modo criança (visualização restrita) | Exibe apenas próxima atividade + primeiro micro-passo; sem botões de edição. |
| **F4** | Botão "Começar" com timer do micro-passo | Timer visível em texto, sem áudio; avança pelos micro-passos até concluir a atividade. |
| **F5** | Conclusão + progresso do dia | Marca atividade concluída; exibe "X de Y concluídas"; estado persiste entre dispositivos. |


### 3.2 Futuro (fora do MVP)

- PIN para sair do modo criança.

- Histórico por dia / relatório para o terapeuta.

- Recuperação de senha.

- Permissões distintas para pai vs. terapeuta (campo `papel` já existe).

- Tela de convite/cadastro de terapeuta pela interface.

- Reset automático da rotina a cada dia.

- Notificações/lembretes.

- Sincronização offline.

- Acessibilidade avançada / temas.

- **Compartilhar rotina entre contas** (pai e terapeuta editando a mesma rotina).

### 3.3 Fora de escopo (não fazer)

- Backend próprio de sincronização em tempo real além do MySQL.

- Aplicativo mobile nativo.

- Qualquer recurso de áudio (contraindicado por DPA).

### 3.4 Dependências entre funcionalidades


## 4. Regras

### 4.1 Autenticação e contas

- Todo acesso interno exige sessão autenticada; sem sessão, redireciona para o login.

- Senhas são armazenadas como hash (`password\_hash`), nunca em texto puro.

- A sessão é regenerada no login (`session\_regenerate\_id`).

- **Cada conta tem a sua própria rotina.** Consultas de atividades são sempre filtradas por `usuario\_id` da sessão.

- O **terapeuta é cadastrado manualmente** no banco (phpMyAdmin); não há tela de convite no MVP.

- O campo `papel` (`pai` / `terapeuta`) existe no banco, mas **não altera** **permissões** no MVP: ambos editam a própria rotina.

### 4.2 Atividades e micro-passos

- Toda atividade pertence a um usuário.

- Toda atividade tem ao menos **1 micro-passo**.

- Cada micro-passo tem texto e duração em segundos.

- Excluir uma atividade remove seus micro-passos (cascade).

- A ordem das atividades e dos micro-passos é definida pelo usuário.

### 4.3 Modo criança

- O modo criança é uma **visualização restrita** da conta do pai, acessada por parâmetro na URL.

- No modo criança **não há** botões de criar, editar ou excluir.

- **Não há áudio** em nenhuma tela.

- Sair do modo criança é uma ação explícita do adulto. *(PIN fica para* *versão futura.)*

### 4.4 Execução e conclusão

- O botão "Começar" dispara o timer do micro-passo atual.

- Ao fim do timer, avança ao próximo micro-passo.

- Ao concluir o último micro-passo, a atividade é marcada como concluída.

- O adulto pode marcar/desmarcar uma atividade manualmente.

- O estado de conclusão é compartilhado entre os dispositivos (via MySQL).

### 4.5 Limitações conhecidas (declarar no README)

- Qualquer pessoa com o tablet pode sair do modo criança e editar (sem PIN).

- Não há histórico por dia nem relatório — só o estado atual.

- Não há recuperação de senha nem bloqueio por tentativas.

- O timer pode atrasar com a aba em segundo plano (limitação do navegador).

- O desenho "sem áudio + micro-passos curtos" é **hipótese de design**, não prescrição clínica; deve ser validado com o terapeuta.


## 5. Critérios de aceitação (observáveis)

### F1 — Autenticação

- [ ] Com e-mail e senha corretos, o usuário entra na tela principal autenticado.

- [ ] Com e-mail ou senha incorretos, o sistema exibe erro e não autentica.

- [ ] Acessar qualquer página interna sem sessão redireciona para o login.

- [ ] "Sair" encerra a sessão; novo acesso interno volta ao login.

- [ ] No banco, a senha aparece como hash, nunca em texto puro.

### F2 — Atividades e micro-passos

- [ ] É possível criar atividade com título, ícone e ao menos 1 micro-passo.

- [ ] É possível adicionar, editar e remover micro-passos de uma atividade.

- [ ] É possível excluir uma atividade; seus micro-passos somem junto.

- [ ] Atividade sem micro-passo é recusada com mensagem clara.

- [ ] A atividade salva aparece na lista na ordem definida.

- [ ] **Logado como terapeuta, a lista não exibe atividades criadas pela conta do pai.**

### F3 — Modo criança

- [ ] No modo criança, a tela exibe apenas a próxima atividade pendente e o primeiro micro-passo em destaque.

- [ ] No modo criança não há botões de criar, editar ou excluir.

- [ ] O modo criança mostra quantas atividades faltam ("X de Y").

- [ ] Nenhuma tela do modo criança emite áudio.

### F4 — Começar + timer

- [ ] "Começar" dispara timer visível com a duração do micro-passo atual.

- [ ] Ao fim do timer, avança ao próximo micro-passo da mesma atividade.

- [ ] Ao concluir o último micro-passo, a atividade é marcada como concluída e a próxima pendente aparece.

- [ ] Sem atividade pendente, o botão exibe estado "tudo concluído".

- [ ] O timer é exibido em texto, sem áudio.

### F5 — Conclusão + progresso

- [ ] Concluir todos os micro-passos marca a atividade como concluída.

- [ ] A tela principal exibe "X de Y concluídas".

- [ ] O adulto pode marcar/desmarcar uma atividade manualmente.

- [ ] O estado de conclusão persiste após recarregar a página.

- [ ] O estado de conclusão é o mesmo no celular do pai e no tablet da criança.


## 6. Stack e entrega

- **Stack:** PHP + MySQL, PDO com prepared statements, HTML/CSS/JS puro.

- **Timer:** `setInterval` no navegador.

- **Prazo:** 1 mês, entrega individual.

- **Ordem de construção:** F1 → F2 → F3 → F4 → F5.


## 7. Decisões em aberto (registradas)

- **PIN para sair do modo criança** — desejável; entra só se sobrar tempo.

- **Compartilhar rotina entre contas** — hoje cada conta tem a sua; se na prática o terapeuta precisar editar a rotina do pai, vira funcionalidade futura.

- **Validação clínica do desenho** — conversa de 15 min com o terapeuta para confirmar "sem áudio" e "botão único destrava"; não bloqueia o desenvolvimento.

