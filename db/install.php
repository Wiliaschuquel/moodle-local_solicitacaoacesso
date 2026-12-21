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

// Runs once after the plugin tables are created.
// Creates the "Local de trabalho" custom user profile field.

defined('MOODLE_INTERNAL') || die();

/**
 * Post-installation procedure.
 */
function xmldb_local_solicitacaoacesso_install() {
    global $DB;

    $shortname = 'localtrabalho';

    // Do nothing if the field already exists.
    if ($DB->record_exists('user_info_field', ['shortname' => $shortname])) {
        return true;
    }

    // Ensure there is a category to attach the field to.
    $category = $DB->get_record('user_info_category', [], '*', IGNORE_MULTIPLE);
    if (!$category) {
        $category = new stdClass();
        $category->name = get_string('profilecategory', 'local_solicitacaoacesso');
        $category->sortorder = 1;
        $category->id = $DB->insert_record('user_info_category', $category);
    }

    $sortorder = (int) $DB->get_field('user_info_field', 'MAX(sortorder)', []);

    $field = new stdClass();
    $field->shortname         = $shortname;
    $field->name              = get_string('workplace', 'local_solicitacaoacesso');
    $field->datatype          = 'text';
    $field->description        = '';
    $field->descriptionformat = FORMAT_HTML;
    $field->categoryid        = $category->id;
    $field->sortorder         = $sortorder + 1;
    $field->required          = 0;
    $field->locked            = 0;
    $field->visible           = 2; // Visível para todos.
    $field->forceunique       = 0;
    $field->signup            = 0;
    $field->defaultdata       = '';
    $field->defaultdataformat = FORMAT_MOODLE;
    $field->param1            = 30;   // Tamanho de exibição.
    $field->param2            = 255;  // Tamanho máximo.
    $field->param3            = 0;    // Não é campo de senha.
    $field->param4            = '';
    $field->param5            = '';

    $DB->insert_record('user_info_field', $field);

    return true;
}
