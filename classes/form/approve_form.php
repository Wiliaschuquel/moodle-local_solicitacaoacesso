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

namespace local_solicitacaoacesso\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

/**
 * Approval form: lets the admin optionally pick one or more courses to grant
 * access to, before creating the account.
 */
class approve_form extends \moodleform {

    /**
     * Form definition.
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('static', 'applicant', get_string('applicant', 'local_solicitacaoacesso'),
            $this->_customdata['applicant']);

        if (!empty($this->_customdata['country'])) {
            $mform->addElement('static', 'countrydisplay', get_string('country'),
                $this->_customdata['country']);
        }

        // Native searchable course selector (autocomplete), multiple selection,
        // optional. Front page is excluded by default.
        $mform->addElement('course', 'courses',
            get_string('approvecourses', 'local_solicitacaoacesso'),
            ['multiple' => true]);
        $mform->addHelpButton('courses', 'approvecourses', 'local_solicitacaoacesso');

        $this->add_action_buttons(true, get_string('approve', 'local_solicitacaoacesso'));
    }
}
