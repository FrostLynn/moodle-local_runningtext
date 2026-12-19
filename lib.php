<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Legacy callback fallback for local_runningtext.
 *
 * On Moodle 4.4+ / 5.x, the hook registered in db/hooks.php takes precedence and
 * Moodle automatically ignores this legacy callback without emitting deprecation warnings.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Legacy callback to inject the running text banner at the top of the page body.
 *
 * @return string
 */
function local_runningtext_before_standard_top_of_body_html(): string {
    return \local_runningtext\banner::render_html();
}
