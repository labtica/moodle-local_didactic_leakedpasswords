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
 * Audit log page for the local_didactic_leakedpasswords plugin.
 *
 * @package    local_didactic_leakedpasswords
 * @copyright  2026 Labtica <tecnologia@labtica.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_didactic_leakedpasswords_audit');

$context = context_system::instance();
require_login();
require_capability('moodle/site:config', $context);

$usersearch = optional_param('usersearch', '', PARAM_RAW_TRIMMED);
$datefrom  = optional_param('datefrom', '', PARAM_RAW_TRIMMED);
$dateto    = optional_param('dateto', '', PARAM_RAW_TRIMMED);

$urlparams = [];
$conditions = [];
$params = [];

if ($usersearch !== '') {
    $urlparams['usersearch'] = $usersearch;
    $conditions[] = "(" . $DB->sql_like('username', ':usersearch', false) . " OR " .
        $DB->sql_like('email', ':usersearchemail', false) . ")";
    $params['usersearch'] = '%' . $usersearch . '%';
    $params['usersearchemail'] = '%' . $usersearch . '%';
}

if ($datefrom !== '') {
    $fromtime = strtotime($datefrom . ' 00:00:00');
    if ($fromtime !== false) {
        $urlparams['datefrom'] = $datefrom;
        $conditions[] = "timecreated >= :timefrom";
        $params['timefrom'] = $fromtime;
    }
}

if ($dateto !== '') {
    $totime = strtotime($dateto . ' 23:59:59');
    if ($totime !== false) {
        $urlparams['dateto'] = $dateto;
        $conditions[] = "timecreated <= :timeto";
        $params['timeto'] = $totime;
    }
}

