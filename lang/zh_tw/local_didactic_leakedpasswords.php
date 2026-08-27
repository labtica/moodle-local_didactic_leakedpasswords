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

$string['auditlog'] = '外洩密碼審計日誌';

$string['email_body'] = '電子郵件通知內文';

$string['email_body_default'] = '您好 {firstname} {lastname}：

在 {sitename} 的例行安全審計中，我們檢測到您目前的密碼與網路上已知的外洩/遭破壞密碼清單相符。

為了保護您的帳戶安全，您的密碼已被重設為新的安全暫時密碼：

使用者名稱：{username}
暫時密碼：{newpassword}

存取連結：{link}

重要提示：
1. 請立即使用上述的使用者名稱和暫時密碼登入系統。
2. 登入後，系統將強制要求您設定新的安全密碼。
3. 請選擇包含字母、數字和符號組合的強密碼，且切勿重複使用其他網站的密碼。

此致，
安全團隊 - {sitename}';


$string['email_body_desc'] = '通知電子郵件範本。可用預留位置：{firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}。';

$string['email_subject'] = '電子郵件通知主旨';

$string['email_subject_default'] = '安全提醒：您在 {sitename} 上的密碼已更新';


$string['email_subject_desc'] = '發送給被重設密碼使用者的通知電子郵件主旨。';

$string['enable_email_notifications'] = '啟用電子郵件通知';

$string['enable_email_notifications_desc'] = '啟用或停用在重設使用者的弱密碼/外洩密碼時向其發送電子郵件通知。';

$string['enable_task'] = '啟用密碼審計';

$string['enable_task_desc'] = '啟用或停用根據外洩密碼清單檢查使用者密碼的排程任務。';

$string['export_excel'] = '匯出至 Excel';

$string['filter_datefrom'] = '開始日期';

$string['filter_dateto'] = '結束日期';

$string['filter_reset'] = '清除篩選';

$string['filter_search'] = '篩選';

$string['filter_user'] = '使用者 / 電子郵件';

$string['leaked_passwords_list'] = '外洩密碼清單';

$string['leaked_passwords_list_desc'] = '每行輸入一個外洩密碼。排程任務將根據此清單檢查活躍使用者的密碼。';


$string['log_email'] = '電子郵件';

$string['log_leakedpass'] = '匹配的外洩密碼';

$string['log_status'] = '通知狀態';

$string['log_timecreated'] = '日期與時間';

$string['log_userid'] = '使用者 ID';

$string['log_username'] = '使用者名稱';

$string['no_logs_found'] = '找不到審計記錄。';

$string['pluginname'] = '外洩密碼檢測 (Didactic)';

$string['task_check_leaked_passwords'] = '審計使用者外洩密碼';


$string['privacy:metadata'] = '外洩密碼檢測外掛記錄有關密碼重設的審計資料以識別受損帳戶，但不會在外部共用或匯出此資料。';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = '儲存與弱密碼或外洩密碼匹配並已被重設的使用者資訊的日誌表。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = '受影響使用者的電子郵件地址。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = '日誌記錄的識別碼。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = '檢測到的弱密碼或外洩密碼模式。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = '通知發送狀態（例如：email_sent、email_failed、email_disabled）。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = '建立密碼重設和日誌記錄的時間戳記。';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = '被重設密碼的使用者 ID。';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = '受影響帳戶的使用者名稱。';
