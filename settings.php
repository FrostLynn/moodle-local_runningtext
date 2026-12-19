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
 * Plugin administration pages are defined here.
 *
 * @package    local_runningtext
 * @copyright  2026 FrostLynn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_runningtext', get_string('pluginname', 'local_runningtext'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_configcheckbox(
            'local_runningtext/enabled',
            get_string('setting_enabled', 'local_runningtext'),
            get_string('setting_enabled_desc', 'local_runningtext'),
            0
        ));

        $settings->add(new admin_setting_configtextarea(
            'local_runningtext/text',
            get_string('setting_text', 'local_runningtext'),
            get_string('setting_text_desc', 'local_runningtext'),
            '',
            PARAM_TEXT
        ));

        $settings->add(new admin_setting_configtext(
            'local_runningtext/separator',
            get_string('setting_separator', 'local_runningtext'),
            get_string('setting_separator_desc', 'local_runningtext'),
            '•',
            PARAM_TEXT,
            10
        ));

        $linksetting = new admin_setting_configtext(
            'local_runningtext/linkurl',
            get_string('setting_linkurl', 'local_runningtext'),
            get_string('setting_linkurl_desc', 'local_runningtext'),
            '',
            '/^\s*(?:|https?:\/\/[^\s<>"\'`]+|\/(?:[^\/\s<>"\'`][^\s<>"\'`]*)?)\s*$/',
            60
        );
        $linksetting->set_force_ltr(true);
        $settings->add($linksetting);

        $settings->add(new admin_setting_configcolourpicker(
            'local_runningtext/bgcolor',
            get_string('setting_bgcolor', 'local_runningtext'),
            get_string('setting_bgcolor_desc', 'local_runningtext'),
            '#c8102e'
        ));

        $settings->add(new admin_setting_configcolourpicker(
            'local_runningtext/textcolor',
            get_string('setting_textcolor', 'local_runningtext'),
            get_string('setting_textcolor_desc', 'local_runningtext'),
            '#ffffff'
        ));

        $speedsetting = new admin_setting_configtext(
            'local_runningtext/speed',
            get_string('setting_speed', 'local_runningtext'),
            get_string('setting_speed_desc', 'local_runningtext'),
            '25',
            '/^\s*(?:[5-9]|[1-9][0-9]|1[01][0-9]|120)\s*$/',
            5
        );
        $speedsetting->set_force_ltr(true);
        $settings->add($speedsetting);

        $settings->add(new admin_setting_configcheckbox(
            'local_runningtext/pauseonhover',
            get_string('setting_pauseonhover', 'local_runningtext'),
            get_string('setting_pauseonhover_desc', 'local_runningtext'),
            1
        ));

        $settings->add(new admin_setting_configselect(
            'local_runningtext/displayscope',
            get_string('setting_displayscope', 'local_runningtext'),
            get_string('setting_displayscope_desc', 'local_runningtext'),
            \local_runningtext\banner::DEFAULT_SCOPE,
            [
                \local_runningtext\banner::SCOPE_ALL => get_string('setting_displayscope_all', 'local_runningtext'),
                \local_runningtext\banner::SCOPE_LOGIN => get_string('setting_displayscope_login', 'local_runningtext'),
                \local_runningtext\banner::SCOPE_AUTHENTICATED => get_string(
                    'setting_displayscope_authenticated',
                    'local_runningtext'
                ),
            ]
        ));

        $settings->add(new admin_setting_configcheckbox(
            'local_runningtext/dismissible',
            get_string('setting_dismissible', 'local_runningtext'),
            get_string('setting_dismissible_desc', 'local_runningtext'),
            0
        ));
    }
}
