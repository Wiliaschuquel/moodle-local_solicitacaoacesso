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

// Library callbacks for local_solicitacaoacesso.

defined('MOODLE_INTERNAL') || die();

/**
 * Injects a "Solicitar acesso" link into the login page.
 *
 * On Moodle 4.1 the string returned by before_footer callbacks is appended to
 * the page output, so we return a small script that inserts the link into the
 * login form regardless of the active theme's markup.
 *
 * @return string HTML to append (empty string when not applicable).
 */
function local_solicitacaoacesso_before_footer() {
    global $PAGE;

    if (!get_config('local_solicitacaoacesso', 'enabled')) {
        return '';
    }

    // Only on the login page.
    if ($PAGE->pagetype !== 'login-index') {
        return '';
    }

    $url = (new moodle_url('/local/solicitacaoacesso/index.php'))->out(false);
    $label = get_string('requestaccess', 'local_solicitacaoacesso');

    $jsurl = json_encode($url);
    $jslabel = json_encode($label);

    $js = <<<JS
(function() {
    function inject() {
        if (document.getElementById('local-solicitacaoacesso-link')) {
            return;
        }
        var form = document.querySelector('form#login')
            || document.querySelector('.login-form')
            || document.querySelector('#region-main form')
            || document.querySelector('#page-login-index form');
        if (!form) {
            return;
        }
        var link = document.createElement('a');
        link.id = 'local-solicitacaoacesso-link';
        link.href = {$jsurl};
        link.textContent = {$jslabel};
        link.className = 'btn btn-secondary btn-block';
        link.style.display = 'block';
        link.style.width = '100%';
        link.style.marginTop = '1rem';
        link.style.textAlign = 'center';
        form.appendChild(link);
    }
    if (document.readyState !== 'loading') {
        inject();
    } else {
        document.addEventListener('DOMContentLoaded', inject);
    }
})();
JS;

    return html_writer::script($js);
}
