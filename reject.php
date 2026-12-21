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

// Reject a request (with reason).

require(__DIR__ . '/../../config.php');

use local_solicitacaoacesso\form\reject_form;
use local_solicitacaoacesso\local\manager;

require_login();

$context = context_system::instance();
require_capability('local/solicitacaoacesso:manage', $context);

$id = required_param('id', PARAM_INT);

$request = $DB->get_record('local_solicitacaoacesso_req', ['id' => $id], '*', MUST_EXIST);

$manageurl = new moodle_url('/local/solicitacaoacesso/manage.php');

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/solicitacaoacesso/reject.php', ['id' => $id]));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('rejecttitle', 'local_solicitacaoacesso'));
$PAGE->set_heading(get_string('rejecttitle', 'local_solicitacaoacesso'));

if ((int) $request->status !== manager::STATUS_PENDING) {
    redirect($manageurl, get_string('alreadyprocessed', 'local_solicitacaoacesso'), null,
        \core\output\notification::NOTIFY_WARNING);
}

$applicant = s($request->firstname . ' ' . $request->lastname) . ' (' . s($request->email) . ')';
$mform = new reject_form(null, ['applicant' => $applicant]);
$mform->set_data(['id' => $id]);

if ($mform->is_cancelled()) {
    redirect($manageurl);
} else if ($data = $mform->get_data()) {
    require_sesskey();
    $reason = isset($data->reason) ? $data->reason : '';
    manager::reject_request($request, $USER->id, $reason);
    redirect($manageurl, get_string('rejected_done', 'local_solicitacaoacesso'), null,
        \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
$mform->display();
echo $OUTPUT->footer();