$url = new moodle_url('/local/didactic_leakedpasswords/index.php', $urlparams);
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_title(get_string('auditlog', 'local_didactic_leakedpasswords'));
$PAGE->set_heading(get_string('auditlog', 'local_didactic_leakedpasswords'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('auditlog', 'local_didactic_leakedpasswords'));

// Render Filter Form.
echo html_writer::start_tag('form', [
    'method' => 'get',
    'action' => new moodle_url('/local/didactic_leakedpasswords/index.php'),
    'class' => 'form-inline mb-4',
]);
echo html_writer::start_div('row w-100 g-3 align-items-end mb-3');

// User / Email input.
echo html_writer::start_div('col-md-4 col-sm-12');
echo html_writer::label(get_string('filter_user', 'local_didactic_leakedpasswords'), 'usersearch', false, [
    'class' => 'form-label font-weight-bold d-block',
]);
echo html_writer::empty_tag('input', [
    'type' => 'text',
    'name' => 'usersearch',
    'id' => 'usersearch',
    'value' => s($usersearch),
    'class' => 'form-control w-100',
    'placeholder' => get_string('filter_user_placeholder', 'local_didactic_leakedpasswords'),
]);
echo html_writer::end_div();

// Date From input.
echo html_writer::start_div('col-md-3 col-sm-6');
echo html_writer::label(get_string('filter_datefrom', 'local_didactic_leakedpasswords'), 'datefrom', false, [
    'class' => 'form-label font-weight-bold d-block',
]);
echo html_writer::empty_tag('input', [
    'type' => 'date',
    'name' => 'datefrom',
    'id' => 'datefrom',
    'value' => s($datefrom),
    'class' => 'form-control w-100',
]);
echo html_writer::end_div();

// Date To input.
echo html_writer::start_div('col-md-3 col-sm-6');
echo html_writer::label(get_string('filter_dateto', 'local_didactic_leakedpasswords'), 'dateto', false, [
    'class' => 'form-label font-weight-bold d-block',
]);
echo html_writer::empty_tag('input', [
    'type' => 'date',
    'name' => 'dateto',
    'id' => 'dateto',
    'value' => s($dateto),
    'class' => 'form-control w-100',
]);
echo html_writer::end_div();

// Submit & Reset buttons.
echo html_writer::start_div('col-md-2 col-sm-12 d-flex gap-2');
echo html_writer::tag('button', get_string('filter_search', 'local_didactic_leakedpasswords'), [
    'type' => 'submit',
    'class' => 'btn btn-primary me-2',
]);
if (!empty($urlparams)) {
    echo html_writer::link(
        new moodle_url('/local/didactic_leakedpasswords/index.php'),
        get_string('filter_reset', 'local_didactic_leakedpasswords'),
        ['class' => 'btn btn-secondary']
    );
}
echo html_writer::end_div();

echo html_writer::end_div();
echo html_writer::end_tag('form');

$export = optional_param('export', '', PARAM_ALPHA);

$selectsql = implode(' AND ', $conditions);

// Handle Excel Export.
if ($export === 'excel') {
    $allrecords = $DB->get_records_select('local_didactic_leakedpasswords_log', $selectsql, $params, 'id DESC');
    $exportdata = [];
    foreach ($allrecords as $rec) {
        $exportdata[] = [
            'userid' => $rec->userid,
            'username' => $rec->username,
            'email' => $rec->email,
            'leaked_password_ref' => $rec->leaked_password_ref,
            'status' => $rec->status,
            'timecreated' => userdate($rec->timecreated),
        ];
    }
    $columns = [
        get_string('log_userid', 'local_didactic_leakedpasswords'),
        get_string('log_username', 'local_didactic_leakedpasswords'),
        get_string('log_email', 'local_didactic_leakedpasswords'),
        get_string('log_leakedpass', 'local_didactic_leakedpasswords'),
        get_string('log_status', 'local_didactic_leakedpasswords'),
        get_string('log_timecreated', 'local_didactic_leakedpasswords'),
    ];
    $filename = get_string('export_filename', 'local_didactic_leakedpasswords') . date('Ymd_His');
    \core\dataformat::download_data($filename, 'excel', $columns, $exportdata);
    exit;
}

$page = optional_param('page', 0, PARAM_INT);
$perpage = 30;

$totalrecords = $DB->count_records_select('local_didactic_leakedpasswords_log', $selectsql, $params);
$records = $DB->get_records_select(
    'local_didactic_leakedpasswords_log',
    $selectsql,
    $params,
    'id DESC',
    '*',
    $page * $perpage,
    $perpage
);

if ($records) {
    // Export button.
    $exporturl = new moodle_url('/local/didactic_leakedpasswords/index.php', array_merge($urlparams, ['export' => 'excel']));
    echo html_writer::start_div('mb-3 text-end');
    echo html_writer::link(
        $exporturl,
        '<i class="fa fa-file-excel-o me-1"></i> ' . get_string('export_excel', 'local_didactic_leakedpasswords'),
        ['class' => 'btn btn-success']
    );
    echo html_writer::end_div();

    $table = new html_table();
    $table->attributes['class'] = 'generaltable width100';
    $table->head = [
        get_string('log_userid', 'local_didactic_leakedpasswords'),
        get_string('log_username', 'local_didactic_leakedpasswords'),
        get_string('log_email', 'local_didactic_leakedpasswords'),
        get_string('log_leakedpass', 'local_didactic_leakedpasswords'),
        get_string('log_status', 'local_didactic_leakedpasswords'),
        get_string('log_timecreated', 'local_didactic_leakedpasswords'),
    ];

    foreach ($records as $record) {
        $userlink = html_writer::link(
            new moodle_url('/user/profile.php', ['id' => $record->userid]),
            s($record->username)
        );
        $table->data[] = [
            $record->userid,
            $userlink,
            s($record->email),
            s($record->leaked_password_ref),
            s($record->status),
            userdate($record->timecreated),
        ];
    }
    echo html_writer::table($table);
    echo $OUTPUT->paging_bar($totalrecords, $page, $perpage, $url);
} else {
    echo $OUTPUT->notification(get_string('no_logs_found', 'local_didactic_leakedpasswords'), 'info');
}

echo $OUTPUT->footer();
