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

// Admin panel: list and process access requests.

require(__DIR__ . '/../../config.php');

use local_solicitacaoacesso\local\manager;

require_login();

$context = context_system::instance();
require_capability('local/solicitacaoacesso:manage', $context);

$filter = optional_param('filter', 'pending', PARAM_ALPHA);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/solicitacaoacesso/manage.php', ['filter' => $filter]));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('managetitle', 'local_solicitacaoacesso'));
$PAGE->set_heading(get_string('managetitle', 'local_solicitacaoacesso'));

// Build query per filter.
$params = [];
$where = '';
switch ($filter) {
    case 'approved':
        $where = 'status = :status';
        $params['status'] = manager::STATUS_APPROVED;
        break;
    case 'rejected':
        $where = 'status = :status';
        $params['status'] = manager::STATUS_REJECTED;
        break;
    case 'all':
        $where = '';
        break;
    case 'pending':
    default:
        $filter = 'pending';
        $where = 'status = :status';
        $params['status'] = manager::STATUS_PENDING;
        break;
}

$requests = $DB->get_records_select('local_solicitacaoacesso_req', $where, $params, 'timecreated DESC');

echo $OUTPUT->header();

// Filter tabs.
$filters = ['pending', 'approved', 'rejected', 'all'];
$tabs = '';
foreach ($filters as $f) {
    $url = new moodle_url('/local/solicitacaoacesso/manage.php', ['filter' => $f]);
    $label = get_string('filter_' . $f, 'local_solicitacaoacesso');
    $class = ($f === $filter) ? 'btn btn-primary' : 'btn btn-secondary';
    $tabs .= html_writer::link($url, $label, ['class' => $class . ' mr-1']) . ' ';
}
echo html_writer::div($tabs, 'mb-3');

if (empty($requests)) {
    echo $OUTPUT->notification(get_string('norequests', 'local_solicitacaoacesso'),
        \core\output\notification::NOTIFY_INFO);
    echo $OUTPUT->footer();
    exit;
}

$countries = get_string_manager()->get_list_of_countries();

$table = new html_table();
$table->head = [
    get_string('fullname'),
    get_string('email'),
    get_string('workplace', 'local_solicitacaoacesso'),
    get_string('country'),
    get_string('username'),
    get_string('date'),
    get_string('status'),
    get_string('actions'),
];
$table->attributes['class'] = 'generaltable';

foreach ($requests as $req) {
    $countryname = '-';
    if (!empty($req->country)) {
        $countryname = isset($countries[$req->country]) ? $countries[$req->country] : $req->country;
    }

    $fullname = s($req->firstname . ' ' . $req->lastname);
    $actions = '';

    if ((int) $req->status === manager::STATUS_PENDING) {
        $approveurl = new moodle_url('/local/solicitacaoacesso/approve.php', [
            'id' => $req->id, 'sesskey' => sesskey(),
        ]);
        $rejecturl = new moodle_url('/local/solicitacaoacesso/reject.php', [
            'id' => $req->id, 'sesskey' => sesskey(),
        ]);
        $actions .= html_writer::link($approveurl, get_string('approve', 'local_solicitacaoacesso'),
            ['class' => 'btn btn-success btn-sm mr-1']);
        $actions .= html_writer::link($rejecturl, get_string('reject', 'local_solicitacaoacesso'),
            ['class' => 'btn btn-danger btn-sm']);
    } else if ((int) $req->status === manager::STATUS_APPROVED && $req->userid) {
        $userurl = new moodle_url('/user/profile.php', ['id' => $req->userid]);
        $actions = html_writer::link($userurl, get_string('viewprofile', 'local_solicitacaoacesso'),
            ['class' => 'btn btn-secondary btn-sm']);
    } else if ((int) $req->status === manager::STATUS_REJECTED && !empty($req->rejectreason)) {
        $actions = html_writer::tag('em', s($req->rejectreason));
    }

    $table->data[] = [
        $fullname,
        s($req->email),
        s($req->workplace),
        s($countryname),
        s($req->username),
        userdate($req->timecreated),
        manager::status_label($req->status),
        $actions,
    ];
}

echo html_writer::table($table);
echo $OUTPUT->footer();
