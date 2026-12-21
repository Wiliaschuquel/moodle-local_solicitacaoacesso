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

// Public page: request an account.

require(__DIR__ . '/../../config.php');

use local_solicitacaoacesso\form\signup_form;
use local_solicitacaoacesso\local\manager;

$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/solicitacaoacesso/index.php'));
$PAGE->set_pagelayout('login');
$PAGE->set_title(get_string('requestaccess', 'local_solicitacaoacesso'));
$PAGE->set_heading(get_string('requestaccess', 'local_solicitacaoacesso'));

$loginurl = new moodle_url('/login/index.php');

// Feature must be enabled.
if (!get_config('local_solicitacaoacesso', 'enabled')) {
    throw new moodle_exception('featuredisabled', 'local_solicitacaoacesso', $loginurl);
}

// Logged-in users don't need this page.
if (isloggedin() && !isguestuser()) {
    redirect(new moodle_url('/my/'), get_string('alreadyloggedin', 'local_solicitacaoacesso'), null,
        \core\output\notification::NOTIFY_INFO);
}

$mform = new signup_form();

if ($mform->is_cancelled()) {
    redirect($loginurl);
} else if ($data = $mform->get_data()) {
    manager::create_request($data);

    echo $OUTPUT->header();
    echo $OUTPUT->notification(get_string('request_submitted', 'local_solicitacaoacesso'),
        \core\output\notification::NOTIFY_SUCCESS);
    echo html_writer::div(
        html_writer::link($loginurl, get_string('backtologin', 'local_solicitacaoacesso'),
            ['class' => 'btn btn-primary']),
        'mt-3'
    );
    echo $OUTPUT->footer();
    exit;
}

echo $OUTPUT->header();
echo html_writer::tag('p', get_string('signupintro', 'local_solicitacaoacesso'));
$mform->display();
echo $OUTPUT->footer();
