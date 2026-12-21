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

// Admin settings for local_solicitacaoacesso.

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $settings = new admin_settingpage('local_solicitacaoacesso',
        get_string('pluginname', 'local_solicitacaoacesso'));
    $ADMIN->add('localplugins', $settings);

    // Link to the management panel.
    $manageurl = new moodle_url('/local/solicitacaoacesso/manage.php');
    $settings->add(new admin_setting_heading(
        'local_solicitacaoacesso/panellink',
        get_string('managetitle', 'local_solicitacaoacesso'),
        html_writer::link($manageurl, get_string('gotopanel', 'local_solicitacaoacesso'),
            ['class' => 'btn btn-primary'])
    ));

    // General settings.
    $settings->add(new admin_setting_heading(
        'local_solicitacaoacesso/generalheading',
        get_string('settings_general', 'local_solicitacaoacesso'),
        ''
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_solicitacaoacesso/enabled',
        get_string('setting_enabled', 'local_solicitacaoacesso'),
        get_string('setting_enabled_desc', 'local_solicitacaoacesso'),
        1
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_solicitacaoacesso/notifyemails',
        get_string('setting_notifyemails', 'local_solicitacaoacesso'),
        get_string('setting_notifyemails_desc', 'local_solicitacaoacesso'),
        '',
        PARAM_RAW,
        60,
        3
    ));

    // Cohort selector.
    $cohortoptions = [0 => get_string('none')];
    try {
        $cohorts = $DB->get_records('cohort', null, 'name ASC', 'id, name');
        foreach ($cohorts as $cohort) {
            $cohortoptions[$cohort->id] = format_string($cohort->name);
        }
    } catch (\Exception $e) {
        // Table might not be ready during first install; ignore.
        $cohorts = [];
    }
    $settings->add(new admin_setting_configselect(
        'local_solicitacaoacesso/cohortid',
        get_string('setting_cohort', 'local_solicitacaoacesso'),
        get_string('setting_cohort_desc', 'local_solicitacaoacesso'),
        0,
        $cohortoptions
    ));

    $settings->add(new admin_setting_configduration(
        'local_solicitacaoacesso/tokenexpiry',
        get_string('setting_tokenexpiry', 'local_solicitacaoacesso'),
        get_string('setting_tokenexpiry_desc', 'local_solicitacaoacesso'),
        WEEKSECS
    ));

    // Placeholders help.
    $settings->add(new admin_setting_heading(
        'local_solicitacaoacesso/emailsheading',
        get_string('settings_emails', 'local_solicitacaoacesso'),
        get_string('placeholders_help', 'local_solicitacaoacesso')
    ));

    // ------- Default templates (Portuguese). -------
    $defadminsubjectpt = 'Nova solicitação de acesso: {nomecompleto}';
    $defadminbodypt = "Uma nova solicitação de acesso foi recebida.\n\n"
        . "Nome: {nomecompleto}\nE-mail: {email}\nLocal de trabalho: {localtrabalho}\n"
        . "Usuário sugerido: {usuario}\nData: {data}\n\n"
        . "Acesse o painel para aprovar ou recusar:\n{painel}\n";

    $defapprovedsubjectpt = 'Seu acesso a {site} foi liberado';
    $defapprovedbodypt = "Olá {nome},\n\n"
        . "Sua solicitação de acesso foi aprovada.\n\n"
        . "Usuário: {usuario}\n\n"
        . "Para definir sua senha e acessar a plataforma, clique no link abaixo:\n{linksenha}\n\n"
        . "Depois de definir a senha, acesse em:\n{linklogin}\n\n"
        . "Atenciosamente,\n{site}\n";

    $defrejectedsubjectpt = 'Sua solicitação de acesso a {site}';
    $defrejectedbodypt = "Olá {nome},\n\n"
        . "Infelizmente sua solicitação de acesso não pôde ser aprovada neste momento.\n\n"
        . "{motivo}\n\n"
        . "Atenciosamente,\n{site}\n";

    // ------- Default templates (English). -------
    $defadminsubjecten = 'New access request: {nomecompleto}';
    $defadminbodyen = "A new access request has been received.\n\n"
        . "Name: {nomecompleto}\nEmail: {email}\nWorkplace: {localtrabalho}\n"
        . "Suggested username: {usuario}\nDate: {data}\n\n"
        . "Open the panel to approve or reject:\n{painel}\n";

    $defapprovedsubjecten = 'Your access to {site} has been granted';
    $defapprovedbodyen = "Hello {nome},\n\n"
        . "Your access request has been approved.\n\n"
        . "Username: {usuario}\n\n"
        . "To set your password and access the platform, click the link below:\n{linksenha}\n\n"
        . "Once your password is set, log in at:\n{linklogin}\n\n"
        . "Best regards,\n{site}\n";

    $defrejectedsubjecten = 'Your access request to {site}';
    $defrejectedbodyen = "Hello {nome},\n\n"
        . "Unfortunately your access request could not be approved at this time.\n\n"
        . "{motivo}\n\n"
        . "Best regards,\n{site}\n";

    $templates = [
        // key => [default subject, default body].
        'admin'    => [$defadminsubjectpt, $defadminbodypt, $defadminsubjecten, $defadminbodyen],
        'approved' => [$defapprovedsubjectpt, $defapprovedbodypt, $defapprovedsubjecten, $defapprovedbodyen],
        'rejected' => [$defrejectedsubjectpt, $defrejectedbodypt, $defrejectedsubjecten, $defrejectedbodyen],
    ];

    foreach ($templates as $key => $defs) {
        foreach (['pt', 'en'] as $i => $langsuffix) {
            $subjectdefault = ($langsuffix === 'pt') ? $defs[0] : $defs[2];
            $bodydefault = ($langsuffix === 'pt') ? $defs[1] : $defs[3];

            $settings->add(new admin_setting_configtext(
                'local_solicitacaoacesso/' . $key . '_subject_' . $langsuffix,
                get_string('tpl_' . $key . '_subject', 'local_solicitacaoacesso') . ' (' . strtoupper($langsuffix) . ')',
                '',
                $subjectdefault,
                PARAM_TEXT,
                60
            ));

            $settings->add(new admin_setting_configtextarea(
                'local_solicitacaoacesso/' . $key . '_body_' . $langsuffix,
                get_string('tpl_' . $key . '_body', 'local_solicitacaoacesso') . ' (' . strtoupper($langsuffix) . ')',
                '',
                $bodydefault,
                PARAM_RAW,
                60,
                10
            ));
        }
    }
}
