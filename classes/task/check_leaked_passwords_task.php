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
 * Scheduled task to audit user passwords against a list of leaked passwords.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_didactic_leakedpasswords\task;

/**
 * Scheduled task to audit user passwords against a list of leaked passwords.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class check_leaked_passwords_task extends \core\task\scheduled_task {
    /**
     * Get task name for admin display.
     *
     * @return string
     */
    public function get_name() {
        return get_string('task_check_leaked_passwords', 'local_didactic_leakedpasswords');
    }

    /**
     * Execute the task logic.
     */
    public function execute() {
        global $DB, $CFG;

        $enabled = get_config('local_didactic_leakedpasswords', 'enable_task');
        if (empty($enabled)) {
            mtrace('local_didactic_leakedpasswords: Task is currently disabled in plugin settings.');
            return;
        }

        $rawlist = get_config('local_didactic_leakedpasswords', 'leaked_passwords_list');
        if (empty($rawlist)) {
            mtrace('local_didactic_leakedpasswords: No leaked passwords configured in settings.');
            return;
        }

        $lines = preg_split('/\r\n|\r|\n/', $rawlist);
        $leakedpasswords = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $leakedpasswords[] = $trimmed;
            }
        }
        $leakedpasswords = array_values(array_unique($leakedpasswords));

        if (empty($leakedpasswords)) {
            mtrace('local_didactic_leakedpasswords: Leaked passwords list is empty after trimming.');
            return;
        }

        mtrace('local_didactic_leakedpasswords: Loaded ' . count($leakedpasswords) . ' leaked password(s) to check.');

        $site = get_site();
        $supportuser = \core_user::get_support_user();

        $emailsubjecttemplate = get_config('local_didactic_leakedpasswords', 'email_subject');
        if (empty($emailsubjecttemplate)) {
            $emailsubjecttemplate = get_string('email_subject_default', 'local_didactic_leakedpasswords');
        }

        $emailbodytemplate = get_config('local_didactic_leakedpasswords', 'email_body');
        if (empty($emailbodytemplate)) {
            $emailbodytemplate = get_string('email_body_default', 'local_didactic_leakedpasswords');
        }

        $emailenabled = get_config('local_didactic_leakedpasswords', 'enable_email_notifications');
        $sendemail = ($emailenabled === false || !empty($emailenabled));

        $sql = "deleted = 0 AND suspended = 0 AND auth IN ('manual', 'email')";
        $rs = $DB->get_recordset_select(
            'user',
            $sql,
            null,
            'id ASC',
            'id, username, password, email, firstname, lastname, lang, auth'
        );

        $matchesfound = 0;
        $totalscanned = 0;
        $resetusers = [];

        foreach ($rs as $user) {
            $totalscanned++;

            if (empty($user->password) || $user->password === AUTH_PASSWORD_NOT_CACHED) {
                continue;
            }

            foreach ($leakedpasswords as $leakedpass) {
                if (validate_internal_user_password($user, $leakedpass)) {
                    $matchesfound++;
                    mtrace("local_didactic_leakedpasswords: MATCH FOUND for user ID {$user->id} " .
                        "({$user->username}). Resetting password...");

                    // 1. Generate a new secure random password.
                    $newpassword = generate_password(12);

                    // 2. Update user's password in database.
                    update_internal_user_password($user, $newpassword);

                    // 3. Force password change on next login.
                    set_user_preference('auth_forcepasswordchange', 1, $user);

                    $emailsent = false;
                    $statusstr = 'email_disabled';

                    // 4. Send email notification if enabled.
                    if ($sendemail) {
                        $lang = empty($user->lang) ? get_newuser_language() : $user->lang;
                        $sitename = format_string($site->fullname);
                        $loginlink = $CFG->wwwroot . '/login/index.php?lang=' . $lang;

                        $search = ['{firstname}', '{lastname}', '{username}', '{newpassword}', '{link}', '{sitename}'];
                        $replace = [$user->firstname, $user->lastname, $user->username, $newpassword, $loginlink, $sitename];

                        $subject = str_replace($search, $replace, $emailsubjecttemplate);
                        $body = str_replace($search, $replace, $emailbodytemplate);

                        // If the template contains HTML tags, format html body accordingly.
                        $htmlbody = (strip_tags($body) !== $body) ? $body : text_to_html($body);
                        $plainbody = html_to_text($body);

                        $emailsent = email_to_user($user, $supportuser, $subject, $plainbody, $htmlbody);
                        $statusstr = $emailsent ? 'email_sent' : 'email_failed';
                    }

                    // 5. Save audit log record.
                    $logrecord = new \stdClass();
                    $logrecord->userid = $user->id;
                    $logrecord->username = $user->username;
                    $logrecord->email = $user->email;
                    $logrecord->leaked_password_ref = $leakedpass;
                    $logrecord->status = $statusstr;
                    $logrecord->timecreated = time();

                    try {
                        $DB->insert_record('local_didactic_leakedpasswords_log', $logrecord);
                    } catch (\Exception $e) {
                        mtrace('local_didactic_leakedpasswords: Warning - could not insert audit log record: ' . $e->getMessage());
                    }

                    $resetusers[] = "ID {$user->id} ({$user->username} <{$user->email}>)";

                    mtrace("local_didactic_leakedpasswords: Password reset complete for {$user->username}. " .
                        "Email notification: " . ($sendemail ? ($emailsent ? 'Sent' : 'Failed') : 'Disabled'));

                    // Stop checking further leaked passwords for this user.
                    break;
                }
            }
        }
        $rs->close();

        mtrace("local_didactic_leakedpasswords: Task execution completed. Total users scanned: " .
            "{$totalscanned}. Matches detected & reset: {$matchesfound}.");

        if (!empty($resetusers)) {
            mtrace("local_didactic_leakedpasswords: List of users whose password was changed:");
            foreach ($resetusers as $userinfo) {
                mtrace(" - " . $userinfo);
            }
        }
    }
}
