# Solicitação de Acesso (local_solicitacaoacesso)

Plugin local do Moodle que adiciona um fluxo de **solicitação de conta** a partir
da tela de login: o visitante preenche um formulário, o administrador aprova ou
recusa, e o novo usuário recebe um e-mail com um link para **definir a própria senha**.

- **Compatibilidade:** Moodle 4.1 (LTS) — PHP 7.4 a 8.1.
- **Idiomas:** Português (pt_br) e Inglês (en). O e-mail ao aluno usa o idioma
  escolhido na tela de cadastro.

## Fluxo

1. Na tela de login aparece o link **"Solicitar acesso"**.
2. O visitante informa nome, sobrenome, e-mail, local de trabalho e país.
   O nome de usuário é gerado automaticamente a partir do e-mail.
3. Os administradores (ou a lista de e-mails configurada) recebem um aviso.
4. No painel, o administrador **aprova** ou **recusa** (com motivo). Na tela de
   aprovação há um campo de **busca de cursos** (seleção múltipla, opcional)
   para já liberar o acesso aos cursos escolhidos.
5. Ao aprovar: a conta é criada, o aluno é inscrito nos **cursos selecionados**
   (inscrição manual, como Estudante), é (opcionalmente) inscrito em uma
   coorte, e recebe um e-mail com o link para definir a senha.
6. Ao recusar: o aluno recebe um e-mail com o motivo. Nenhuma conta é criada.

Nenhuma conta é criada antes da aprovação, e nenhuma senha em texto puro é
enviada por e-mail — o aluno define a própria senha por meio de um link com
validade configurável.

## Instalação

1. Copie a pasta `solicitacaoacesso` para `SEU_MOODLE/local/`.
   (O caminho final deve ser `local/solicitacaoacesso/version.php`.)
2. Acesse como administrador — o Moodle detecta o plugin e pede para atualizar
   o banco de dados. Confirme.
3. Na instalação, o plugin cria automaticamente o campo de perfil
   **"Local de trabalho"** (`localtrabalho`), caso ainda não exista.

Alternativamente, instale pelo próprio Moodle em
*Administração do site → Plugins → Instalar plugins* enviando o arquivo `.zip`.

## Configuração

*Administração do site → Plugins → Plugins locais → Solicitação de acesso*

- **Ativar solicitações de acesso** — liga/desliga o link e o formulário.
- **E-mails de notificação** — quem recebe o aviso de nova solicitação
  (um por linha; se vazio, todos os administradores).
- **Coorte** — coorte em que os aprovados são inscritos automaticamente.
- **Validade do link de definição de senha** — padrão: 7 dias.
- **Modelos de e-mail** — assunto e corpo dos 3 e-mails (aviso ao admin,
  aprovação, recusa), em PT e EN, com marcadores substituíveis.

### Marcadores disponíveis nos e-mails

`{nome}` `{sobrenome}` `{nomecompleto}` `{email}` `{usuario}`
`{localtrabalho}` `{linksenha}` `{linklogin}` `{painel}` `{motivo}`
`{site}` `{data}`

## Permissões

O acesso ao painel é controlado pela capacidade
`local/solicitacaoacesso:manage`, concedida por padrão apenas a
administradores do site. Pode ser atribuída a outros papéis, se desejado.

## Observações

- O Moodle 4.1 chegou ao fim do suporte de segurança em 08/12/2025; use esta
  versão de forma consciente em um ambiente específico.
- O painel de privacidade cobre os dados vinculados a contas já criadas.
  Solicitações pendentes/recusadas (sem conta) são gerenciadas pelo painel.

## Histórico de versões

| Versão | Mudanças |
| --- | --- |
| 1.2.1 | O país aparece no painel de solicitações e na tela de aprovação. |
| 1.2.0 | Campo **País** no formulário de solicitação (nova coluna `country`, adicionada no upgrade). |
| 1.1.1 | A tela de aprovação ganhou a busca de cursos, e o aluno já é inscrito nos cursos escolhidos ao aprovar. |
| 1.0.0 | Primeira versão: solicitação, aprovação ou recusa e link para definir a senha. |

Os ZIPs de cada versão estão nas [releases](../../releases).
