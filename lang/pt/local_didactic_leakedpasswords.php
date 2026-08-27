<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Deteção de Palavras-passe Vulneráveis (Didactic)';
$string['task_check_leaked_passwords'] = 'Auditar utilizadores quanto a palavras-passe vulneráveis';

$string['enable_task'] = 'Ativar Auditoria de Palavras-passe';
$string['enable_task_desc'] = 'Ativa ou desativa a tarefa agendada que verifica as palavras-passe dos utilizadores em relação à lista de palavras-passe comprometidas.';
$string['enable_email_notifications'] = 'Ativar Notificações por E-mail';
$string['enable_email_notifications_desc'] = 'Ativa ou desativa o envio de notificações por e-mail aos utilizadores quando a sua palavra-passe vulnerável/comprometida for redefinida.';
$string['leaked_passwords_list'] = 'Lista de Palavras-passe Comprometidas';
$string['leaked_passwords_list_desc'] = 'Introduza uma palavra-passe comprometida por linha. A tarefa agendada verificará as palavras-passe dos utilizadores ativos em relação a esta lista.';

$string['email_subject'] = 'Assunto da Notificação por E-mail';
$string['email_subject_desc'] = 'Assunto do e-mail de notificação enviado aos utilizadores cuja palavra-passe foi redefinida.';
$string['email_subject_default'] = 'Alerta de Segurança: A sua palavra-passe foi atualizada em {sitename}';

$string['email_body'] = 'Corpo da Notificação por E-mail';
$string['email_body_desc'] = 'Modelo para o e-mail de notificação. Marcadores disponíveis: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';
$string['email_body_default'] = 'Olá {firstname} {lastname},

Durante uma auditoria de segurança de rotina em {sitename}, detetámos que a sua palavra-passe atual coincide com uma lista conhecida de palavras-passe comprometidas na internet.

Para proteger a sua conta, a sua palavra-passe foi redefinida para uma nova palavra-passe temporária segura:

Nome de utilizador: {username}
Palavra-passe temporária: {newpassword}

Hiperligação de acesso: {link}

INSTRUÇÕES IMPORTANTES:
1. Inicie sessão imediatamente com o seu nome de utilizador e a palavra-passe temporária acima indicada.
2. Ao iniciar sessão, ser-lhe-á solicitado que crie uma nova palavra-passe segura.
3. Escolha uma palavra-passe forte que contenha uma combinação de letras, números e símbolos, e não reutilize palavras-passe de outros sites.

Com os melhores cumprimentos,
Equipa de Segurança - {sitename}';

$string['auditlog'] = 'Registo de Auditoria de Palavras-passe Comprometidas';
$string['log_userid'] = 'ID do Utilizador';
$string['log_username'] = 'Nome de utilizador';
$string['log_email'] = 'E-mail';
$string['log_leakedpass'] = 'Palavra-passe Comprometida';
$string['log_status'] = 'Estado da Notificação';
$string['log_timecreated'] = 'Data e Hora';
$string['filter_user'] = 'Utilizador / E-mail';
$string['filter_datefrom'] = 'Data de início';
$string['filter_dateto'] = 'Data de fim';
$string['filter_search'] = 'Filtrar';
$string['filter_reset'] = 'Limpar filtros';
$string['export_excel'] = 'Exportar para Excel';
$string['no_logs_found'] = 'Nenhum registo de auditoria encontrado.';
$string['privacy:metadata'] = 'O plugin de Deteção de Palavras-passe Comprometidas regista dados de auditoria sobre redefinições de palavras-passe para identificar contas comprometidas, mas não partilha nem exporta estes dados externamente.';
$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Tabela de registos que armazena informações sobre utilizadores cujas palavras-passe coincidiram com palavras-passe comprometidas e foram redefinidas.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'O identificador do registo.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'O ID do utilizador cuja palavra-passe foi redefinida.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'O nome de utilizador da conta afetada.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'O endereço de e-mail do utilizador afetado.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'O padrão de palavra-passe comprometida que foi detetado.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'O estado do envio da notificação (ex.: email_sent, email_failed, email_disabled).';
$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'A data e hora em que a redefinição de palavra-passe e o registo foram efetuados.';
