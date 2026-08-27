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
 * Privacy Subsystem implementation for local_didactic_leakedpasswords.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_didactic_leakedpasswords\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy Subsystem implementation for local_didactic_leakedpasswords.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Get information about the user metadata stored by this plugin.
     *
     * @param collection $collection An object for storing metadata.
     * @return collection The metadata.
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'local_didactic_leakedpasswords_log',
            [
                'id' => 'privacy:metadata:local_didactic_leakedpasswords_log:id',
                'userid' => 'privacy:metadata:local_didactic_leakedpasswords_log:userid',
                'username' => 'privacy:metadata:local_didactic_leakedpasswords_log:username',
                'email' => 'privacy:metadata:local_didactic_leakedpasswords_log:email',
                'leaked_password_ref' => 'privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref',
                'status' => 'privacy:metadata:local_didactic_leakedpasswords_log:status',
                'timecreated' => 'privacy:metadata:local_didactic_leakedpasswords_log:timecreated',
            ],
            'privacy:metadata:local_didactic_leakedpasswords_log'
        );

        return $collection;
    }

    /**
     * Get the list of contexts that contain user information for the specified user.
     *
     * @param int $userid The user ID.
     * @return contextlist The list of context IDs.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {local_didactic_leakedpasswords_log} log ON ctx.instanceid = log.userid AND ctx.contextlevel = :contextlevel
                 WHERE log.userid = :userid";

        $params = [
            'contextlevel' => CONTEXT_USER,
            'userid' => $userid,
        ];

        $contextlist->add_from_sql($sql, $params);

        return $contextlist;
    }

    /**
     * Get the list of users who have data within a context.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        if ($context->contextlevel != CONTEXT_USER) {
            return;
        }

        $sql = "SELECT userid
                  FROM {local_didactic_leakedpasswords_log}
                 WHERE userid = :userid";

        $params = ['userid' => $context->instanceid];

        $userlist->add_from_sql('userid', $sql, $params);
    }

    /**
     * Export all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        $user = $contextlist->get_user();
        $usercontext = \context_user::instance($user->id);

        if (!in_array($usercontext->id, $contextlist->get_contextids())) {
            return;
        }

        $records = $DB->get_records('local_didactic_leakedpasswords_log', ['userid' => $user->id], 'id ASC');
        if (empty($records)) {
            return;
        }

        $exportdata = [];
        foreach ($records as $record) {
            $exportdata[] = (object) [
                'username' => $record->username,
                'email' => $record->email,
                'status' => $record->status,
                'timecreated' => transform::datetime($record->timecreated),
            ];
        }

        $subcontext = [
            get_string('pluginname', 'local_didactic_leakedpasswords'),
            get_string('auditlog', 'local_didactic_leakedpasswords'),
        ];

        writer::with_context($usercontext)->export_data($subcontext, (object) ['logs' => $exportdata]);
    }

    /**
     * Delete all data for all users in the specified context.
     *
     * @param \context $context The specific context to delete data for.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;

        if ($context->contextlevel != CONTEXT_USER) {
            return;
        }

        $DB->delete_records('local_didactic_leakedpasswords_log', ['userid' => $context->instanceid]);
    }

    /**
     * Delete multiple users within a single context.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();

        if ($context->contextlevel != CONTEXT_USER) {
            return;
        }

        $userids = $userlist->get_userids();
        if (empty($userids)) {
            return;
        }

        [$insql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('local_didactic_leakedpasswords_log', "userid {$insql}", $params);
    }

    /**
     * Delete all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts and user information to delete information for.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;

        $userid = $contextlist->get_user()->id;
        $usercontext = \context_user::instance($userid);

        if (!in_array($usercontext->id, $contextlist->get_contextids())) {
            return;
        }

        $DB->delete_records('local_didactic_leakedpasswords_log', ['userid' => $userid]);
    }
}
