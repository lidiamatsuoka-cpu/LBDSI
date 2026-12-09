# Protótipo visual — Primeiro Passo

Artefato de design da **Parte 2**. Representa, em HTML e CSS estáticos, as telas descritas em `../NAVEGACAO.md` com a linguagem visual de `../DESIGN.md`.

## Como abrir

Abra `index.html` no navegador. A galeria mostra cada tela em uma moldura de celular e, quando faz diferença, também em largura de computador.

Também é possível abrir uma tela isolada:

- `login.html`
- `painel.html`
- `atividade_form.html`
- `modo_crianca.html`

## Estados de exemplo

Os estados são alternados apenas por `?estado=` e um JavaScript de demonstração (`prototipo.js`). Nada é enviado ao servidor.

| Tela | Parâmetro | Estado |
|---|---|---|
| Login | `?estado=erro` | Credenciais inválidas, com e-mail preservado |
| Painel | `?estado=vazio` | Nenhuma atividade cadastrada |
| Painel | `?estado=excluir` | Confirmação inline de exclusão |
| Formulário | `?estado=editar` | Edição com três micro-passos preenchidos |
| Formulário | `?estado=erro` | Resumo de erro e campos inválidos |
| Modo criança | `?estado=andamento` | Timer em contagem e botão desabilitado |
| Modo criança | `?estado=tudo` | Tudo concluído |
| Modo criança | `?estado=vazio` | Nenhuma atividade cadastrada |

## Importante

- Isto **não é a implementação do produto**: não há PHP, banco, sessão, CSRF nem envio de dados.
- O CSS é próprio do protótipo e não substitui `assets/css/estilo.css`.
- O JavaScript apenas troca estados e preenche exemplos.
- A pasta `prototipo/` é um artefato de revisão e pode ser removida antes da entrega final.
