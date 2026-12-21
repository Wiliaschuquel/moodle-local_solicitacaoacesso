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

// This file is part of the local_solicitacaoacesso plugin for Moodle.
//
// Plugin: Solicitação de Acesso
// Target: Moodle 4.1 (LTS) — PHP 7.4 to 8.1.

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_solicitacaoacesso';
$plugin->version   = 2026100700;      // AAAAMMDDXX.
$plugin->requires  = 2022112800;      // Moodle 4.1.0 (MOODLE_401_STABLE).
$plugin->maturity  = MATURITY_STABLE;
$plugin->release   = '1.2.0';
