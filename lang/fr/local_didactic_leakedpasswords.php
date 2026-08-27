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

$string['auditlog'] = 'Journal d\'audit des mots de passe compromis';

$string['email_body'] = 'Corps de la notification par courriel';

$string['email_body_default'] = 'Bonjour {firstname} {lastname},

Lors d\'un audit de sécurité de routine sur {sitename}, nous avons détecté que votre mot de passe actuel correspond à une liste connue de mots de passe compromis ou divulgués sur Internet.

Afin de protéger votre compte, votre mot de passe a été réinitialisé et remplacé par un nouveau mot de passe temporaire sécurisé :

Nom d\'utilisateur : {username}
Mot de passe temporaire : {newpassword}

Lien d\'accès : {link}

INSTRUCTIONS IMPORTANTES :
1. Connectez-vous immédiatement en utilisant votre nom d\'utilisateur et le mot de passe temporaire ci-dessus.
2. Dès votre connexion, il vous sera demandé de créer un nouveau mot de passe sécurisé.
3. Choisissez un mot de passe fort contenant un mélange de lettres, de chiffres et de symboles, et ne réutilisez pas de mots de passe provenant d\'autres sites.

Cordialement,
L\'équipe de sécurité - {sitename}';


$string['email_body_desc'] = 'Modèle pour le courriel de notification. Balises disponibles : {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Objet de la notification par courriel';

$string['email_subject_default'] = 'Alerte de sécurité : Votre mot de passe a été mis à jour sur {sitename}';


$string['email_subject_desc'] = 'Objet du courriel de notification envoyé aux utilisateurs dont le mot de passe a été réinitialisé.';

$string['enable_email_notifications'] = 'Activer les notifications par courriel';

$string['enable_email_notifications_desc'] = 'Active ou désactive l\'envoi de courriels de notification aux utilisateurs lors de la réinitialisation de leur mot de passe compromis.';

$string['enable_task'] = 'Activer l\'audit des mots de passe';

$string['enable_task_desc'] = 'Active ou désactive la tâche programmée qui vérifie les mots de passe des utilisateurs par rapport à la liste des mots de passe compromis.';

$string['export_excel'] = 'Exporter vers Excel';

$string['filter_datefrom'] = 'Date de début';

$string['filter_dateto'] = 'Date de fin';

$string['filter_reset'] = 'Réinitialiser les filtres';

$string['filter_search'] = 'Filtrer';

$string['filter_user'] = 'Utilisateur / Courriel';

$string['leaked_passwords_list'] = 'Liste des mots de passe compromis';

$string['leaked_passwords_list_desc'] = 'Entrez un mot de passe compromis par ligne. La tâche programmée vérifiera les mots de passe des utilisateurs actifs par rapport à cette liste.';


$string['log_email'] = 'Courriel';

$string['log_leakedpass'] = 'Mot de passe compromis détecté';

$string['log_status'] = 'État de la notification';

$string['log_timecreated'] = 'Date et heure';

$string['log_userid'] = 'Identifiant utilisateur';

$string['log_username'] = 'Nom d\'utilisateur';

$string['no_logs_found'] = 'Aucun enregistrement d\'audit trouvé.';

$string['pluginname'] = 'Détection des mots de passe compromis (Didactic)';

$string['task_check_leaked_passwords'] = 'Auditer les utilisateurs pour les mots de passe compromis';


$string['privacy:metadata'] = 'Le plugin de détection des mots de passe compromis enregistre des données d\'audit sur les réinitialisations de mots de passe pour identifier les comptes vulnérables, mais ne partage ni n\'exporte ces données en externe.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Table de journalisation stockant les informations relatives aux utilisateurs dont les mots de passe correspondaient à des mots de passe compromis et ont été réinitialisés.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'L\'adresse de courriel de l\'utilisateur concerné.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'L\'identifiant de l\'enregistrement de journal.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'Le motif de mot de passe compromis détecté.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'L\'état d\'envoi de la notification (ex. email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'L\'horodatage de la réinitialisation du mot de passe et de la création de l\'enregistrement.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'L\'identifiant de l\'utilisateur dont le mot de passe a été réinitialisé.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'Le nom d\'utilisateur du compte concerné.';
