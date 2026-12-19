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
 * English language strings for local_runningtext.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Running Text Banner';
$string['bannerlabel'] = 'Site announcement';
$string['dismiss'] = 'Dismiss announcement';
$string['privacy:metadata'] = 'The Running Text Banner plugin does not store any personal data.';

$string['setting_enabled'] = 'Enable banner';
$string['setting_enabled_desc'] = 'Display the running text announcement banner at the top of Moodle pages.';

$string['setting_text'] = 'Running text';
$string['setting_text_desc'] = 'Enter the announcement text to scroll across the banner. Multiple lines are automatically joined using the separator below. HTML is escaped for safety.';

$string['setting_separator'] = 'Line separator';
$string['setting_separator_desc'] = 'Character or symbol placed between lines when multiple lines of text are entered (default: •).';

$string['setting_linkurl'] = 'Link URL (optional)';
$string['setting_linkurl_desc'] = 'Optional URL opened when users click the banner text. Accepts http://, https://, or a relative path starting with / (e.g. /course/view.php?id=2).';

$string['setting_bgcolor'] = 'Background colour';
$string['setting_bgcolor_desc'] = 'Banner background colour in hex format (default: #c8102e).';

$string['setting_textcolor'] = 'Text colour';
$string['setting_textcolor_desc'] = 'Banner text colour in hex format (default: #ffffff).';

$string['setting_speed'] = 'Scroll duration (seconds)';
$string['setting_speed_desc'] = 'Time in seconds for one complete scroll cycle (minimum 5, maximum 120, default 25). Smaller numbers scroll faster.';

$string['setting_pauseonhover'] = 'Pause on hover';
$string['setting_pauseonhover_desc'] = 'Pause the scrolling animation when the user hovers over or focuses the banner.';

$string['setting_displayscope'] = 'Display scope';
$string['setting_displayscope_desc'] = 'Choose which pages display the running text banner.';
$string['setting_displayscope_all'] = 'All pages (login and after login)';
$string['setting_displayscope_login'] = 'Login page only';
$string['setting_displayscope_authenticated'] = 'After login only (exclude login page)';

$string['setting_dismissible'] = 'Allow users to dismiss';
$string['setting_dismissible_desc'] = 'Show a close button so users can hide the current announcement for the remainder of their browser session.';
