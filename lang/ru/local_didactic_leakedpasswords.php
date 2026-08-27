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

$string['auditlog'] = 'Журнал аудита скомпрометированных паролей';

$string['email_body'] = 'Текст уведомления по эл. почте';

$string['email_body_default'] = 'Здравствуйте, {firstname} {lastname}!

В ходе плановой проверки безопасности на {sitename} было обнаружено, что ваш текущий пароль совпадает с известной базой скомпрометированных паролей в сети Интернет.

Для защиты вашей учетной записи пароль был сброшен и заменен новым временным безопасным паролем:

Имя пользователя: {username}
Временный пароль: {newpassword}

Ссылка для входа: {link}

ВАЖНЫЕ ИНСТРУКЦИИ:
1. Немедленно войдите в систему, используя имя пользователя и временный пароль, указанные выше.
2. После входа вам потребуется обязательно создать новый безопасный пароль.
3. Выберите надежный пароль, содержащий буквы, цифры и специальные символы, и не используйте пароли с других сайтов.

С уважением,
Служба безопасности — {sitename}';


$string['email_body_desc'] = 'Шаблон письма с уведомлением. Доступные подстановки: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Тема уведомления по эл. почте';

$string['email_subject_default'] = 'Оповещение безопасности: Ваш пароль на {sitename} был обновлен';


$string['email_subject_desc'] = 'Тема письма с уведомлением, отправляемого пользователям, чей пароль был сброшен.';

$string['enable_email_notifications'] = 'Включить уведомления по эл. почте';

$string['enable_email_notifications_desc'] = 'Включает или отключает отправку уведомлений по электронной почте пользователям при сбросе их скомпрометированного пароля.';

$string['enable_task'] = 'Включить аудит паролей';

$string['enable_task_desc'] = 'Включает или отключает запланированную задачу, которая сверяет пароли пользователей со списком скомпрометированных паролей.';

$string['export_excel'] = 'Экспорт в Excel';

$string['filter_datefrom'] = 'С даты';

$string['filter_dateto'] = 'По дату';

$string['filter_reset'] = 'Сбросить фильтры';

$string['filter_search'] = 'Фильтровать';

$string['filter_user'] = 'Пользователь / Эл. почта';

$string['leaked_passwords_list'] = 'Список скомпрометированных паролей';

$string['leaked_passwords_list_desc'] = 'Введите по одному паролю в строке. Запланированная задача будет проверять пароли активных пользователей по этому списку.';


$string['log_email'] = 'Эл. почта';

$string['log_leakedpass'] = 'Совпадение пароля';

$string['log_status'] = 'Статус уведомления';

$string['log_timecreated'] = 'Дата и время';

$string['log_userid'] = 'ID пользователя';

$string['log_username'] = 'Имя пользователя';

$string['no_logs_found'] = 'Записи аудита не найдены.';

$string['pluginname'] = 'Обнаружение скомпрометированных паролей (Didactic)';

$string['task_check_leaked_passwords'] = 'Проверка пользователей на скомпрометированные пароли';


$string['privacy:metadata'] = 'Плагин обнаружения скомпрометированных паролей сохраняет данные аудита о сбросах паролей для выявления уязвимых учетных записей, но не передает и не экспортирует эти данные третьим лицам.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Таблица журнала, содержащая информацию о пользователях, чьи пароли совпали со скомпрометированными и были сброшены.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'Адрес электронной почты затронутого пользователя.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'Идентификатор записи журнала.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'Обнаруженный шаблон скомпрометированного пароля.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'Статус отправки уведомления (например, email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'Временная метка сброса пароля и создания записи в журнале.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'ID пользователя, чей пароль был сброшен.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'Имя пользователя затронутой учетной записи.';
