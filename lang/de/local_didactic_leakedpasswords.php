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

$string['auditlog'] = 'Überprüfungsprotokoll für kompromittierte Passwörter';

$string['email_body'] = 'Text der E-Mail-Benachrichtigung';

$string['email_body_default'] = 'Hallo {firstname} {lastname},

bei einer routinemäßigen Sicherheitsprüfung auf {sitename} wurde festgestellt, dass Ihr aktuelles Passwort mit einer bekannten Liste kompromittierter Passwörter im Internet übereinstimmt.

Zum Schutz Ihres Kontos wurde Ihr Passwort auf ein neues, sicheres temporäres Passwort zurückgesetzt:

Benutzername: {username}
Temporäres Passwort: {newpassword}

Zugangslink: {link}

WICHTIGE HINWEISE:
1. Melden Sie sich umgehend mit Ihrem Benutzernamen und dem oben angegebenen temporären Passwort an.
2. Nach der Anmeldung müssen Sie ein neues, sicheres Passwort festlegen.
3. Wählen Sie ein starkes Passwort mit einer Kombination aus Buchstaben, Zahlen und Sonderzeichen und verwenden Sie keine Passwörter von anderen Websites wieder.

Mit freundlichen Grüßen
Ihr Sicherheitsteam - {sitename}';


$string['email_body_desc'] = 'Vorlage für die Benachrichtigungs-E-Mail. Verfügbare Platzhalter: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Betreff der E-Mail-Benachrichtigung';

$string['email_subject_default'] = 'Sicherheitswarnung: Ihr Passwort auf {sitename} wurde aktualisiert';


$string['email_subject_desc'] = 'Betreff der Benachrichtigungs-E-Mail, die an Nutzer/innen gesendet wird, deren Passwort zurückgesetzt wurde.';

$string['enable_email_notifications'] = 'E-Mail-Benachrichtigungen aktivieren';

$string['enable_email_notifications_desc'] = 'Aktiviert oder deaktiviert das Senden von E-Mail-Benachrichtigungen an Nutzer/innen, wenn deren kompromittiertes Passwort zurückgesetzt wurde.';

$string['enable_task'] = 'Passwort-Prüfung aktivieren';

$string['enable_task_desc'] = 'Aktiviert oder deaktiviert die geplante Aufgabe, die Nutzerpasswörter mit der Liste kompromittierter Passwörter abgleicht.';

$string['export_excel'] = 'Nach Excel exportieren';

$string['filter_datefrom'] = 'Von Datum';

$string['filter_dateto'] = 'Bis Datum';

$string['filter_reset'] = 'Filter zurücksetzen';

$string['filter_search'] = 'Filtern';

$string['filter_user'] = 'Nutzer/in / E-Mail';

$string['leaked_passwords_list'] = 'Liste kompromittierter Passwörter';

$string['leaked_passwords_list_desc'] = 'Geben Sie ein kompromittiertes Passwort pro Zeile ein. Die geplante Aufgabe prüft die Passwörter aktiver Nutzer/innen anhand dieser Liste.';


$string['log_email'] = 'E-Mail';

$string['log_leakedpass'] = 'Übereinstimmendes Passwort';

$string['log_status'] = 'Benachrichtigungsstatus';

$string['log_timecreated'] = 'Datum & Uhrzeit';

$string['log_userid'] = 'Nutzer-ID';

$string['log_username'] = 'Anmeldename';

$string['no_logs_found'] = 'Keine Protokolleinträge gefunden.';

$string['pluginname'] = 'Erkennung kompromittierter Passwörter (Didactic)';

$string['task_check_leaked_passwords'] = 'Nutzerkonten auf kompromittierte Passwörter überprüfen';


$string['privacy:metadata'] = 'Das Plugin zur Erkennung kompromittierter Passwörter protokolliert Daten über Passwort-Rücksetzungen zur Identifizierung gefährdeter Konten, gibt diese Daten jedoch nicht an Dritte weiter.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Protokolltabelle zur Speicherung von Informationen über Nutzer/innen, deren Passwörter mit schwachen oder kompromittierten Passwörtern übereinstimmten und zurückgesetzt wurden.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'Die E-Mail-Adresse des/der betroffenen Nutzers/Nutzerin.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'Die Kennung des Protokolldatensatzes.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'Das erkannte schwache oder kompromittierte Passwortmuster.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'Der Übermittlungsstatus der Benachrichtigung (z. B. email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'Der Zeitstempel, an dem die Passwortrücksetzung und der Protokolleintrag erstellt wurden.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'Die ID des/der Nutzers/Nutzerin, dessen/deren Passwort zurückgesetzt wurde.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'Der Anmeldename des betroffenen Kontos.';
