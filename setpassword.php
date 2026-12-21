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

// Public page: set the account password using the emailed token.

require(__DIR__ . '/../../config.php');

use local_solicitacaoacesso\form\setpassword_form;
use local_solicitacaoacesso\local\manager;

// Use optional_param so that a missing token shows the friendly "invalid link"
// message below instead of a raw Moodle error page.
$token = optional_param('token', '', PARAM_ALPHANUM);

$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/solicitacaoacesso/setpassword.php', ['token' => $token]));
$PAGE->set_pagelayout('login');
$PAGE->set_title(get_string('setpassword', 'local_solicitacaoacesso'));
$PAGE->set_heading(get_string('setpassword', 'local_solicitacaoacesso'));

$loginurl = new moodle_url('/login/index.php');

$request = manager::get_request_by_token($token);

if (!$request) {
    echo $OUTPUT->header();
    echo $OUTPUT->notification(get_string('tokeninvalid', 'local_solicitacaoacesso'),
        \core\output\notification::NOTIFY_ERROR);
    echo html_writer::link($loginurl, get_string('backtologin', 'local_solicitacaoacesso'),
        ['class' => 'btn btn-secondary']);
    echo $OUTPUT->footer();
    exit;
}

$mform = new setpassword_form(null, ['username' => $request->username]);
$mform->set_data(['token' => $token]);

if ($mform->is_cancelled()) {
    redirect($loginurl);
} else if ($data = $mform->get_data()) {
    manager::set_password_from_token($request, $data->password);

    echo $OUTPUT->header();
    echo $OUTPUT->notification(get_string('passwordset', 'local_solicitacaoacesso'),
        \core\output\notification::NOTIFY_SUCCESS);
    echo html_writer::link($loginurl, get_string('gotologin', 'local_solicitacaoacesso'),
        ['class' => 'btn btn-primary']);
    echo $OUTPUT->footer();
    exit;
}

echo $OUTPUT->header();
echo html_writer::tag('p', get_string('setpasswordintro', 'local_solicitacaoacesso'));
$mform->display();
echo $OUTPUT->footer();
