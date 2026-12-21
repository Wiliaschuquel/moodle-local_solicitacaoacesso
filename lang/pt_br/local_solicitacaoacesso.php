<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * @package    local_solicitacaoacesso
 * @copyright  2026 wschuquel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Strings em português do Brasil para local_solicitacaoacesso.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Solicitação de acesso';

// Capacidade.
$string['solicitacaoacesso:manage'] = 'Gerenciar solicitações de acesso';

// Link de login / página pública.
$string['requestaccess'] = 'Solicitar acesso';
$string['signupintro'] = 'Preencha seus dados abaixo para solicitar uma conta. Um administrador irá analisar sua solicitação.';
$string['submitrequest'] = 'Enviar solicitação';
$string['request_submitted'] = 'Sua solicitação foi enviada. Você receberá um e-mail assim que ela for analisada.';
$string['backtologin'] = 'Voltar para o login';
$string['alreadyloggedin'] = 'Você já está autenticado.';
$string['featuredisabled'] = 'O recurso de solicitação de acesso está desativado no momento.';

// Campos / validação.
$string['workplace'] = 'Local de trabalho';
$string['invalidemail'] = 'Informe um endereço de e-mail válido.';
$string['emailexists'] = 'Já existe uma conta com este e-mail.';
$string['requestexists'] = 'Já existe uma solicitação pendente para este e-mail.';

// Definição de senha.
$string['setpassword'] = 'Defina sua senha';
$string['setpasswordintro'] = 'Escolha uma senha para concluir a configuração da sua conta.';
$string['tokeninvalid'] = 'Este link é inválido ou expirou. Entre em contato com o administrador.';
$string['passwordset'] = 'Sua senha foi definida. Agora você já pode entrar.';
$string['passwordsdiffer'] = 'As senhas não coincidem.';
$string['gotologin'] = 'Ir para o login';

// Painel de gerenciamento.
$string['managetitle'] = 'Solicitações de acesso';
$string['gotopanel'] = 'Abrir painel de solicitações';
$string['norequests'] = 'Não há solicitações para este filtro.';
$string['filter_pending'] = 'Pendentes';
$string['filter_approved'] = 'Aprovadas';
$string['filter_rejected'] = 'Recusadas';
$string['filter_all'] = 'Todas';
$string['status_pending'] = 'Pendente';
$string['status_approved'] = 'Aprovada';
$string['status_rejected'] = 'Recusada';
$string['approve'] = 'Aprovar';
$string['reject'] = 'Recusar';
$string['viewprofile'] = 'Ver perfil';
$string['alreadyprocessed'] = 'Esta solicitação já foi processada.';
$string['confirmapprove'] = 'Aprovar a solicitação de {$a->name} ({$a->email})? Uma conta será criada e um e-mail para definição de senha será enviado.';
$string['approved_done'] = 'A solicitação foi aprovada e o usuário foi notificado.';
$string['approvetitle'] = 'Aprovar solicitação';
$string['approvecourses'] = 'Cursos a liberar';
$string['approvecourses_help'] = 'Opcional. Selecione um ou mais cursos em que o aluno será inscrito (inscrição manual, como Estudante) ao aprovar. Deixe em branco para aprovar sem inscrever em nenhum curso.';

// Recusa.
$string['rejecttitle'] = 'Recusar solicitação';
$string['applicant'] = 'Solicitante';
$string['rejectreason'] = 'Motivo (opcional, incluído no e-mail)';
$string['confirmreject'] = 'Recusar solicitação';
$string['rejected_done'] = 'A solicitação foi recusada e o solicitante foi notificado.';

// Configurações.
$string['settings_general'] = 'Geral';
$string['setting_enabled'] = 'Ativar solicitações de acesso';
$string['setting_enabled_desc'] = 'Exibe o link "Solicitar acesso" na tela de login e habilita o formulário público de solicitação.';
$string['setting_notifyemails'] = 'E-mails de notificação';
$string['setting_notifyemails_desc'] = 'Endereços de e-mail que recebem o aviso de nova solicitação (um por linha ou separados por vírgula). Se ficar vazio, todos os administradores do site são notificados.';
$string['setting_cohort'] = 'Coorte';
$string['setting_cohort_desc'] = 'Usuários aprovados são adicionados automaticamente a esta coorte. Escolha "Nenhum" para não usar.';
$string['setting_tokenexpiry'] = 'Validade do link de definição de senha';
$string['setting_tokenexpiry_desc'] = 'Por quanto tempo o link de definição de senha do e-mail de aprovação continua válido.';
$string['settings_emails'] = 'Modelos de e-mail';
$string['placeholders_help'] = 'Marcadores disponíveis: {nome}, {sobrenome}, {nomecompleto}, {email}, {usuario}, {localtrabalho}, {linksenha}, {linklogin}, {painel}, {motivo}, {site}, {data}.';
$string['tpl_admin_subject'] = 'Aviso ao administrador — assunto';
$string['tpl_admin_body'] = 'Aviso ao administrador — corpo';
$string['tpl_approved_subject'] = 'E-mail de aprovação — assunto';
$string['tpl_approved_body'] = 'E-mail de aprovação — corpo';
$string['tpl_rejected_subject'] = 'E-mail de recusa — assunto';
$string['tpl_rejected_body'] = 'E-mail de recusa — corpo';

// Instalação.
$string['profilecategory'] = 'Informações adicionais';

// Privacidade.
$string['privacy:metadata:req'] = 'Informações sobre solicitações de criação de conta.';
$string['privacy:metadata:req:firstname'] = 'O nome informado na solicitação.';
$string['privacy:metadata:req:lastname'] = 'O sobrenome informado na solicitação.';
$string['privacy:metadata:req:email'] = 'O e-mail informado na solicitação.';
$string['privacy:metadata:req:workplace'] = 'O local de trabalho informado na solicitação.';
$string['privacy:metadata:req:country'] = 'O país selecionado na solicitação.';
$string['privacy:metadata:req:username'] = 'O nome de usuário gerado para a solicitação.';
$string['privacy:metadata:req:timecreated'] = 'A data em que a solicitação foi criada.';
