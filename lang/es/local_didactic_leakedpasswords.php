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

$string['auditlog'] = 'Registro de Auditoría de Contraseñas Débiles';

$string['email_body'] = 'Cuerpo de la Notificación por Correo';

$string['email_body_default'] = 'Hola {firstname} {lastname},

Durante una auditoría de seguridad rutinaria en {sitename}, hemos identificado que su contraseña actual coincide con una lista pública de contraseñas débiles / comprometidas en internet.

Por la seguridad de su cuenta, hemos restablecido su clave asignándole una nueva contraseña temporal segura:

Nombre de usuario: {username}
Contraseña temporal: {newpassword}

Enlace de acceso: {link}

INSTRUCCIONES IMPORTANTES PARA EL CAMBIO SEGURO DE CONTRASEÑA:
1. Ingrese inmediatamente a la plataforma utilizando su usuario y la contraseña temporal arriba indicada.
2. Al iniciar sesión, la plataforma le solicitará de forma obligatoria crear una nueva contraseña.
3. Asegúrese de elegir una contraseña segura que combine letras (mayúsculas y minúsculas), números y símbolos.
4. No reutilice contraseñas que utilice en otros sitios web o servicios.

Atentamente,
Equipo de Seguridad - {sitename}';


$string['email_body_desc'] = 'Plantilla para la notificación por correo. Comodines disponibles: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';

$string['email_subject'] = 'Asunto de la Notificación por Correo';

$string['email_subject_default'] = 'Alerta de Seguridad: Su contraseña ha sido actualizada en {sitename}';


$string['email_subject_desc'] = 'Asunto del correo electrónico enviado a los usuarios cuya contraseña ha sido restablecida por seguridad.';

$string['enable_email_notifications'] = 'Habilitar Notificaciones por Correo';

$string['enable_email_notifications_desc'] = 'Habilita o deshabilita el envío de correos electrónicos de notificación a los usuarios cuando se restablezca su contraseña débil.';

$string['enable_task'] = 'Habilitar Auditoría de Contraseñas';

$string['enable_task_desc'] = 'Habilita o deshabilita la tarea programada que verifica las contraseñas de los usuarios contra la lista de contraseñas débiles.';

$string['export_excel'] = 'Exportar a Excel';

$string['export_filename'] = 'Reporte_Auditoria_Contrasenas_Debiles_';

$string['filter_datefrom'] = 'Desde';

$string['filter_dateto'] = 'Hasta';

$string['filter_reset'] = 'Limpiar filtros';

$string['filter_search'] = 'Filtrar';

$string['filter_user'] = 'Usuario / Correo';

$string['filter_user_placeholder'] = 'Usuario o correo...';

$string['leaked_passwords_list'] = 'Lista de Contraseñas Débiles';

$string['leaked_passwords_list_desc'] = 'Ingrese una contraseña débil por línea. La tarea programada verificará las contraseñas de los usuarios activos contra esta lista.';


$string['log_email'] = 'Correo Electrónico';

$string['log_leakedpass'] = 'Contraseña Débil Coincidente';

$string['log_status'] = 'Estado Notificación';

$string['log_timecreated'] = 'Fecha y Hora';

$string['log_userid'] = 'ID Usuario';

$string['log_username'] = 'Nombre de usuario';

$string['no_logs_found'] = 'No se encontraron registros de auditoría.';

$string['pluginname'] = 'Detección de Contraseñas Débiles (Didactic)';

$string['task_check_leaked_passwords'] = 'Auditar usuarios por contraseñas débiles';


$string['privacy:metadata'] = 'El plugin de detección de contraseñas débiles registra datos de auditoría sobre los restablecimientos de contraseña para identificar cuentas comprometidas, pero no comparte ni exporta estos datos externamente.';

$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'Tabla de registros que almacena información sobre los usuarios cuyas contraseñas coincidieron con contraseñas débiles y fueron restablecidas.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'Correo electrónico del usuario afectado.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'Identificador del registro de auditoría.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'Referencia o patrón de contraseña débil que fue detectada.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'Estado del envío de la notificación (por ejemplo: email_sent, email_failed, email_disabled).';

$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'Marca de tiempo en la que se realizó el restablecimiento y se generó el registro.';


$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'ID del usuario cuya contraseña fue restablecida.';

$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'Nombre de usuario de la cuenta afectada.';
