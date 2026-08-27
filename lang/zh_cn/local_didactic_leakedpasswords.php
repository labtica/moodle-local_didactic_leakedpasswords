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

$string['auditlog'] = '泄露密码审计日志';

$string['email_body'] = '邮件通知正文';

$string['email_body_default'] = '您好 {firstname} {lastname}：

在 {sitename} 的例行安全审计中，我们检测到您当前的密码与互联网上已知的泄露/受损密码列表相符。

为了保护您的账户安全，您的密码已被重置为新的安全临时密码：

用户名：{username}
临时密码：{newpassword}

访问链接：{link}

重要提示：
1. 请立即使用上面的用户名和临时密码登录系统。
2. 登录后，系统将强制要求您设置新的安全密码。
3. 请选择包含字母、数字和符号组合的强密码，且不要重复使用其他网站的密码。

此致，
安全团队 - {sitename}';


$string['email_body_desc'] = '通知邮件模板。可用占位符：{firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}。';

$string['email_subject'] = '邮件通知主题';

$string['email_subject_default'] = '安全提醒：您在 {sitename} 上的密码已更新';


$string['email_subject_desc'] = '发送给被重置密码用户的通知邮件主题。';

$string['enable_email_notifications'] = '启用邮件通知';

$string['enable_email_notifications_desc'] = '启用或禁用在重置用户的弱密码/泄露密码时向其发送邮件通知。';

$string['enable_task'] = '启用密码审计';

$string['enable_task_desc'] = '启用或禁用根据泄露密码列表检查用户密码的计划任务。';

$string['export_excel'] = '导出至 Excel';

$string['filter_datefrom'] = '开始日期';

$string['filter_dateto'] = '结束日期';

$string['filter_reset'] = '清除筛选';

$string['filter_search'] = '筛选';

$string['filter_user'] = '用户 / 邮箱';

$string['leaked_passwords_list'] = '泄露密码列表';

$string['leaked_passwords_list_desc'] = '每行输入一个泄露密码。计划任务将根据此列表检查活跃用户的密码。';


$string['log_email'] = '电子邮箱';

$string['log_leakedpass'] = '匹配的泄露密码';

$string['log_status'] = '通知状态';

$string['log_timecreated'] = '日期与时间';

$string['log_userid'] = '用户 ID';

$string['log_username'] = '用户名';

$string['no_logs_found'] = '未找到审计记录。';

$string['pluginname'] = '泄露密码检测 (Didactic)';

$string['task_check_leaked_passwords'] = '审计用户泄露密码';


$string['privacy:metadata'] = '泄露密码检测插件记录有关密码重置的审计数据以识别受损账户，但不会在外部共享或导出此数据。';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = '存储与弱密码或泄露密码匹配并已被重置的用户信息的日志表。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = '受影响用户的电子邮件地址。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = '日志记录的标识符。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = '检测到的弱密码或泄露密码模式。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = '通知发送状态（例如：email_sent、email_failed、email_disabled）。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = '创建密码重置和日志记录的时间戳。';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = '被重置密码的用户 ID。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = '受影响账户的用户名。';
