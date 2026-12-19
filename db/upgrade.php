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
 * Upgrade steps for local_runningtext.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute local_runningtext upgrade steps from the given old version.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_runningtext_upgrade($oldversion): bool {
    if ($oldversion < 2026122001) {
        if (get_config('local_runningtext', 'displayscope') === false) {
            $showonlogin = get_config('local_runningtext', 'showonlogin');
            $scope = ($showonlogin !== false && empty($showonlogin))
                ? \local_runningtext\banner::SCOPE_AUTHENTICATED
                : \local_runningtext\banner::SCOPE_ALL;
            set_config('displayscope', $scope, 'local_runningtext');
        }
        unset_config('showonlogin', 'local_runningtext');
        upgrade_plugin_savepoint(true, 2026122001, 'local', 'runningtext');
    }

    return true;
}
