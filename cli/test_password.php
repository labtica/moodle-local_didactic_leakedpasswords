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
 * CLI script to test user passwords against the leaked passwords list.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/moodlelib.php');

// Bootstrapping CLI checks.
[$options, $unrecognized] = cli_get_params(
    [
        'help' => false,
        'password' => '',
    ],
    [
        'h' => 'help',
        'p' => 'password',
    ]
);

if ($options['help'] || empty($options['password'])) {
    $help = "CLI utility to scan active users whose password matches a specific test string.\n\n" .
            "Usage:\n" .
            "  php cli/test_password.php --password=\"SamplePass123\"\n\n" .
            "Options:\n" .
            "  -h, --help            Print this help.\n" .
            "  -p, --password=VALUE  The test password to verify against active internal users.\n";
    cli_writeln($help);
    exit(0);
}

$targetpassword = $options['password'];
cli_writeln("Scanning users for the password: '{$targetpassword}'...");

$sql = "deleted = 0 AND suspended = 0 AND auth IN ('manual', 'email')";
$rs = $DB->get_recordset_select('user', $sql, null, 'id ASC', 'id, username, password, email, firstname, lastname, lang, auth');

$matchedusers = [];
$totalscanned = 0;

foreach ($rs as $user) {
    $totalscanned++;

    if (empty($user->password) || $user->password === AUTH_PASSWORD_NOT_CACHED) {
        continue;
    }

    if (validate_internal_user_password($user, $targetpassword)) {
        $matchedusers[] = $user;
        cli_writeln("MATCH: User ID {$user->id} | Username: {$user->username} | Email: {$user->email}");
    }
}
$rs->close();

cli_writeln("\nScan Completed.");
cli_writeln("Total users scanned: {$totalscanned}");
cli_writeln("Total matching users: " . count($matchedusers));
