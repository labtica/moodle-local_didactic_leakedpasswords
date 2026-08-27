<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Rilevamento Password Compromesse (Didactic)';
$string['task_check_leaked_passwords'] = 'Verifica utenti per password compromesse';

$string['enable_task'] = 'Abilita verifica password';
$string['enable_task_desc'] = 'Abilita o disabilita l\'attività pianificata che confronta le password degli utenti con l\'elenco delle password compromesse.';
$string['enable_email_notifications'] = 'Abilita notifiche via email';
$string['enable_email_notifications_desc'] = 'Abilita o disabilita l\'invio di notifiche via email agli utenti quando la loro password debole o compromessa viene reimpostata.';
$string['leaked_passwords_list'] = 'Elenco password compromesse';
$string['leaked_passwords_list_desc'] = 'Inserisci una password compromessa per riga. L\'attività pianificata verificherà le password degli utenti attivi rispetto a questo elenco.';

$string['email_subject'] = 'Oggetto della notifica email';
$string['email_subject_desc'] = 'Oggetto dell\'email di notifica inviata agli utenti la cui password è stata reimpostata.';
$string['email_subject_default'] = 'Avviso di sicurezza: La tua password è stata aggiornata su {sitename}';

$string['email_body'] = 'Testo della notifica email';
$string['email_body_desc'] = 'Modello per l\'email di notifica. Segnaposto disponibili: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';
$string['email_body_default'] = 'Gentile {firstname} {lastname},

Durante un controllo di sicurezza periodico su {sitename}, abbiamo rilevato che la tua password attuale corrisponde a un elenco noto di password compromesse su Internet.

Per proteggere il tuo account, la tua password è stata reimpostata con una nuova password temporanea sicura:

Nome utente: {username}
Password temporanea: {newpassword}

Link di accesso: {link}

ISTRUZIONI IMPORTANTI:
1. Accedi immediatamente utilizzando il tuo nome utente e la password temporanea sopra indicata.
2. Dopo l\'accesso, ti verrà richiesto obbligatoriamente di impostare una nuova password sicura.
3. Scegli una password complessa contenente una combinazione di lettere, numeri e simboli, e non riutilizzare password già usate su altri siti.

Cordiali saluti,
Team di Sicurezza - {sitename}';

$string['auditlog'] = 'Registro di verifica password compromesse';
$string['log_userid'] = 'ID Utente';
$string['log_username'] = 'Nome utente';
$string['log_email'] = 'Email';
$string['log_leakedpass'] = 'Password compromessa rilevata';
$string['log_status'] = 'Stato notifica';
$string['log_timecreated'] = 'Data e ora';
$string['filter_user'] = 'Utente / Email';
$string['filter_datefrom'] = 'Dalla data';
$string['filter_dateto'] = 'Alla data';
$string['filter_search'] = 'Filtra';
$string['filter_reset'] = 'Reimposta filtri';
$string['export_excel'] = 'Esporta in Excel';
$string['no_logs_found'] = 'Nessun record di audit trovato.';
$string['privacy:metadata'] = 'Il plugin di rilevamento delle password compromesse registra i dati di audit relativi alle reimpostazioni delle password per identificare gli account compromessi, ma non condivide né esporta questi dati all\'esterno.';
$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Tabella di log che memorizza informazioni sugli utenti le cui password corrispondevano a password compromesse e sono state reimpostate.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'L\'identificativo del record di log.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'L\'ID dell\'utente la cui password è stata reimpostata.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'Il nome utente dell\'account interessato.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'L\'indirizzo email dell\'utente interessato.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'Il modello di password debole o compromessa rilevato.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'Lo stato di invio della notifica (es. email_sent, email_failed, email_disabled).';
$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'La data e l\'ora in cui sono state create la reimpostazione della password e la voce di log.';
