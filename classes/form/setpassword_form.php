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
 * Form for the student to set their own password via the token link.
 */
class setpassword_form extends \moodleform {

    /**
     * Form definition.
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'token');
        $mform->setType('token', PARAM_ALPHANUM);

        $mform->addElement('static', 'usernamedisplay', get_string('username'), $this->_customdata['username']);

        $mform->addElement('passwordunmask', 'password', get_string('newpassword'));
        $mform->setType('password', PARAM_RAW);
        $mform->addRule('password', get_string('required'), 'required', null, 'client');

        $mform->addElement('passwordunmask', 'password2', get_string('newpassword') . ' (' . get_string('confirm') . ')');
        $mform->setType('password2', PARAM_RAW);
        $mform->addRule('password2', get_string('required'), 'required', null, 'client');

        $this->add_action_buttons(false, get_string('savechanges'));
    }

    /**
     * Validation: passwords match and comply with the site policy.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        if ($data['password'] !== $data['password2']) {
            $errors['password2'] = get_string('passwordsdiffer', 'local_solicitacaoacesso');
            return $errors;
        }

        $errmsg = '';
        if (!check_password_policy($data['password'], $errmsg)) {
            $errors['password'] = $errmsg;
        }

        return $errors;
    }
}
