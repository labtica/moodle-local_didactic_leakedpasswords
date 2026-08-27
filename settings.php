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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Settings for the local_didactic_leakedpasswords plugin.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_didactic_leakedpasswords', get_string('pluginname', 'local_didactic_leakedpasswords'));

    // Enable / Disable Task.
    $settings->add(new admin_setting_configcheckbox(
        'local_didactic_leakedpasswords/enable_task',
        get_string('enable_task', 'local_didactic_leakedpasswords'),
        get_string('enable_task_desc', 'local_didactic_leakedpasswords'),
        1
    ));

    // Enable / Disable Email Notifications.
    $settings->add(new admin_setting_configcheckbox(
        'local_didactic_leakedpasswords/enable_email_notifications',
        get_string('enable_email_notifications', 'local_didactic_leakedpasswords'),
        get_string('enable_email_notifications_desc', 'local_didactic_leakedpasswords'),
        1
    ));

    // Leaked Passwords List (Textarea).
    $settings->add(new admin_setting_configtextarea(
        'local_didactic_leakedpasswords/leaked_passwords_list',
        get_string('leaked_passwords_list', 'local_didactic_leakedpasswords'),
        get_string('leaked_passwords_list_desc', 'local_didactic_leakedpasswords'),
        "",
        PARAM_RAW,
        60,
        12
    ));

    // Email Subject.
    $settings->add(new admin_setting_configtext(
        'local_didactic_leakedpasswords/email_subject',
        get_string('email_subject', 'local_didactic_leakedpasswords'),
        get_string('email_subject_desc', 'local_didactic_leakedpasswords'),
        get_string('email_subject_default', 'local_didactic_leakedpasswords'),
        PARAM_TEXT
    ));

    // Email Notification Body Template (HTML Editor).
    $settings->add(new admin_setting_confightmleditor(
        'local_didactic_leakedpasswords/email_body',
        get_string('email_body', 'local_didactic_leakedpasswords'),
        get_string('email_body_desc', 'local_didactic_leakedpasswords'),
        get_string('email_body_default', 'local_didactic_leakedpasswords'),
        PARAM_RAW
    ));

    $ADMIN->add('localplugins', $settings);

    // Add external audit log page as a child item under localplugins.
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_didactic_leakedpasswords_audit',
        get_string('auditlog', 'local_didactic_leakedpasswords'),
        new moodle_url('/local/didactic_leakedpasswords/index.php')
    ));
}
