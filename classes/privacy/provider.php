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

namespace local_solicitacaoacesso\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use context;
use context_system;

/**
 * Privacy provider.
 *
 * Handles data linked to a created account (userid). Pending/rejected requests
 * that never resulted in an account are keyed only by email and are managed by
 * administrators through the plugin panel.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\core_userlist_provider {

    /**
     * Describe the personal data stored by this plugin.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_solicitacaoacesso_req',
            [
                'firstname'   => 'privacy:metadata:req:firstname',
                'lastname'    => 'privacy:metadata:req:lastname',
                'email'       => 'privacy:metadata:req:email',
                'workplace'   => 'privacy:metadata:req:workplace',
                'country'     => 'privacy:metadata:req:country',
                'username'    => 'privacy:metadata:req:username',
                'timecreated' => 'privacy:metadata:req:timecreated',
            ],
            'privacy:metadata:req'
        );
        return $collection;
    }

    /**
     * Contexts containing data for a user.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        global $DB;
        $contextlist = new contextlist();
        if ($DB->record_exists('local_solicitacaoacesso_req', ['userid' => $userid])) {
            $contextlist->add_system_context();
        }
        return $contextlist;
    }

    /**
     * Users within a context.
     *
     * @param userlist $userlist
     * @return void
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();
        if (!$context instanceof context_system) {
            return;
        }
        $sql = "SELECT userid FROM {local_solicitacaoacesso_req} WHERE userid > 0";
        $userlist->add_from_sql('userid', $sql, []);
    }

    /**
     * Export data for the approved contexts.
     *
     * @param approved_contextlist $contextlist
     * @return void
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        $user = $contextlist->get_user();
        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof context_system) {
                continue;
            }
            $records = $DB->get_records('local_solicitacaoacesso_req', ['userid' => $user->id]);
            foreach ($records as $record) {
                $data = (object) [
                    'firstname'   => $record->firstname,
                    'lastname'    => $record->lastname,
                    'email'       => $record->email,
                    'workplace'   => $record->workplace,
                    'country'     => $record->country,
                    'username'    => $record->username,
                    'timecreated' => \core_privacy\local\request\transform::datetime($record->timecreated),
                ];
                writer::with_context($context)->export_data(
                    [get_string('pluginname', 'local_solicitacaoacesso'), $record->id],
                    $data
                );
            }
        }
    }

    /**
     * Delete all data in a context.
     *
     * @param context $context
     * @return void
     */
    public static function delete_data_for_all_users_in_context(context $context) {
        global $DB;
        if ($context instanceof context_system) {
            $DB->delete_records_select('local_solicitacaoacesso_req', 'userid > 0');
        }
    }

    /**
     * Delete data for one user across contexts.
     *
     * @param approved_contextlist $contextlist
     * @return void
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;
        $user = $contextlist->get_user();
        foreach ($contextlist->get_contexts() as $context) {
            if ($context instanceof context_system) {
                $DB->delete_records('local_solicitacaoacesso_req', ['userid' => $user->id]);
            }
        }
    }

    /**
     * Delete data for a set of users in a context.
     *
     * @param approved_userlist $userlist
     * @return void
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;
        $context = $userlist->get_context();
        if (!$context instanceof context_system) {
            return;
        }
        $userids = $userlist->get_userids();
        if (empty($userids)) {
            return;
        }
        list($insql, $inparams) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('local_solicitacaoacesso_req', "userid $insql", $inparams);
    }
}
