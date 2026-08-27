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
 * Strings for component 'local_didactic_leakedpasswords'
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['auditlog'] = 'Leaked Passwords Audit Log';

$string['email_body'] = 'Email Notification Body';

$string['email_body_default'] = 'Hello {firstname} {lastname},

During a routine security audit on {sitename}, we detected that your current password matches a known list of leaked/compromised passwords on the internet.

To protect your account, your password has been reset to a new secure temporary password:

Username: {username}
Temporary Password: {newpassword}

Access Link: {link}

IMPORTANT INSTRUCTIONS:
1. Log in immediately using your username and the temporary password above.
2. Upon logging in, you will be required to create a new, secure password.
3. Choose a strong password that contains a mixture of letters, numbers, and symbols, and do not reuse passwords from other sites.

Best regards,
Security Team - {sitename}';


$string['email_body_desc'] = 'Template for the notification email. Available placeholders: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Email Notification Subject';

$string['email_subject_default'] = 'Security Alert: Your password has been updated on {sitename}';


$string['email_subject_desc'] = 'Subject line of the email notification sent to users whose password was reset.';

$string['enable_email_notifications'] = 'Enable Email Notifications';

$string['enable_email_notifications_desc'] = 'Enable or disable sending email notifications to users when their weak/leaked password is reset.';

$string['enable_task'] = 'Enable Password Audit';

$string['enable_task_desc'] = 'Enable or disable the scheduled task that checks users\' passwords against the list of leaked passwords.';

$string['export_excel'] = 'Export to Excel';

$string['export_filename'] = 'Weak_Passwords_Audit_Report_';

$string['filter_datefrom'] = 'From Date';

$string['filter_dateto'] = 'To Date';

$string['filter_reset'] = 'Clear Filters';

$string['filter_search'] = 'Filter';

$string['filter_user'] = 'User / Email';

$string['filter_user_placeholder'] = 'User or email...';

$string['leaked_passwords_list'] = 'Leaked Passwords List';

$string['leaked_passwords_list_desc'] = 'Enter one leaked password per line. The scheduled task will check active users\' passwords against this list.';


$string['log_email'] = 'Email';

$string['log_leakedpass'] = 'Leaked Password Match';

$string['log_status'] = 'Notification Status';

$string['log_timecreated'] = 'Date & Time';

$string['log_userid'] = 'User ID';

$string['log_username'] = 'Username';

$string['no_logs_found'] = 'No audit records found.';

$string['pluginname'] = 'Leaked Passwords Detection (Didactic)';

$string['task_check_leaked_passwords'] = 'Audit users for leaked passwords';


$string['privacy:metadata'] = 'The Leaked Passwords Detection plugin logs audit data about password resets to identify compromised accounts, but does not share or export this data externally.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Log table storing information about users whose passwords matched weak or leaked passwords and were reset.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'The email address of the affected user.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'The identifier of the log record.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'The weak or leaked password pattern that was detected.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'The notification delivery status (e.g. email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'The timestamp when the password reset and log entry were created.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'The ID of the user whose password was reset.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'The username of the affected account.';
