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

$string['auditlog'] = 'Registro de Auditoria de Senhas Vazadas';

$string['email_body'] = 'Corpo da Notificação por E-mail';

$string['email_body_default'] = 'Olá {firstname} {lastname},

Durante uma auditoria de segurança de rotina em {sitename}, detectamos que sua senha atual coincide com uma lista pública de senhas vazadas/comprometidas na internet.

Para proteger sua conta, sua senha foi redefinida para uma nova senha temporária segura:

Nome de usuário: {username}
Senha temporária: {newpassword}

Link de acesso: {link}

INSTRUÇÕES IMPORTANTES:
1. Faça login imediatamente usando seu nome de usuário e a senha temporária acima.
2. Ao entrar, você deverá obrigatoriamente criar uma nova senha segura.
3. Escolha uma senha forte contendo uma combinação de letras, números e símbolos, e não reutilize senhas de outros sites.

Atenciosamente,
Equipe de Segurança - {sitename}';


$string['email_body_desc'] = 'Modelo para o e-mail de notificação. Marcadores disponíveis: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Assunto da Notificação por E-mail';

$string['email_subject_default'] = 'Alerta de Segurança: Sua senha foi atualizada em {sitename}';


$string['email_subject_desc'] = 'Assunto do e-mail de notificação enviado aos usuários cuja senha foi redefinida.';

$string['enable_email_notifications'] = 'Ativar Notificações por E-mail';

$string['enable_email_notifications_desc'] = 'Habilita ou desabilita o envio de notificações por e-mail aos usuários quando sua senha for redefinida.';

$string['enable_task'] = 'Ativar Auditoria de Senhas';

$string['enable_task_desc'] = 'Habilita ou desabilita a tarefa agendada que verifica as senhas dos usuários em relação à lista de senhas vazadas/comprometidas.';

$string['export_excel'] = 'Exportar para Excel';

$string['filter_datefrom'] = 'A partir de';

$string['filter_dateto'] = 'Até';

$string['filter_reset'] = 'Limpar filtros';

$string['filter_search'] = 'Filtrar';

$string['filter_user'] = 'Usuário / E-mail';

$string['leaked_passwords_list'] = 'Lista de Senhas Vazadas';

$string['leaked_passwords_list_desc'] = 'Insira uma senha vazada por linha. A tarefa agendada verificará as senhas dos usuários ativos em relação a esta lista.';


$string['log_email'] = 'E-mail';

$string['log_leakedpass'] = 'Senha Vazada Detectada';

$string['log_status'] = 'Status da Notificação';

$string['log_timecreated'] = 'Data e Hora';

$string['log_userid'] = 'ID do Usuário';

$string['log_username'] = 'Nome de usuário';

$string['no_logs_found'] = 'Nenhum registro de auditoria encontrado.';

$string['pluginname'] = 'Detecção de Senhas Vazadas (Didactic)';

$string['task_check_leaked_passwords'] = 'Auditar usuários para senhas vazadas';


$string['privacy:metadata'] = 'O plugin de detecção de senhas vazadas registra dados de auditoria sobre redefinições de senha para identificar contas comprometidas, mas não compartilha nem exporta esses dados externamente.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Tabela de registros que armazena informações sobre usuários cujas senhas coincidiram com senhas vazadas e foram redefinidas.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'O endereço de e-mail do usuário afetado.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'O identificador do registro.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'O padrão de senha vazada que foi detectado.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'O status do envio da notificação (ex.: email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'A data e hora em que a redefinição de senha e o registro foram criados.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'O ID do usuário cuja senha foi redefinida.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'O nome de usuário da conta afetada.';
