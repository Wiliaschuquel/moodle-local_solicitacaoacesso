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

use local_solicitacaoacesso\local\manager;

/**
 * Public form to request an account.
 */
class signup_form extends \moodleform {

    /**
     * Form definition.
     */
    protected function definition() {
        $mform = $this->_form;

        $mform->addElement('text', 'firstname', get_string('firstname'), ['size' => 40]);
        $mform->setType('firstname', PARAM_TEXT);
        $mform->addRule('firstname', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'lastname', get_string('lastname'), ['size' => 40]);
        $mform->setType('lastname', PARAM_TEXT);
        $mform->addRule('lastname', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'email', get_string('email'), ['size' => 40]);
        $mform->setType('email', PARAM_RAW_TRIMMED);
        $mform->addRule('email', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'workplace', get_string('workplace', 'local_solicitacaoacesso'),
            ['size' => 40, 'maxlength' => 255]);
        $mform->setType('workplace', PARAM_TEXT);
        $mform->addRule('workplace', get_string('required'), 'required', null, 'client');

        // Country: native Moodle list (already localised).
        $countries = get_string_manager()->get_list_of_countries();
        $countryoptions = ['' => get_string('selectacountry') . '...'] + $countries;
        $mform->addElement('select', 'country', get_string('country'), $countryoptions);
        $mform->setType('country', PARAM_ALPHA);
        $mform->addRule('country', get_string('required'), 'required', null, 'client');

        $this->add_action_buttons(true, get_string('submitrequest', 'local_solicitacaoacesso'));
    }

    /**
     * Server-side validation.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);

        $email = isset($data['email']) ? trim($data['email']) : '';

        if ($email === '' || !validate_email($email)) {
            $errors['email'] = get_string('invalidemail', 'local_solicitacaoacesso');
        } else if (manager::email_in_use($email)) {
            $errors['email'] = get_string('emailexists', 'local_solicitacaoacesso');
        } else if (manager::pending_request_exists($email)) {
            $errors['email'] = get_string('requestexists', 'local_solicitacaoacesso');
        }

        return $errors;
    }
}
